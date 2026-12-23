<?php

use yii\helpers\StringHelper;

/** @var console\modules\generator\_gii\model\Generator $generator */
/** @var string $modelNamespace */
/** @var string $baseClass */
/** @var string $queryClassName */
/** @var string $tableName */
/** @var array $properties */
/** @var array $relations */
/** @var string $className */
/** @var array $rules */
/** @var array $labels */

echo "<?php\n";
?>

namespace <?= $modelNamespace ?>\base;

use <?= $baseClass ?>;
use <?= $modelNamespace ?>\query\<?= $queryClassName ?>;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for <?= $generator->generateTableName($tableName) ?>.
 * Do not edit; put custom logic in the extended model.
 *
<?php foreach ($properties as $name => $property): ?>
 * @property <?= $property['type'] ?> $<?= $name . "\n" ?>
<?php endforeach; ?>
<?php foreach ($relations as $name => $relation): ?>
 * @property \<?= $generator->relationModelClass($relation[1]) . ($relation[2] ? '[]' : '|null') ?> $<?= lcfirst($name) . "\n" ?>
<?php endforeach; ?>
 */
class <?= $className ?> extends <?= StringHelper::basename($baseClass) . "\n" ?>
{
    public static function tableName(): string
    {
        return <?= var_export($generator->generateTableName($tableName), true) ?>;
    }

    public function rules(): array
    {
        return [
<?php foreach ($rules as $rule): ?>
            <?= $rule ?>,
<?php endforeach; ?>
        ];
    }

    public function attributeLabels(): array
    {
        return [
<?php foreach ($labels as $name => $label): ?>
            <?= var_export($name, true) ?> => <?= $generator->generateString($label) ?>,
<?php endforeach; ?>
        ];
    }

    public static function find(): <?= $queryClassName . "\n" ?>
    {
        return new <?= $queryClassName ?>(static::class);
    }
<?php foreach ($relations as $name => $relation): ?>

    public function get<?= $name ?>(): ActiveQuery
    {
        <?= $relation[0] . "\n" ?>
    }
<?php endforeach; ?>
}
