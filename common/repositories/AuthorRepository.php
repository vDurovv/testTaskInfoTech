<?php

namespace common\repositories;

use common\models\Author;

/**
 * Репозиторий для работы с авторами.
 */
class AuthorRepository
{
    public function findAllOrdered(): array
    {
        return Author::find()
            ->orderBy('name')
            ->all();
    }

    public function findById(int $id): ?Author
    {
        return Author::findOne($id);
    }

    public function save(Author $author): bool
    {
        return $author->save();
    }

    public function delete(Author $author): bool
    {
        return (bool)$author->delete();
    }
}

