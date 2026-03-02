<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * Книга.
 *
 * @property int $id
 * @property string $title
 * @property int $year
 * @property string|null $description
 * @property string|null $isbn
 * @property string|null $cover_path
 * @property int $created_at
 * @property Author[] $authors
 */
class Book extends ActiveRecord
{
     /** @var UploadedFile|null файл обложки (только для формы) */
     public $coverFile;

    /** @var int[] ID авторов для формы (используется в формах и сервисах) */
    public $authorIds = [];

    public static function tableName()
    {
        return '{{%books}}';
    }

    public function rules()
    {
        return [
            [['title', 'year'], 'required'],
            [['year'], 'integer', 'min' => 1000, 'max' => 2100],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 255],
            [['isbn'], 'string', 'max' => 20],
            [['cover_path'], 'string', 'max' => 500],
            [['authorIds'], 'safe'],
            [['coverFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'jpg, jpeg, png, gif', 'maxSize' => 5 * 1024 * 1024],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'year' => 'Год выпуска',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'cover_path' => 'Обложка',
            'coverFile' => 'Фото обложки',
            'authorIds' => 'Авторы',
        ];
    }

    public function getAuthors()
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->viaTable('{{%book_author}}', ['book_id' => 'id']);
    }

    /** URL обложки для отображения */
    public function getCoverUrl()
    {
        if (!$this->cover_path) {
            return null;
        }
        return '/uploads/books/' . $this->cover_path;
    }
}
