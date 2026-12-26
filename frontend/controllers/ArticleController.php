<?php

namespace frontend\controllers;

use common\models\project\Article;
use common\models\project\ArticleAttachment;
use common\models\project\ArticleTag;
use frontend\models\search\ArticleSearch;
use yii\web\Controller;
use common\models\Article as StarterKitArticle;
use Yii;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * @author Eugene Terentev <eugene@terentev.net>
 */
class ArticleController extends Controller
{
    private const POSTS_PER_PAGE = 8;
    private const ARCHIVE_MONTHS_COUNT = 12;
    public $layout = '/column2_blog';

    public function behaviors(): array
    {
        return ['verbs' => [
            'class' => VerbFilter::class,
            'actions' => ['index' => ['GET', 'HEAD'], 'view' => ['GET', 'HEAD'], 'attachment-download' => ['GET', 'HEAD']],
        ]];
    }

    /** @return string */
    public function actionIndex()
    {
        $searchModel = new ArticleSearch();
        $params = \Yii::$app->request->queryParams;

        $form = $searchModel->formName();
        if (isset($params[$form]) && !is_array($params[$form])) {
            unset($params[$form]);
        }

        // Support legacy query params while keeping filtering centralized in ArticleSearch.
        $tag = Yii::$app->request->get('tag', '');
        $tag = is_string($tag) ? trim($tag) : '';
        if ('' !== $tag) {
            $params[$searchModel->formName()]['tag'] = $tag;
        }

        $cat = \Yii::$app->request->get('cat');
        if (is_scalar($cat) && ctype_digit((string) $cat)) {
            $params[$searchModel->formName()]['category_id'] = (int) $cat;
        }

        $dataProvider = $searchModel->search($params);
        $dataProvider->pagination->pageSize = self::POSTS_PER_PAGE;
        $dataProvider->getSort()->defaultOrder = ['published_at' => SORT_DESC];
        $this->view->params['archive'] = Article::find()->getFullArchive()
            ->limit(self::ARCHIVE_MONTHS_COUNT)->asArray()->all();

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * @param mixed $slug
     *
     * @return string
     *
     * @throws NotFoundHttpException
     */
    public function actionView(string $slug): string
    {
        $model = Article::find()->published()->with(['author', 'category', 'articleAttachments'])->andWhere(['slug' => $slug])->one();
        if (!$model) {
            throw new NotFoundHttpException();
        }

        $viewFile = 'view';
        if ($model->view && $model->view !== 'index' && !str_starts_with($model->view, '_') && preg_match(StarterKitArticle::VIEW_PATTERN, $model->view)) {
            $candidate = $this->getViewPath() . '/' . $model->view . '.php';
            $theme = $this->getView()->theme;
            if (is_file($theme?->applyTo($candidate) ?? $candidate)) {
                $viewFile = $model->view;
            }
        }
        $relatedArticles = $model->category ? Article::find()->published()
            ->andWhere(['category_id' => $model->category_id])->andWhere(['<>', 'id', $model->id])
            ->orderBy(['published_at' => SORT_DESC, 'id' => SORT_DESC])->limit(4)->all() : [];
        $tags = [];
        foreach (ArticleTag::find()->with('tag')->where(['article_id' => $model->id])->all() as $link) {
            if ($link->tag !== null) {
                $tags[] = $link->tag;
            }
        }
        $countsView = Yii::$app->request->isGet;
        $html = $this->render($viewFile, [
            'model' => $model,
            'tags' => $tags,
            'relatedArticles' => $relatedArticles,
            'viewCount' => (int) $model->view_count + (int) $countsView,
        ]);
        if ($countsView) {
            $model->updateCounters(['view_count' => 1]);
        }
        return $html;
    }

    public function actionAttachmentDownload(int $id): Response
    {
        $model = ArticleAttachment::findOne($id);
        if ($model === null || !Article::find()->published()->byId($model->article_id)->exists()) {
            throw new NotFoundHttpException();
        }

        $root = realpath(Yii::getAlias('@storage/web/source'));
        $path = (string) $model->path;
        if ($root === false || $path === '' || preg_match('~(?:^/|(?:^|/)\.\.(?:/|$)|[\x00-\x1f])~', $path)
            || str_contains($path, chr(92))) {
            throw new NotFoundHttpException();
        }
        $file = realpath($root . DIRECTORY_SEPARATOR . $path);
        if ($file === false || !str_starts_with($file, $root . DIRECTORY_SEPARATOR)
            || !is_file($file) || !is_readable($file)) {
            throw new NotFoundHttpException();
        }

        return Yii::$app->response->sendFile($file, $model->name ?: basename($file));
    }
}
