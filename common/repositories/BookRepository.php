<?php

namespace common\repositories;

use common\models\Book;
use yii\data\ActiveDataProvider;

/**
 * Репозиторий для работы с книгами.
 */
class BookRepository
{
    public function getListDataProvider(): ActiveDataProvider
    {
        return new ActiveDataProvider([
            'query' => Book::find()
                ->with('authors')
                ->orderBy(['created_at' => SORT_DESC]),
            'pagination' => ['pageSize' => 10],
        ]);
    }

    public function findById(int $id): ?Book
    {
        return Book::find()
            ->with('authors')
            ->where(['id' => $id])
            ->one();
    }

    public function save(Book $book): bool
    {
        return $book->save();
    }

    public function delete(Book $book): bool
    {
        return (bool)$book->delete();
    }
}

