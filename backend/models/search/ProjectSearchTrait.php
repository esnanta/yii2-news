<?php

namespace backend\models\search;

use yii\base\Model;

trait ProjectSearchTrait
{
    public function behaviors(): array
    {
        return [];
    }

    public function safeAttributes(): array
    {
        // Read-only search inputs include date and audit filters protected on persistence models.
        return Model::safeAttributes();
    }
}
