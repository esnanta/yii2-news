<?php

use yii\helpers\StringHelper;

/** @var string $modelNamespace */
/** @var string $queryBaseClass */
/** @var string $className */
/** @var string $queryClassName */

echo "<?php\n";
?>

namespace <?= $modelNamespace ?>\query;

use <?= $queryBaseClass ?>;

/**
 * Query scopes for the <?= $className ?> model.
 */
class <?= $queryClassName ?> extends <?= StringHelper::basename($queryBaseClass) . "\n" ?>
{
}
