<?php

namespace tests\backend\unit;

use Codeception\Test\Unit;
use DOMDocument;
use DOMXPath;
use project\modules\generator\_gii\crud\Generator;
use project\modules\generator\components\GeneratedFiles;
use Yii;
use yii\base\DynamicModel;
use yii\db\ActiveRecord;
use yii\db\ColumnSchema;
use yii\db\Schema;
use yii\db\TableSchema;
use yii\helpers\FileHelper;
use yii\helpers\Html;
use yii\i18n\I18N;
use yii\rbac\CheckAccessInterface;
use yii\web\AssetManager;
use yii\web\Controller;
use yii\web\Request;
use yii\web\Response;
use yii\web\User;
use yii\web\View;

final class GeneratorFormLayoutTest extends Unit
{
    private string $root;
    private string|false $projectAlias;

    protected function _before(): void
    {
        $this->root = sys_get_temp_dir() . '/generator-layout-' . bin2hex(random_bytes(8));
        FileHelper::createDirectory($this->root);
        $this->projectAlias = Yii::getAlias('@project', false);
        Yii::setAlias('@project', Yii::getAlias('@base/project'));
        $columns = [];
        foreach (['code', 'title', 'override', 'silent', 'blank', 'published_on', 'owner_id', 'score', 'verlock'] as $name) {
            $number = in_array($name, ['owner_id', 'score', 'verlock'], true);
            $columns[$name] = new ColumnSchema([
                'name' => $name,
                'type' => $number ? Schema::TYPE_INTEGER : ($name === 'published_on' ? Schema::TYPE_DATE : Schema::TYPE_STRING),
                'phpType' => $number ? 'integer' : 'string',
            ]);
        }
        LayoutRecord::$schema = new TableSchema([
            'name' => 'layout_record',
            'fullName' => 'layout_record',
            'primaryKey' => ['code'],
            'columns' => $columns,
            'foreignKeys' => [['layout_record', 'owner_id' => 'code']],
        ]);
    }

    protected function _after(): void
    {
        LayoutRecord::$schema = null;
        Yii::setAlias('@project', $this->projectAlias ?: null);
        FileHelper::removeDirectory($this->root);
    }

    public function testVerticalFormRendersSafeTranslatedHintsAndKeepsManualKeyCreateOnly(): void
    {
        $comment = "O'Reilly \"quoted\" <em>literal</em> \\ \$model\nsecond line";
        $columns = LayoutRecord::$schema->columns;
        $columns['title']->comment = "  $comment  ";
        $columns['override']->comment = 'Override fallback';
        $columns['silent']->comment = 'Suppressed by null';
        $columns['score']->comment = 'Suppressed by blank override';
        $columns['blank']->comment = " \t ";
        $columns['verlock']->comment = 'Internal version hint';

        $generator = $this->generator([
            'enableI18N' => true,
            'messageCategory' => 'backend',
            'fieldHints' => ['override' => '  Explicit hint  ', 'silent' => null, 'score' => '  '],
        ]);
        $source = $generator->render('views/_form.php');
        self::assertStringContainsString('ActiveForm::LAYOUT_DEFAULT', $source);
        self::assertStringNotContainsString('Internal version hint', $source);

        $i18n = Yii::$app->get('i18n');
        $translator = $this->createMock(I18N::class);
        $translated = '<strong>Translated</strong> ' . $comment;
        $translator->method('translate')->willReturnCallback(
            static fn ($category, $message) => $category === 'backend' && $message === $comment ? $translated : $message
        );
        Yii::$app->set('i18n', $translator);
        try {
            $record = new LayoutRecord();
            $record->addError('title', 'Title error');
            $html = $this->renderView($source, $record);
            $xpath = $this->xpath($html);
            self::assertStringContainsString(Html::encode($translated), $html);
            self::assertStringNotContainsString('<strong>Translated</strong>', $html);
            self::assertSame(2, $xpath->query('//small[contains(@class, "form-text")]')->length);
            self::assertSame('Explicit hint', $xpath->evaluate('string(//small[not(contains(., "Translated"))])'));
            self::assertSame(1, $xpath->query('//form[@class="crud-form"]//input[@id="layoutrecord-code"]')->length);
            self::assertSame(1, $xpath->query('//label[@for="layoutrecord-title"]/following-sibling::input[@id="layoutrecord-title"]/following-sibling::small')->length);
            self::assertStringContainsString('Title error', $html);

            $record->setOldAttributes(['code' => 'key']);
            $updated = $this->renderView($source, $record);
            self::assertStringNotContainsString('id="layoutrecord-code"', $updated);
        } finally {
            Yii::$app->set('i18n', $i18n);
        }
    }

    public function testHorizontalSearchRendersGroupedDateBoundsAndPreservesZeroFilters(): void
    {
        $generator = $this->generator();
        $source = $generator->render('views/_search.php');
        self::assertStringContainsString('ActiveForm::LAYOUT_HORIZONTAL', $source);
        self::assertStringNotContainsString('col-xl-4', $source);

        $model = new DynamicModel([
            'code' => '0', 'title', 'override', 'silent', 'blank', 'published_on_from' => '2026-12-01',
            'published_on_to', 'owner_id', 'score' => 0,
        ]);
        $xpath = $this->xpath($this->renderView($source, $model));
        self::assertSame(1, $xpath->query('//details[@open]//form[@method="get"]')->length);
        self::assertSame('0', $xpath->evaluate('string(//input[@type="hidden" and @name="DynamicModel[code]"]/@value)'));
        self::assertSame('0', $xpath->evaluate('string(//input[@id="dynamicmodel-score"]/@value)'));
        self::assertSame(1, $xpath->query('//label[@for="dynamicmodel-score" and contains(@class, "col-sm-3")]/following-sibling::div[contains(@class, "col-sm-9")]')->length);
        self::assertSame(1, $xpath->query('//div[contains(@class, "offset-sm-3")]/button[@type="submit"]')->length);

        $group = '//div[@role="group" and @aria-labelledby="dynamicmodel-published_on_from-range-label"]';
        self::assertSame(1, $xpath->query($group . '/div[@id="dynamicmodel-published_on_from-range-label"]')->length);
        foreach (['from' => 'From', 'to' => 'To'] as $bound => $label) {
            $column = $group . '//div[@class="col-12 col-sm-6"]';
            $id = "dynamicmodel-published_on_$bound";
            self::assertSame($label, $xpath->evaluate("string($column//label[@for='$id'])"));
            self::assertSame(1, $xpath->query("$column//input[@id='$id' and @type='date']")->length);
        }
        self::assertSame('2026-12-01', $xpath->evaluate('string(//input[@id="dynamicmodel-published_on_from"]/@value)'));
        $model->published_on_from = null;
        self::assertStringContainsString(' open>', $this->renderView($source, $model));
        $model->score = null;
        self::assertStringNotContainsString(' open>', $this->renderView($source, $model));
    }

    public function testTemplatesRetainVersionAndWidgetContractsAndSupportCoreActiveForm(): void
    {
        LayoutRecord::$schema->columns['published_on']->type = Schema::TYPE_DATETIME;
        $generator = $this->generator([
            'versionField' => 'expectedVersion',
            'lockAttribute' => 'verlock',
            'references' => ['owner_id' => ['mode' => 'ajax', 'permission' => 'layout.lookup']],
        ]);
        $form = $generator->render('views/_form.php');
        $search = $generator->render('views/_search.php');
        self::assertStringContainsString('ActiveForm::LAYOUT_DEFAULT', $form);
        self::assertStringContainsString('if (!$model->isNewRecord)', $form);
        self::assertStringContainsString("Html::hiddenInput('expectedVersion', (string) \$model->getAttribute('verlock'))", $form);
        self::assertStringContainsString('DateTimePicker::class', $form);
        foreach ([$form, $search] as $source) {
            self::assertStringContainsString('Select2::class', $source);
            self::assertStringContainsString("Url::to(['lookup', 'attribute' => 'owner_id'])", $source);
        }

        LayoutRecord::$schema->columns['published_on']->type = Schema::TYPE_DATE;
        $versioned = $this->generator([
            'versionField' => 'expectedVersion',
            'lockAttribute' => 'verlock',
            'internalColumns' => ['code', 'owner_id', 'verlock'],
        ]);
        $record = new LayoutRecord(['verlock' => 7]);
        $view = $versioned->render('views/_form.php');
        self::assertSame(0, $this->xpath($this->renderView($view, $record))->query('//input[@name="expectedVersion"]')->length);
        $record->setOldAttributes(['code' => 'key', 'verlock' => 7]);
        self::assertSame('7', $this->xpath($this->renderView($view, $record))
            ->evaluate('string(//input[@type="hidden" and @name="expectedVersion"]/@value)'));

        $plain = $this->generator(['bootstrap4' => false]);
        foreach (['_form.php', '_search.php'] as $template) {
            $source = $plain->render("views/$template");
            self::assertStringContainsString('use yii\widgets\ActiveForm;', $source);
            self::assertStringNotContainsString('ActiveForm::LAYOUT_', $source);
        }
        $plain->internalColumns = ['verlock', 'published_on', 'owner_id', 'score'];
        self::assertStringNotContainsString('<details', $plain->render('views/_search.php'));

        $plain->internalColumns = ['verlock', 'published_on', 'owner_id'];
        self::assertStringContainsString("'score')->input('number'", $plain->render('views/_search.php'));
    }

    public function testPlanningLeavesFilesUntouchedAndDefaultWritingPreservesCustomForm(): void
    {
        $form = $this->root . '/_form.php';
        $search = $this->root . '/_search.php';
        $custom = "<?php\n// Application-owned form.\n";
        file_put_contents($form, $custom);

        $generator = $this->generator();
        $writer = new GeneratedFiles($this->root);
        $plan = $writer->plan([
            $form => $generator->render('views/_form.php'),
            $search => $generator->render('views/_search.php'),
        ], false);
        self::assertSame('preserved', $plan[$form]['operation']);
        self::assertSame('create', $plan[$search]['operation']);
        self::assertSame($custom, file_get_contents($form));
        self::assertFileDoesNotExist($search);

        $writer->write($plan);
        self::assertSame($custom, file_get_contents($form));
        self::assertSame($plan[$search]['content'], file_get_contents($search));
    }

    private function generator(array $config = []): Generator
    {
        return new Generator($config + [
            'template' => 'project',
            'templates' => ['project' => '@project/modules/generator/_gii/crud/templates'],
            'modelClass' => LayoutRecord::class,
            'controllerClass' => 'backend\controllers\LayoutController',
            'searchModelClass' => 'backend\models\search\LayoutSearch',
            'internalColumns' => ['verlock'],
        ]);
    }

    private function renderView(string $source, ActiveRecord|DynamicModel $model): string
    {
        $file = $this->root . '/generated.php';
        file_put_contents($file, $source);
        $app = Yii::$app;
        $previousController = $app->controller;
        $components = $app->getComponents(false) + $app->getComponents();
        $replaced = array_intersect_key($components, array_flip(['request', 'response', 'user', 'view']));
        $controller = new Controller('layout', $app);
        $view = new View();
        $view->setAssetManager(new AssetManager(['bundles' => false, 'basePath' => $this->root, 'baseUrl' => '/assets']));
        $request = new Request([
            'scriptUrl' => '/index.php',
            'url' => '/index.php',
            'cookieValidationKey' => 'generator-layout-test',
        ]);
        $accessChecker = $this->createMock(CheckAccessInterface::class);
        $accessChecker->method('checkAccess')->willReturn(false);
        $user = new User([
            'identityClass' => \common\models\User::class,
            'enableSession' => false,
            'accessChecker' => $accessChecker,
        ]);
        try {
            $app->controller = $controller;
            $app->setComponents([
                'request' => $request,
                'response' => new Response(),
                'user' => $user,
                'view' => $view,
            ]);
            return $view->renderFile($file, ['model' => $model], $controller);
        } finally {
            $app->setComponents($replaced + ['request' => null, 'response' => null, 'user' => null, 'view' => null]);
            $app->controller = $previousController;
        }
    }

    private function xpath(string $html): DOMXPath
    {
        $document = new DOMDocument();
        $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
        return new DOMXPath($document);
    }
}

final class LayoutRecord extends ActiveRecord
{
    public static ?TableSchema $schema = null;

    public static function getTableSchema(): TableSchema
    {
        return self::$schema;
    }

    public function rules(): array
    {
        return [[$this->attributes(), 'safe']];
    }

    public function getOwner()
    {
        return $this->hasOne(self::class, ['code' => 'owner_id']);
    }
}
