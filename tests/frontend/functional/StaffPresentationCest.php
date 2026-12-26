<?php

namespace tests\frontend;

use common\models\project\JobTitle;
use common\models\project\Office;
use common\models\project\SocialPlatform;
use common\models\project\Staff;
use common\models\project\StaffSocialAccount;
use frontend\controllers\StaffController;
use PHPUnit\Framework\Assert;
use Yii;
use yii\db\ActiveRecord;

class StaffPresentationCest
{
    public function listViewIsDefaultAndUsesPublicStaffFilters(FunctionalTester $I): void
    {
        $this->checkDirectory($I, false);
    }

    public function gridViewUsesNativeFiltersAndTheSameDirectory(FunctionalTester $I): void
    {
        Yii::$container->set(StaffController::class, ['indexView' => 'index-gridview']);
        try {
            $this->checkDirectory($I, true);
        } finally {
            Yii::$container->clear(StaffController::class);
        }
    }

    public function directoryOrdersByJobSequenceAndListViewStartsEachGroupOnANewRow(FunctionalTester $I): void
    {
        $prefix = uniqid('Job sequence ');
        $laterJob = $this->save(new JobTitle(['title' => "$prefix later job", 'sequence' => 20]));
        $earlierJob = $this->save(new JobTitle(['title' => "$prefix earlier job", 'sequence' => 10]));
        $later = $this->createStaff("$prefix A", ['job_title_id' => $laterJob->id]);
        $withoutJob = $this->createStaff("$prefix B");
        $earlier = $this->createStaff("$prefix Z", ['job_title_id' => $earlierJob->id]);
        $another = $this->createStaff("$prefix Y", ['job_title_id' => $earlierJob->id]);
        $params = ['StaffSearch' => ['title' => $prefix], 'sort' => 'title'];
        $expected = [$another->title, $earlier->title, $later->title, $withoutJob->title];

        $I->amOnRoute('/staff/index', $params);
        Assert::assertSame($expected, $I->grabMultiple('.staff-directory article h3 a'));
        Assert::assertSame(
            [$earlierJob->title, $laterJob->title, Yii::t('frontend', 'No job title')],
            $I->grabMultiple('.staff-directory .row > h2.col-12')
        );

        Yii::$container->set(StaffController::class, ['indexView' => 'index-gridview']);
        try {
            $I->amOnRoute('/staff/index', $params);
            Assert::assertSame($expected, $I->grabMultiple('.staff-directory tbody td:nth-child(2) a'));
        } finally {
            Yii::$container->clear(StaffController::class);
        }
    }

    public function detailOnlyShowsPublicProfileInformation(FunctionalTester $I): void
    {
        $office = $this->save(new Office(['title' => uniqid('Profile office ')]));
        $job = $this->save(new JobTitle(['title' => 'Public profile job', 'office_id' => $office->id]));
        $staff = $this->createStaff('Public profile example', [
            'office_id' => $office->id,
            'job_title_id' => $job->id,
            'description' => '<strong>Profile prose</strong>',
            'identity_number' => 'test-private-identity',
            'address' => 'test-private-address',
            'phone_number' => '555-private-phone',
            'email' => 'staff-private@example.org',
        ]);
        foreach (['visible' => StaffSocialAccount::FLAG_YES, 'hidden' => StaffSocialAccount::FLAG_NO] as $key => $flag) {
            $platform = $this->save(new SocialPlatform(['code' => uniqid('staff-'), 'title' => $key]));
            $this->save(new StaffSocialAccount([
                'staff_id' => $staff->id,
                'platform_id' => $platform->id,
                'is_visible' => $flag,
                'profile_url' => "https://example.org/staff-$key",
            ]));
        }

        $I->amOnRoute('/staff/view', ['id' => $staff->id]);
        $I->seeResponseCodeIs(200);
        $I->see($staff->title, 'h1');
        $I->see($office->title, '.staff-profile table');
        $I->see($job->title, '.staff-profile table');
        $I->seeElement('.staff-photo-placeholder');
        $I->seeElement('a[href="https://example.org/staff-visible"]');
        $I->dontSeeElement('a[href="https://example.org/staff-hidden"]');
        $I->seeInSource('&lt;strong&gt;Profile prose&lt;/strong&gt;');
        $I->seeLink(Yii::t('frontend', 'Back to staff directory'));
        foreach ([$staff->identity_number, $staff->address, $staff->phone_number, $staff->email] as $privateValue) {
            $I->dontSeeInSource($privateValue);
        }

        $I->sendAjaxPostRequest('/staff/view?id=' . $staff->id);
        $I->seeResponseCodeIs(405);
        $I->sendAjaxPostRequest('/staff/index');
        $I->seeResponseCodeIs(405);
        $I->amOnRoute('/staff/create');
        $I->seeResponseCodeIs(404);
    }

    private function checkDirectory(FunctionalTester $I, bool $grid): void
    {
        $prefix = uniqid('Directory ');
        $office = $this->save(new Office(['title' => "$prefix office"]));
        $job = $this->save(new JobTitle(['title' => "$prefix job", 'office_id' => $office->id]));
        $first = $this->createStaff("$prefix A", ['office_id' => $office->id, 'job_title_id' => $job->id]);
        $second = $this->createStaff("$prefix B", ['image' => [
            'base_url' => 'https://example.org',
            'path' => 'staff-example.jpg',
        ]]);
        $inactive = $this->createStaff("$prefix inactive", ['status' => Staff::STATUS_NOT_ACTIVE]);
        $deleted = $this->createStaff("$prefix deleted");
        Assert::assertTrue($deleted->softDelete());

        $I->amOnRoute('/staff/index', ['StaffSearch' => ['title' => $prefix], 'indexView' => 'index-gridview']);
        $I->seeResponseCodeIs(200);
        $I->seeLink($first->title);
        $I->seeLink($second->title);
        $I->see($office->title, '.staff-directory');
        $I->see($job->title, '.staff-directory');
        $I->seeElement('.staff-photo-placeholder');
        $I->seeElement('.staff-portrait img[alt="' . $second->title . '"]');
        $I->dontSee($inactive->title);
        $I->dontSee($deleted->title);
        if ($grid) {
            $I->seeElement('tr.filters input[name="StaffSearch[title]"]');
            $I->seeElement('tr.filters select[name="StaffSearch[job_title_id]"]');
            $I->seeElement('tr.filters select[name="StaffSearch[office_id]"]');
            $I->amOnRoute('/staff/index', ['StaffSearch' => ['title' => $prefix, 'office_id' => $office->id]]);
            $I->seeLink($first->title);
            $I->dontSee($second->title);
        } else {
            $I->seeElement('.staff-directory .media');
            $I->seeElement('.search-form input[name="StaffSearch[title]"]');
            $I->dontSeeElement('form select[name="StaffSearch[job_title_id]"]');
            $I->dontSeeElement('tr.filters');
            $I->submitForm('.staff-directory form.search-form', ['StaffSearch[title]' => $second->title]);
            $I->seeLink(Yii::t('frontend', 'Clear filters'));
            $I->seeLink($second->title);
            $I->dontSee($first->title);
        }

        $I->amOnRoute('/staff/index', ['StaffSearch' => ['title' => $prefix, 'job_title_id' => $job->id]]);
        $I->seeLink($first->title);
        $I->dontSee($second->title);

        $query = ['StaffSearch' => ['title' => $prefix], 'sort' => 'title', 'per-page' => 1];
        $I->amOnRoute('/staff/index', $query);
        $I->seeLink($first->title);
        $I->dontSee($second->title);
        $I->seeElement('.staff-directory .pagination');
        $I->amOnRoute('/staff/index', $query + ['page' => 2]);
        $I->seeLink($second->title);
        $I->dontSee($first->title);

        $I->amOnRoute('/staff/index', ['StaffSearch' => ['title' => "$prefix no match"]]);
        $I->see(Yii::t('frontend', 'No staff members found.'));
        $I->amOnRoute('/staff/view', ['id' => $second->id]);
        $I->seeResponseCodeIs(200);
        $I->see($second->title, '.staff-profile h1');
        $I->dontSeeElement('.staff-profile table');
        foreach ([$inactive, $deleted] as $unavailable) {
            $I->amOnRoute('/staff/view', ['id' => $unavailable->id]);
            $I->seeResponseCodeIs(404);
        }
    }

    private function createStaff(string $title, array $attributes = []): ActiveRecord
    {
        return $this->save(new Staff($attributes + [
            'title' => $title,
            'initial' => 'ST',
            'status' => Staff::STATUS_ACTIVE,
        ]));
    }

    private function save(ActiveRecord $model): ActiveRecord
    {
        Assert::assertTrue($model->save(), json_encode($model->getErrors()));

        return $model;
    }
}
