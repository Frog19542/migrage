<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Course $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Courses', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="course-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?php if ($model->image): ?>
        <div class="course-image">
            <?= Html::img('/' . $model->image, ['width' => 300, 'class' => 'img-thumbnail']) ?>
        </div>
        <br>
    <?php endif; ?>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            'description:ntext',
            [
                'attribute' => 'price',
                'value' => function($model) {
                    return number_format($model->price, 2) . ' ₽';
                }
            ],
            [
                'attribute' => 'category_id',
                'value' => function($model) {
                    return $model->category ? $model->category->name : 'Не указана';
                }
            ],
        ],
    ]) ?>

</div>