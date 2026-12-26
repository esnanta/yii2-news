<?php
/**
 * @author Eugene Terentev <eugene@terentev.net>
 */
$now = time();
$past = gmdate('Y-m-d H:i:s', $now - \cheatsheet\Time::SECONDS_IN_A_DAY);
$future = gmdate('Y-m-d H:i:s', $now + \cheatsheet\Time::SECONDS_IN_A_YEAR);

return [
    [
        'id' => 1,
        'slug' => 'test-article-1',
        'title' => 'Test Article 1',
        'body' => 'Lorem ipsum',
        'category_id' => 1,
        'status' => 1,
        'created_by' => 1,
        'updated_by' => 1,
        'published_at' => $past,
        'created_at' => $past,
        'updated_at' => $past,
        'uuid' => 'f4ad9fad-7bee-4690-b23c-87764151cb79',
    ],
    [
        'id' => 2,
        'slug' => 'test-article-2',
        'title' => 'Test Article 2',
        'body' => 'Lorem ipsum',
        'category_id' => 1,
        'created_by' => 1,
        'updated_by' => 1,
        'status' => 1,
        'published_at' => $future,
        'created_at' => $past,
        'updated_at' => $past,
        'uuid' => '81c56da3-d3cd-482f-8ba3-cb10a3d633f3',
    ]
];
