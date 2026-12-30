<?php

namespace project\console\controllers;

use common\models\Page;
use common\models\project\Article;
use common\models\project\ArticleCategory;
use common\models\project\Author;
use common\models\project\AuthorSocialAccount;
use common\models\project\Document;
use common\models\project\DocumentCategory;
use common\models\project\JobTitle;
use common\models\project\Office;
use common\models\project\OfficeSocialAccount;
use common\models\project\SocialPlatform;
use common\models\project\Staff;
use common\models\project\StaffSocialAccount;
use RuntimeException;
use Throwable;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\db\ActiveRecord;
use yii\helpers\FileHelper;
use yii\helpers\Html;
use yii\mutex\MysqlMutex;

/** Populate a prepared development or test database with optional News examples. */
class DummyController extends Controller
{
    private const IMAGE_PATH = 'themes/bootstrap4news/assets/img';
    private const DOCUMENT_DIRECTORY = 'project-dummy';
    private const PROFILE_IMAGES = [
        'news-450x350-1.jpg', 'news-350x223-5.jpg', 'news-350x223-1.jpg',
    ];
    private const ARTICLE_IMAGES = [
        'news-350x223-3.jpg', 'news-350x223-4.jpg', 'news-450x350-2.jpg', 'news-825x525.jpg',
    ];

    private array $counts = [];
    private array $createdFiles = [];

    /** Seed all dummy datasets in one transaction. */
    public function actionIndex(): int
    {
        return $this->seed(function (): void {
            $this->seedPeople(false);
            $this->seedPeople(true);
            $this->seedOfficeAccounts();
            $this->seedArticles();
            $this->seedDocuments();
            $this->seedAbout();
        });
    }

    /** Seed authors and their social accounts. */
    public function actionAuthor(): int
    {
        return $this->seed(fn () => $this->seedPeople(false));
    }

    /** Seed staff and their social accounts. */
    public function actionStaff(): int
    {
        return $this->seed(fn () => $this->seedPeople(true));
    }

    /** Seed social accounts for the existing target office. */
    public function actionOfficeSocialAccount(): int
    {
        return $this->seed($this->seedOfficeAccounts(...));
    }

    /** Seed articles using existing dummy authors. */
    public function actionArticle(): int
    {
        return $this->seed($this->seedArticles(...));
    }

    /** Seed documents and their sample files. */
    public function actionDocument(): int
    {
        return $this->seed($this->seedDocuments(...));
    }

    /** Seed the sample About and Contact pages when their slugs are available. */
    public function actionAbout(): int
    {
        return $this->seed($this->seedAbout(...));
    }

    private function seed(callable $write): int
    {
        if (!YII_ENV_DEV && !YII_ENV_TEST) {
            $this->stderr("Project dummy data requires YII_ENV=dev or YII_ENV=test.\n");
            return ExitCode::CONFIG;
        }

        $db = Yii::$app->db;
        if ($db->driverName !== 'mysql') {
            $this->stderr("Project dummy data requires a prepared News MySQL database.\n");
            return ExitCode::CONFIG;
        }

        $this->counts = [];
        $this->createdFiles = [];
        $lock = 'project-dummy:' . $db->tablePrefix;
        $mutex = null;
        $locked = false;

        try {
            $database = $db->createCommand('SELECT DATABASE()')->queryScalar();
            if (!is_string($database) || $database === '') {
                $this->stderr("Select a MySQL database in the application configuration.\n");
                return ExitCode::CONFIG;
            }
            $this->checkCompatibility();
            $this->stdout("Target database: $database (prefix: {$db->tablePrefix}).\n");
            if (!$this->confirm("Seed News dummy data on [$database]? Use a disposable database")) {
                return ExitCode::UNSPECIFIED_ERROR;
            }

            $mutex = new MysqlMutex(['db' => $db]);
            $locked = $mutex->acquire($lock);
            if (!$locked) {
                $this->stderr("A dummy seed is already running for this target. Retry when it finishes.\n");
                return ExitCode::TEMPFAIL;
            }

            $db->transaction($write);
        } catch (Throwable $exception) {
            foreach (array_reverse($this->createdFiles) as $path) {
                if (!@unlink($path)) {
                    $this->stderr("Could not remove the sample file created in this run: $path\n");
                }
            }
            $this->stderr("Dummy seeding failed: {$exception->getMessage()}\n");
            return ExitCode::UNSPECIFIED_ERROR;
        } finally {
            if ($locked) {
                try {
                    $mutex->release($lock);
                } catch (Throwable $exception) {
                    $this->stderr("Could not release the dummy seed lock: {$exception->getMessage()}\n");
                }
            }
        }

        foreach ($this->counts as $dataset => [$inserted, $skipped]) {
            $this->stdout("$dataset: $inserted inserted, $skipped skipped.\n");
        }

        return ExitCode::OK;
    }

    /** Check the domain dependencies before any sample data is written. */
    private function checkCompatibility(): void
    {
        foreach ([
            Page::class, Article::class, ArticleCategory::class, Author::class,
            AuthorSocialAccount::class, Document::class, DocumentCategory::class,
            JobTitle::class, Office::class, OfficeSocialAccount::class,
            SocialPlatform::class, Staff::class, StaffSocialAccount::class,
            \common\models\project\Tag::class, \common\models\project\ArticleTag::class,
        ] as $class) {
            if (!is_subclass_of($class, ActiveRecord::class) || $class::getTableSchema() === null) {
                throw new RuntimeException("Dummy datasets are incompatible with this project: missing model or table $class.");
            }
        }

        foreach ([
            'about', 'article', 'author', 'author_social_account', 'document',
            'office_social_account', 'staff', 'staff_social_account',
        ] as $dataset) {
            $file = Yii::getAlias("@common/migrations/project/dummy/$dataset.php");
            if (!is_file($file) || !is_readable($file)) {
                throw new RuntimeException("Dummy datasets are incompatible with this project: missing dataset $dataset.");
            }
        }

        foreach (array_unique([...self::PROFILE_IMAGES, ...self::ARTICLE_IMAGES]) as $image) {
            $this->imageFile($image);
        }
        foreach ($this->data('document') as $definition) {
            if ($definition[3] !== '') {
                $this->imageFile($definition[3]);
            }
        }
        foreach ($this->data('about') as $definition) {
            foreach ($definition['images'] ?? [] as [$name]) {
                $this->imageFile($name);
            }
        }
    }

    private function data(string $name): array
    {
        return require Yii::getAlias("@common/migrations/project/dummy/$name.php");
    }

    private function office(): Office
    {
        return Office::find()->where(['unique_id' => 'moi'])->orderBy(['id' => SORT_ASC])->one()
            ?? throw new RuntimeException('Missing active office moi. Check the required News seed data.');
    }

    private function seedPeople(bool $staff): void
    {
        $dataset = $staff ? 'staff' : 'author';
        $class = $staff ? Staff::class : Author::class;
        $accountClass = $staff ? StaffSocialAccount::class : AuthorSocialAccount::class;
        $accountDataset = $dataset . '_social_account';
        $accounts = $this->data($accountDataset);
        $platforms = $this->platforms($accounts);
        $office = $this->office();
        $this->counts[$accountDataset] = [0, 0];

        if ($staff) {
            $jobs = JobTitle::find()->select('id')->where(['office_id' => $office->id])
                ->orderBy(['sequence' => SORT_ASC, 'id' => SORT_ASC])->column();
            if ($jobs === []) {
                throw new RuntimeException('No active job title for office moi. Check the required News seed data.');
            }
        }

        foreach ($this->data($dataset) as $index => $definition) {
            [$key, $uuid, $title] = $definition;
            $email = "$dataset.$key@example.org";
            $person = $class::find()->withDeleted()->byUuid($uuid)->one();
            if ($person !== null) {
                $this->countResult($dataset, false);
            } elseif ($class::find()->withDeleted()->where(['email' => $email])->exists()) {
                $this->countResult($dataset, false);
                $this->skipAccounts($accountDataset, count($accounts), "email conflict for $email");
                continue;
            } else {
                $person = new $class([
                    'uuid' => $uuid,
                    'title' => $title,
                    'office_id' => $office->id,
                    'email' => $email,
                    'description' => $staff ? $definition[5] : $definition[3],
                    'image' => $this->profileImage($index),
                ]);
                if ($staff) {
                    $person->initial = $definition[3];
                    $person->gender = $definition[4];
                    $person->job_title_id = $jobs[$index % count($jobs)];
                    $person->status = Staff::STATUS_ACTIVE;
                }
                $this->save($dataset, $person, $email);
            }

            if ((int) $person->is_deleted !== 0 || (int) $person->office_id !== (int) $office->id
                || ($staff && (int) $person->status !== Staff::STATUS_ACTIVE)
            ) {
                $this->skipAccounts($accountDataset, count($accounts), "$email is deleted, inactive or outside the target office");
                continue;
            }

            $this->seedAccounts(
                $accountClass,
                $accountDataset,
                [$dataset . '_id' => $person->id],
                (int) $office->id,
                "$dataset-$key",
                $accounts,
                $platforms,
            );
        }
    }

    private function seedOfficeAccounts(): void
    {
        $office = $this->office();
        $accounts = $this->data('office_social_account');
        $this->seedAccounts(
            OfficeSocialAccount::class,
            'office_social_account',
            ['office_id' => $office->id],
            (int) $office->id,
            'pusat-arunika',
            $accounts,
            $this->platforms($accounts),
        );
    }

    private function platforms(array $accounts): array
    {
        $codes = array_column($accounts, 0);
        $ids = SocialPlatform::find()->select(['id', 'code'])->where(['code' => $codes])->indexBy('code')->column();
        $missing = array_diff($codes, array_keys($ids));
        if ($missing !== []) {
            throw new RuntimeException('Missing active social platforms: ' . implode(', ', $missing)
                . '. Check the required News seed data.');
        }

        return $ids;
    }

    private function seedAccounts(
        string $class,
        string $dataset,
        array $owner,
        int $officeId,
        string $handle,
        array $accounts,
        array $platforms,
    ): void {
        $hasPrimary = $class::find()->where($owner + ['is_primary' => $class::FLAG_YES])->exists();
        foreach ($accounts as $index => [$code, $primary, $visible]) {
            $pair = $owner + ['platform_id' => $platforms[$code]];
            if ($class::find()->withDeleted()->where($pair)->exists()) {
                $this->countResult($dataset, false);
                if ($class === OfficeSocialAccount::class) {
                    $this->stdout("Skipped office account $code: an account for this platform already exists.\n");
                }
                continue;
            }

            $isPrimary = $primary && !$hasPrimary;
            $account = new $class($pair + [
                'office_id' => $officeId,
                'title' => $handle,
                'profile_url' => "https://example.org/$code/$handle",
                'is_primary' => $isPrimary ? $class::FLAG_YES : $class::FLAG_NO,
                'is_visible' => $visible ? $class::FLAG_YES : $class::FLAG_NO,
                'sequence' => ($index + 1) * 10,
            ]);
            $this->save($dataset, $account, "$handle/$code");
            $hasPrimary = $hasPrimary || $isPrimary;
        }
    }

    private function skipAccounts(string $dataset, int $count, string $reason): void
    {
        $this->counts[$dataset][1] += $count;
        $this->stdout("Skipped $count $dataset rows: $reason.\n");
    }

    private function seedArticles(): void
    {
        $categories = ArticleCategory::find()->select('id')->where(['status' => ArticleCategory::STATUS_ACTIVE])
            ->orderBy(['slug' => SORT_ASC, 'id' => SORT_ASC])->column();
        if ($categories === []) {
            throw new RuntimeException('No active article category. Prepare the News seed data or add an active category.');
        }

        $authors = $this->data('author');
        $officeId = (int) $this->office()->id;
        $owners = Author::find()->withDeleted()->where(['uuid' => array_column($authors, 1)])
            ->indexBy('uuid')->all();
        foreach ($this->data('article') as $index => [$key, $title, $body]) {
            $slug = "project-dummy-$key";
            if (Article::find()->withDeleted()->where(['slug' => $slug])->exists()) {
                $this->countResult('article', false);
                continue;
            }

            [$handle, $uuid] = $authors[$index % count($authors)];
            $author = $owners[$uuid] ?? null;
            if ($author === null && !Author::find()->withDeleted()->where(['email' => "author.$handle@example.org"])->exists()) {
                throw new RuntimeException("Missing dummy author $handle. Run php console/yii dummy/author first.");
            }
            if ($author === null || (int) $author->is_deleted !== 0 || (int) $author->office_id !== $officeId) {
                $this->countResult('article', false);
                $this->stdout("Skipped article $slug: dummy author $handle is unavailable.\n");
                continue;
            }

            $image = self::ARTICLE_IMAGES[$index % count(self::ARTICLE_IMAGES)];
            $this->imageFile($image);
            $article = new Article([
                'slug' => $slug,
                'title' => $title,
                'body' => Html::tag('p', Html::encode($body)),
                'author_id' => $author->id,
                'category_id' => $categories[$index % count($categories)],
                'tagTitles' => ['Kabar Arunika', ['Pelayanan Warga', 'Kegiatan Komunitas', 'Informasi Publik'][$index % 3]],
                'thumbnail' => ['base_url' => $this->frontendUrl(), 'path' => self::IMAGE_PATH . '/' . $image],
                'status' => Article::STATUS_PUBLISHED,
                'published_at' => sprintf('2024-%02d-%02d 09:00:00', 7 + intdiv($index, 10), $index % 10 + 1),
                'is_pinned' => $index % 10 === 0 ? Article::FLAG_YES : Article::FLAG_NO,
            ]);
            $this->save('article', $article, $slug);
        }
    }

    private function seedDocuments(): void
    {
        $office = $this->office();
        $categories = DocumentCategory::find()->select('id')->where(['office_id' => $office->id])
            ->orderBy(['sequence' => SORT_ASC, 'id' => SORT_ASC])->column();
        if ($categories === []) {
            throw new RuntimeException('No active document category for office moi. Check the required News seed data.');
        }

        foreach ($this->data('document') as $index => [$key, $title, $description, $image]) {
            $isPdf = $image === '';
            $name = $key . ($isPdf ? '.pdf' : '.jpg');
            $path = self::DOCUMENT_DIRECTORY . '/' . $name;
            if (Document::find()->withDeleted()->where(['path' => $path])->exists()) {
                $this->countResult('document', false);
                continue;
            }

            $content = $isPdf ? $this->pdf($title, $description) : file_get_contents($this->imageFile($image));
            if ($content === false) {
                throw new RuntimeException("Could not read the image for $name.");
            }
            $this->writeDocument($name, $content);
            $document = new Document([
                'office_id' => $office->id,
                'category_id' => $categories[$index % count($categories)],
                'document_type' => $isPdf ? Document::TYPE_PDF : Document::TYPE_IMAGE,
                'title' => $title,
                'description' => $description,
                'date_issued' => sprintf('2024-09-%02d', $index + 1),
                'is_visible' => $index % 5 === 4 ? Document::FLAG_NO : Document::FLAG_YES,
                'view_count' => 0,
                'download_count' => 0,
                'documentFile' => [
                    'path' => $path,
                    'base_url' => rtrim(Yii::getAlias('@storageUrl'), '/') . '/source',
                    'name' => $name,
                    'type' => $isPdf ? 'application/pdf' : 'image/jpeg',
                    'size' => strlen($content),
                ],
            ]);
            $this->save('document', $document, $path);
        }
    }

    private function writeDocument(string $name, string $content): void
    {
        $root = realpath(Yii::getAlias('@storage/web/source'));
        if ($root === false) {
            throw new RuntimeException('Missing storage/web/source. Prepare the local application files with project/setup.');
        }

        $directory = $root . DIRECTORY_SEPARATOR . self::DOCUMENT_DIRECTORY;
        if (is_link($directory) || !FileHelper::createDirectory($directory, 0755)
            || realpath($directory) !== $directory
        ) {
            throw new RuntimeException("Could not prepare the sample file directory $directory.");
        }
        $path = $directory . DIRECTORY_SEPARATOR . $name;
        $file = @fopen($path, 'xb');
        if ($file === false) {
            throw new RuntimeException("Cannot create $path. Check storage permissions or an existing file at this path.");
        }
        $this->createdFiles[] = $path;
        try {
            if (fwrite($file, $content) !== strlen($content) || !fflush($file)) {
                throw new RuntimeException("Could not write the complete sample file $path.");
            }
        } finally {
            fclose($file);
        }
    }

    /** Build a one-page PDF from the ASCII sample title and description. */
    private function pdf(string $title, string $description): string
    {
        $lines = [$title, '', ...explode("\n", wordwrap($description, 72))];
        $stream = "BT\n/F1 12 Tf\n16 TL\n60 770 Td\n";
        foreach ($lines as $line) {
            $escaped = strtr($line, ['\\' => '\\\\', '(' => '\\(', ')' => '\\)']);
            $stream .= "($escaped) Tj\nT*\n";
        }
        $stream .= "ET\n";
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            '<< /Length ' . strlen($stream) . " >>\nstream\n" . $stream . 'endstream',
        ];
        $pdf = "%PDF-1.4\n";
        $xref = "0000000000 65535 f \n";
        foreach ($objects as $index => $object) {
            $xref .= sprintf("%010d 00000 n \n", strlen($pdf));
            $number = $index + 1;
            $pdf .= "$number 0 obj\n$object\nendobj\n";
        }
        $offset = strlen($pdf);

        return $pdf . "xref\n0 6\n" . $xref . "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n$offset\n%%EOF\n";
    }

    private function seedAbout(): void
    {
        foreach ($this->data('about') as $slug => $definition) {
            if (Page::find()->where(['slug' => $slug])->exists()) {
                $this->countResult('page', false);
                continue;
            }

            $images = [];
            foreach ($definition['images'] ?? [] as $placeholder => [$name, $alt]) {
                $this->imageFile($name);
                $images[$placeholder] = Html::img($this->frontendUrl() . '/' . self::IMAGE_PATH . '/' . $name, [
                    'alt' => $alt,
                    'class' => 'img-fluid mb-3',
                ]);
            }
            $page = new Page([
                'slug' => $slug,
                'title' => $definition['title'],
                'body' => strtr($definition['body'], $images),
                'status' => Page::STATUS_PUBLISHED,
            ]);
            $this->save('page', $page, $slug);
        }
    }

    private function profileImage(int $index): array
    {
        $name = self::PROFILE_IMAGES[$index % count(self::PROFILE_IMAGES)];
        $size = filesize($this->imageFile($name));
        if ($size === false) {
            throw new RuntimeException("Could not read the image metadata for $name.");
        }

        return [
            'path' => self::IMAGE_PATH . '/' . $name,
            'base_url' => $this->frontendUrl(),
            'name' => $name,
            'size' => $size,
            'type' => 'image/jpeg',
        ];
    }

    private function imageFile(string $name): string
    {
        $path = Yii::getAlias('@frontend/web/' . self::IMAGE_PATH . '/' . $name);
        if (!is_file($path) || !is_readable($path)) {
            throw new RuntimeException("Missing readable Bootstrap4News image: $path.");
        }

        return $path;
    }

    private function frontendUrl(): string
    {
        return rtrim(Yii::getAlias('@frontendUrl'), '/');
    }

    private function save(string $dataset, ActiveRecord $record, string $key): void
    {
        if (!$record->save()) {
            throw new RuntimeException("Could not save $dataset ($key): " . implode('; ', $record->getFirstErrors()));
        }
        $this->countResult($dataset, true);
    }

    private function countResult(string $dataset, bool $inserted): void
    {
        $this->counts[$dataset] ??= [0, 0];
        ++$this->counts[$dataset][$inserted ? 0 : 1];
    }
}
