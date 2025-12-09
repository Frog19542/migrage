<?php

namespace app\models;

use Yii;
use yii\web\UploadedFile;

/**
 * This is the model class for table "courses".
 *
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property float|null $price
 * @property int $category_id
 * @property string|null $image
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Category $category
 */
class Course extends \yii\db\ActiveRecord
{
    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'courses';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'category_id'], 'required'],
            [['description'], 'string'],
            [['price'], 'number'],
            [['category_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['title', 'image'], 'string', 'max' => 255],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'checkExtensionByMimeType' => false],
            [['category_id'], 'exist', 'skipOnError' => true, 
                'targetClass' => '\app\models\Category', 
                'targetAttribute' => ['category_id' => 'id']
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'description' => 'Описание',
            'price' => 'Цена',
            'image' => 'Изображение',
            'imageFile' => 'Загрузить изображение',
            'category_id' => 'Категория',
            'created_at' => 'Дата создания',
            'updated_at' => 'Дата обновления',
        ];
    }

    /**
     * Загрузка изображения
     */
    public function uploadImage()
    {
        if ($this->imageFile) {
            $directory = 'uploads/courses/';
            if (!is_dir($directory)) {
                mkdir($directory, 0777, true);
            }
            
            $fileName = time() . '_' . $this->imageFile->baseName . '.' . $this->imageFile->extension;
            $path = $directory . $fileName;
            
            if ($this->imageFile->saveAs($path)) {
                $this->image = $path;
                return $this->save(false);
            }
        }
        return false;
    }

    /**
     * Gets query for [[Category]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }
}