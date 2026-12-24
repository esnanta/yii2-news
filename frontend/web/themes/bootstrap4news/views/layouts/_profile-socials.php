<?php

use common\service\LayoutService;
use yii\helpers\Html;

$links = [];
foreach ($accounts as $account) {
    if ((int) $account->is_visible !== 1) {
        continue;
    }
    $link = LayoutService::getSocialLink($account->profile_url ?: $account->description, $account->platform?->code);
    if ($link === null) {
        continue;
    }
    $links[] = Html::tag('li', Html::a(
        Html::tag('i', '', ['class' => $link['icon'], 'aria-hidden' => 'true']),
        $link['url'],
        ['class' => 'text-secondary', 'aria-label' => $account->platform?->title ?? 'Social profile',
            'target' => '_blank', 'rel' => 'noopener noreferrer']
    ), ['class' => 'list-inline-item mx-2']);
}
if ($links) {
    echo Html::tag('ul', implode('', $links), ['class' => 'list-inline text-center mb-2']);
}
