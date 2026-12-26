<?php

namespace common\models\project;

use common\models\project\base\Office as BaseOffice;
use yii\db\ActiveQuery;

/**
 * Domain model. Custom rules and behavior belong here.
 */
class Office extends BaseOffice
{
    public function getEmployments(): ActiveQuery
    {
        return $this->getJobTitles();
    }
}
