<?php

declare(strict_types=1);

const PROJECT_BOOTSTRAP = "require __DIR__ . '/../../project/console/config/bootstrap.php';";
const PROJECT_CONTROLLER_MAP = "...(require __DIR__ . '/../../project/console/config/console.php')['controllerMap']";
const LEGACY_BOOTSTRAP = "Yii::setAlias('@project', dirname(__DIR__, 2) . '/project');";
const LEGACY_GENERATOR = "'generator' => project\\modules\\generator\\controllers\\GeneratorController::class";

function phpTokens(string $source): array
{
    return array_values(array_filter(
        PhpToken::tokenize($source, TOKEN_PARSE),
        static fn (PhpToken $token): bool => !$token->is([T_OPEN_TAG, T_WHITESPACE, T_COMMENT, T_DOC_COMMENT])
    ));
}

function configError(string $file, string $detail): RuntimeException
{
    return new RuntimeException("$file: $detail Review the file and reconcile the project integration before retrying.");
}

function bootstrapSource(?string $source): string
{
    $file = 'console/config/bootstrap.php';
    $source ??= "<?php\n";
    $newline = str_contains($source, "\r\n") ? "\r\n" : "\n";
    $tokens = PhpToken::tokenize($source, TOKEN_PARSE);
    if (!$tokens || !$tokens[0]->is(T_OPEN_TAG)) {
        throw configError($file, 'Expected a PHP bootstrap file.');
    }

    $managed = $legacy = null;
    $depth = 0;
    $atStatementStart = true;
    foreach ($tokens as $token) {
        if ($token->is([T_RETURN, T_EXIT, T_CLOSE_TAG, T_HALT_COMPILER, T_NAMESPACE, T_INLINE_HTML])) {
            throw configError($file, 'Unsupported bootstrap structure.');
        }
        if ($token->is([T_OPEN_TAG, T_WHITESPACE, T_COMMENT, T_DOC_COMMENT])) {
            continue;
        }
        if ($depth === 0 && $atStatementStart) {
            foreach ([PROJECT_BOOTSTRAP, LEGACY_BOOTSTRAP] as $statement) {
                if (substr($source, $token->pos, strlen($statement)) !== $statement) {
                    continue;
                }
                if ($managed !== null || $legacy !== null) {
                    throw configError($file, 'Duplicate project bootstrap.');
                }
                if ($statement === PROJECT_BOOTSTRAP) {
                    $managed = $token->pos;
                } else {
                    $legacy = $token->pos;
                }
            }
        }
        if ($token->is(T_CONSTANT_ENCAPSED_STRING)
            && (substr($token->text, 1, -1) === '@project' || preg_match('~/project[\'"/]~', $token->text))) {
            $start = $managed ?? $legacy;
            $length = $managed !== null ? strlen(PROJECT_BOOTSTRAP) : strlen(LEGACY_BOOTSTRAP);
            if ($start === null || $token->pos >= $start + $length) {
                throw configError($file, 'Unrecognized project alias or bootstrap.');
            }
        }
        $depth += match ($token->id) {
            ord('{'), ord('['), ord('('), T_ATTRIBUTE, T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES => 1,
            ord('}'), ord(']'), ord(')') => -1,
            default => 0,
        };
        $atStatementStart = $depth === 0 && $token->is([';', '}']);
    }

    if ($legacy !== null) {
        return substr_replace($source, PROJECT_BOOTSTRAP, $legacy, strlen(LEGACY_BOOTSTRAP));
    }
    if ($managed !== null) {
        return $source;
    }
    return $source . (str_ends_with($source, "\n") ? '' : $newline) . PROJECT_BOOTSTRAP . $newline;
}

/** Split a short array literal into entries, retaining positions for focused edits. */
function arrayEntries(array $tokens, int &$index): array
{
    if (!isset($tokens[$index]) || !$tokens[$index]->is('[')) {
        throw configError('console/config/console.php', 'Expected a short array literal.');
    }
    $entries = $entry = [];
    $depth = 0;
    for (++$index; isset($tokens[$index]); ++$index) {
        $token = $tokens[$index];
        if ($depth === 0 && $token->is([',', ']'])) {
            if ($entry !== []) {
                $entries[] = $entry;
                $entry = [];
            }
            if ($token->is(']')) {
                return $entries;
            }
            continue;
        }
        $entry[] = $token;
        $depth += match ($token->id) {
            ord('{'), ord('['), ord('('), T_ATTRIBUTE, T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES => 1,
            ord('}'), ord(']'), ord(')') => -1,
            default => 0,
        };
    }
    throw configError('console/config/console.php', 'Unterminated array.');
}

function literalKey(array $entry): string
{
    if (!isset($entry[1]) || !$entry[1]->is(T_DOUBLE_ARROW)
        || !$entry[0]->is(T_CONSTANT_ENCAPSED_STRING)
        || !preg_match('/^[\'"][a-zA-Z0-9_.-]+[\'"]$/D', $entry[0]->text)) {
        throw configError('console/config/console.php', 'Expected literal configuration keys.');
    }
    return substr($entry[0]->text, 1, -1);
}

function consoleSource(string $source): string
{
    $file = 'console/config/console.php';
    $tokens = phpTokens($source);
    $index = 1;
    if (!isset($tokens[0]) || !$tokens[0]->is(T_RETURN)) {
        throw configError($file, 'Expected a single returned configuration array.');
    }
    $entries = arrayEntries($tokens, $index);
    if (count($tokens) !== $index + 2 || !$tokens[$index + 1]->is(';')) {
        throw configError($file, 'Expected a single returned configuration array.');
    }

    $map = null;
    foreach ($entries as $entry) {
        if (literalKey($entry) !== 'controllerMap') {
            continue;
        }
        if ($map !== null) {
            throw configError($file, 'Duplicate controllerMap.');
        }
        $map = $entry;
    }
    if ($map === null) {
        throw configError($file, 'Missing controllerMap.');
    }

    $index = 2;
    $routes = arrayEntries($map, $index);
    if (count($map) !== $index + 1) {
        throw configError($file, 'Expected a literal controllerMap.');
    }

    $managed = false;
    $legacy = null;
    foreach ($routes as $route) {
        $first = $route[0];
        $last = $route[array_key_last($route)];
        $expression = substr($source, $first->pos, $last->pos + strlen($last->text) - $first->pos);
        if ($expression === PROJECT_CONTROLLER_MAP && !$managed) {
            $managed = true;
            continue;
        }
        $key = literalKey($route);
        if (!in_array($key, ['generator', 'project', 'dummy', 'project-dummy'], true)) {
            continue;
        }
        if ($expression !== LEGACY_GENERATOR || $legacy !== null) {
            throw configError($file, "Conflicting controllerMap entry '$key'.");
        }
        $legacy = $first->pos;
    }

    if ($legacy !== null) {
        if ($managed) {
            throw configError($file, 'Both legacy and managed generator mappings are present.');
        }
        return substr_replace($source, PROJECT_CONTROLLER_MAP, $legacy, strlen(LEGACY_GENERATOR));
    }
    if ($managed) {
        return $source;
    }
    $newline = str_contains($source, "\r\n") ? "\r\n" : "\n";
    return substr_replace($source, $newline . '        ' . PROJECT_CONTROLLER_MAP . ',', $map[2]->pos + 1, 0);
}

function readConfig(string $path): ?string
{
    clearstatcache(true, $path);
    if (is_link($path) || (file_exists($path) && !is_file($path))) {
        throw configError($path, 'Expected a regular file.');
    }
    if (!is_file($path)) {
        return null;
    }
    $source = @file_get_contents($path);
    if ($source === false) {
        throw configError($path, 'Cannot read file.');
    }
    return $source;
}

function stageConfig(string $path, string $source, int $mode): string
{
    $temp = @tempnam(dirname($path), '.project-config-');
    if ($temp === false) {
        throw new RuntimeException("Cannot stage $path. Check the directory permissions.");
    }
    if (dirname($temp) !== dirname($path)
        || @file_put_contents($temp, $source) !== strlen($source)
        || !@chmod($temp, $mode)) {
        @unlink($temp);
        throw new RuntimeException("Cannot stage $path with the required permissions.");
    }
    return $temp;
}

function applyConfig(array $changes): void
{
    $staged = $backups = $applied = [];
    try {
        foreach ($changes as $path => [$old, $new]) {
            $mode = $old === null ? 0666 & ~umask() : @fileperms($path);
            if ($mode === false) {
                throw new RuntimeException("Cannot read permissions on $path.");
            }
            $staged[$path] = stageConfig($path, $new, $mode & 07777);
            $backups[$path] = $old === null ? null : stageConfig($path, $old, $mode & 07777);
        }
        foreach ($changes as $path => [$old]) {
            if (readConfig($path) !== $old) {
                throw new RuntimeException("$path changed during configuration. Retry after reviewing the changes.");
            }
            if (!@rename($staged[$path], $path)) {
                throw new RuntimeException("Cannot replace $path. Check the directory permissions.");
            }
            $applied[] = $path;
            unset($staged[$path]);
        }
    } catch (Throwable $exception) {
        foreach (array_reverse($applied) as $path) {
            $backup = $backups[$path];
            if ($backup === null ? !@unlink($path) : !@rename($backup, $path)) {
                $recovery = $backup === null ? 'Remove the newly created file.' : "Restore the original from $backup.";
                fwrite(STDERR, "ERROR: Could not roll back $path. $recovery\n");
            }
            unset($backups[$path]);
        }
        throw $exception;
    } finally {
        foreach (array_filter(array_merge(array_values($staged), array_values($backups))) as $temp) {
            @unlink($temp);
        }
    }
}

function checkFoundation(string $root): bool
{
    // Load only trusted, standalone generator settings. Never load the application bootstrap.
    $file = __DIR__ . '/modules/generator/config/generator.php';
    if (!is_file($file) || !is_readable($file)) {
        throw new RuntimeException('Restore project/modules/generator/config/generator.php before checking the foundation.');
    }
    $config = require $file;
    if (!is_array($config)) {
        throw new RuntimeException('Expected a generator configuration array in project/modules/generator/config/generator.php.');
    }
    $contract = $config['persistenceContract'] ?? null;
    if ($contract === null) {
        echo "SKIP generator persistence foundation (inactive contract)\n";
        return true;
    }
    if (!is_array($contract) || !is_array($contract['foundationFiles'] ?? [])) {
        throw new RuntimeException('Check the persistenceContract and foundationFiles generator settings.');
    }
    $files = $contract['foundationFiles'] ?? [];
    foreach (['modelBaseClass', 'queryBaseClass', 'controllerBaseClass'] as $key) {
        $class = $contract[$key] ?? null;
        if ($key === 'controllerBaseClass' && $class === null) {
            continue;
        }
        if (!is_string($class) || !preg_match('/^\w+(?:\\\\\w+)+$/D', ltrim($class, '\\'))) {
            throw new RuntimeException("Configure a namespaced persistence class for $key.");
        }
        $class = ltrim($class, '\\');
        if (!str_starts_with($class, 'yii\\')) {
            $files[] = '@' . str_replace('\\', '/', $class) . '.php';
        }
    }

    $aliases = [
        'base' => '',
        'common' => 'common',
        'console' => 'console',
        'backend' => 'backend',
        'frontend' => 'frontend',
        'api' => 'api',
        'storage' => 'storage',
        'tests' => 'tests',
        'project' => 'project',
    ];
    $customAliases = $config['foundationAliases'] ?? [];
    if (!is_array($customAliases)) {
        throw new RuntimeException('Expected foundationAliases to map alias names to repository-relative directories.');
    }
    $aliases = $customAliases + $aliases;
    $valid = true;
    foreach (array_unique($files, SORT_REGULAR) as $file) {
        if (!is_string($file) || !preg_match('~^@(\w+)/(.+)$~D', $file, $match) || !isset($aliases[$match[1]])) {
            throw new RuntimeException('Use a known repository alias for each foundation file or set foundationAliases.');
        }
        $directory = $aliases[$match[1]];
        if (!is_string($directory)) {
            throw new RuntimeException("Invalid foundation alias for $file.");
        }
        $relative = ($directory === '' ? '' : $directory . '/') . $match[2];
        if (!preg_match('~^[\w.-]+(?:/[\w.-]+)*$~D', $relative)
            || preg_match('~(?:^|/)\.{1,2}(?:/|$)~', $relative)) {
            throw new RuntimeException("Invalid repository-relative foundation path for $file.");
        }
        $path = realpath($root . '/' . $relative);
        if ($path === false || !str_starts_with($path, $root . DIRECTORY_SEPARATOR)
            || !is_file($path) || !is_readable($path)) {
            fwrite(STDERR, "ERROR: Missing or unreadable foundation file $file ($relative). Restore or provision it for the active generator contract.\n");
            $valid = false;
        }
    }
    if ($valid) {
        echo "OK generator persistence foundation files are present (runtime compatibility unchecked)\n";
    }
    return $valid;
}

function configure(array $args): int
{
    $mode = $args[0] ?? '';
    if ($args !== [] && $args !== ['--dry-run'] && $args !== ['--check']) {
        fwrite(STDERR, "Usage: php project/configure.php [--dry-run | --check]\n");
        return 2;
    }

    $root = dirname(__DIR__);
    $directory = $root . '/console/config';
    if (!is_dir($directory) || realpath($directory) !== $directory) {
        throw new RuntimeException('Expected a local console/config directory in a compatible Yii2 Starter Kit checkout.');
    }

    // A stable lock across atomic replacements, with no lock file left in the checkout.
    $lock = @fopen(__FILE__, 'rb');
    if ($lock === false || !flock($lock, $mode === '' ? LOCK_EX : LOCK_SH)) {
        throw new RuntimeException('Could not lock the configuration command. Check filesystem lock support.');
    }
    try {
        foreach (['bootstrap.php', 'console.php', 'migration.php'] as $file) {
            $path = __DIR__ . '/console/config/' . $file;
            if (!is_file($path) || !is_readable($path)) {
                throw new RuntimeException("Restore required toolkit configuration project/console/config/$file.");
            }
        }

        $changes = $report = [];
        foreach (['bootstrap.php' => 'bootstrapSource', 'console.php' => 'consoleSource'] as $file => $plan) {
            $path = "$directory/$file";
            $old = readConfig($path);
            if ($old === null && $file === 'console.php') {
                throw configError("console/config/$file", 'Restore the Starter Kit console configuration first.');
            }
            try {
                $new = $plan($old);
                phpTokens($new);
            } catch (ParseError $exception) {
                throw configError("console/config/$file", $exception->getMessage());
            }
            $operation = $old === $new ? 'SKIP' : ($old === null ? 'CREATE' : 'UPDATE');
            $report[] = "$operation console/config/$file";
            if ($old !== $new) {
                $changes[$path] = [$old, $new];
            }
        }

        if ($mode === '' && $changes) {
            applyConfig($changes);
        }
        echo implode(PHP_EOL, $report) . PHP_EOL;
        if ($mode === '--check') {
            if ($changes) {
                fwrite(STDERR, "ERROR: Console integration needs configuration. Run php project/configure.php.\n");
            }
            $foundationReady = checkFoundation($root);
            return $foundationReady && $changes === [] ? 0 : 1;
        }
        return 0;
    } finally {
        fclose($lock);
    }
}

if (PHP_SAPI !== 'cli') {
    exit(1);
}
try {
    exit(configure(array_slice($argv, 1)));
} catch (Throwable $exception) {
    fwrite(STDERR, 'ERROR: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
