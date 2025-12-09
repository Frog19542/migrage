<?php

use app\models\Course;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\CourseSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Courses';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="course-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Course', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],
        'id',
        'title',
        'description:ntext',
        [
            'attribute' => 'image_url',
            'format' => 'html',
            'value' => function($model) {
                if (!$model->image_url) {
                    return 'Нет изображения';
                }
                return Html::img($model->image_url, [
                    'width' => 50, 
                    'height' => 50, 
                    'style' => 'object-fit: cover; border-radius: 4px;',
                    'onerror' => "this.style.display='none'; this.parentNode.innerHTML='<span class=\"text-danger\">Ошибка</span>';"
                ]);
            }
        ],
        'price',
        [
            'attribute' => 'category_id',
            'value' => function($model) {
                return $model->category ? $model->category->name : 'Без категории';
            },
            'label' => 'Категория',
        ],
        ['class' => 'yii\grid\ActionColumn'],
    ],
]); ?>

</div>
