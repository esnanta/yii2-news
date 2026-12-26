<?php

namespace tests\common\fixtures;

use common\models\WidgetCarouselItem;
use yii\test\ActiveFixture;

class WidgetCarouselItemFixture extends ActiveFixture
{
    public $modelClass = WidgetCarouselItem::class;
    public $depends = [
        WidgetCarouselFixture::class,
    ];
}
