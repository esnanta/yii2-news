<?php

use project\modules\generator\_gii\crud\Generator;

/** @var Generator $generator */

$advanced = $generator->getAdvancedSearchColumns();
$bootstrap4 = $generator->usesBootstrap4();
$dateRanges = $generator->dateRangeColumns();
$fields = [];
foreach ($advanced as $attribute) {
    if (isset($dateRanges[$attribute])) {
        $fields[] = $attribute . '_from';
        $fields[] = $attribute . '_to';
    } else {
        $fields[] = $attribute;
    }
}
$fieldNames = implode(', ', array_map(static fn (string $name): string => var_export($name, true), $fields));
$gridFields = implode(', ', array_map(static fn (string $name): string => var_export($name, true), $generator->getGridFilterColumns()));

echo "<?php\n";
?>

<?php if ($generator->usesSelect2($advanced)): ?>
use kartik\select2\Select2;
<?php endif; ?>
use <?= $bootstrap4 ? 'yii\bootstrap4\ActiveForm' : 'yii\widgets\ActiveForm' ?>;
use yii\helpers\Html;
<?php if ($generator->usesAjax($advanced)): ?>
use yii\helpers\Url;
<?php endif; ?>

/**
 * @var yii\web\View $this
 * @var <?= $generator->searchModelClass ?> $model
<?php if (array_intersect($advanced, $generator->getIndexOptionAttributes()) !== []): ?>
 * @var array $options
<?php endif; ?>
 */
<?php if ($fields === []): ?>
// Add advanced filters here when a resource needs fields beyond the GridView filter row.
<?php else: ?>

$advancedValues = $model->getAttributes([<?= $fieldNames ?>]);
$open = array_filter($advancedValues, static fn ($value): bool => $value !== null && $value !== '') !== [];
<?= "?>\n" ?>

<details class="p-3" <?= "<?= \$open ? 'open' : '' ?>" ?>>
    <summary><?= "<?= Html::encode(" . $generator->generateString('Advanced search') . ") ?>" ?></summary>

    <?= '<?php $form = ActiveForm::begin([' . "\n" ?>
        'action' => ['index'],
        'method' => 'get',
        'options' => ['class' => 'mt-3'],
<?php if ($bootstrap4): ?>
        'layout' => ActiveForm::LAYOUT_HORIZONTAL,
        'fieldConfig' => [
            'horizontalCssClasses' => [
                'label' => 'col-sm-3 col-form-label',
                'wrapper' => 'col-sm-9',
                'offset' => 'col-sm-9 offset-sm-3',
            ],
        ],
<?php endif; ?>
    ]); <?= "?>\n" ?>
<?php if ($gridFields !== ''): ?>
    <?= "<?php foreach ([$gridFields] as \$attribute): ?>\n" ?>
        <?= '<?php if (is_scalar($model->$attribute) && $model->$attribute !== \'\'): ?>' . "\n" ?>
            <?= '<?= Html::activeHiddenInput($model, $attribute, [\'id\' => null]) ?>' . "\n" ?>
        <?= '<?php endif; ?>' . "\n" ?>
    <?= '<?php endforeach; ?>' . "\n" ?>
<?php endif; ?>
<?php foreach ($advanced as $attribute): ?>
<?php if (isset($dateRanges[$attribute])): ?>
<?php $groupId = "Html::encode(Html::getInputId(\$model, '{$attribute}_from') . '-range-label')"; ?>
    <div class="row" role="group" aria-labelledby="<?= "<?= $groupId ?>" ?>">
        <div class="<?= $bootstrap4 ? 'col-sm-3 col-form-label' : 'col-12' ?>" id="<?= "<?= $groupId ?>" ?>">
            <?= "<?= Html::encode(\$model->getAttributeLabel('$attribute')) ?>\n" ?>
        </div>
        <div class="<?= $bootstrap4 ? 'col-sm-9' : 'col-12' ?>">
            <div class="row">
<?php foreach (['from' => 'From', 'to' => 'To'] as $bound => $label): ?>
                <div class="col-12 col-sm-6">
<?php if ($bootstrap4): ?>
                    <?= "<?= \$form->field(\$model, '{$attribute}_$bound', [\n" ?>
                        'template' => "{label}\n{input}\n{error}",
                        'options' => ['class' => 'form-group'],
                        'labelOptions' => ['class' => ''],
                    <?= '])' ?>
<?php else: ?>
                    <?= "<?= \$form->field(\$model, '{$attribute}_$bound')" ?>
<?php endif; ?>
<?= "->input('date')->label(Html::encode(" . $generator->generateString($label) . ")) ?>\n" ?>
                </div>
<?php endforeach; ?>
            </div>
        </div>
    </div>
<?php else: ?>
    <?= '<?= ' . str_replace("\n", "\n    ", $generator->generateActiveSearchField($attribute)) . " ?>\n" ?>
<?php endif; ?>
<?php endforeach; ?>
    <div class="<?= $bootstrap4 ? 'offset-sm-3 d-flex flex-wrap align-items-center' : 'd-flex flex-wrap align-items-center' ?>">
        <?= '<?= Html::submitButton(' . $generator->generateString('Search') . ", ['class' => 'btn btn-primary my-1 text-wrap']) ?>\n" ?>
    </div>
    <?= '<?php ActiveForm::end(); ?>' . "\n" ?>
</details>
<?php endif; ?>
