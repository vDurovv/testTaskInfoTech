<?php

namespace common\services;

use common\models\Author;
use common\models\Book;
use common\repositories\AuthorRepository;
use common\repositories\BookRepository;
use common\repositories\SubscriptionRepository;
use yii\web\UploadedFile;

/**
 * Бизнес-логика каталога книг: создание/обновление книги, работа со связями и уведомлениями.
 *
 * Здесь концентрируем все операции с БД вокруг книг, чтобы модель Book оставалась "тонкой".
 */
class CatalogService
{
    /** @var BookRepository */
    private $books;

    /** @var AuthorRepository */
    private $authors;

    /** @var SubscriptionRepository */
    private $subscriptions;

    /** @var SmsService */
    private $smsService;

    public function __construct(
        BookRepository $books,
        AuthorRepository $authors,
        SubscriptionRepository $subscriptions,
        SmsService $smsService
    ) {
        $this->books = $books;
        $this->authors = $authors;
        $this->subscriptions = $subscriptions;
        $this->smsService = $smsService;
    }

    /**
     * Создать новую книгу.
     */
    public function createBook(Book $book, ?UploadedFile $coverFile = null): bool
    {
        $book->created_at = time();

        if ($coverFile) {
            $this->handleCoverUpload($book, $coverFile);
        }

        if (!$this->books->save($book)) {
            return false;
        }

        $this->syncAuthors($book, (array)$book->authorIds);
        $this->notifySubscribers($book);

        return true;
    }

    /**
     * Обновить существующую книгу.
     */
    public function updateBook(Book $book, ?UploadedFile $coverFile = null): bool
    {
        if ($coverFile) {
            $this->handleCoverUpload($book, $coverFile);
        }

        if (!$this->books->save($book)) {
            return false;
        }

        $this->syncAuthors($book, (array)$book->authorIds);

        return true;
    }

    /**
     * Загрузить обложку в каталог и обновить cover_path.
     */
    private function handleCoverUpload(Book $book, UploadedFile $file): void
    {
        $dir = \Yii::getAlias('@frontend/web/uploads/books');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = uniqid('cover_') . '.' . $file->extension;
        $path = $dir . '/' . $name;

        if ($file->saveAs($path)) {
            $book->cover_path = $name;
        }
    }

    /**
     * Обновить связи книга-авторы в таблице book_author.
     *
     * @param int[] $authorIds
     */
    private function syncAuthors(Book $book, array $authorIds): void
    {
        // Удаляем старые связи
        $book->unlinkAll('authors', true);

        if (!$authorIds) {
            return;
        }

        foreach ($authorIds as $authorId) {
            $author = $this->authors->findById((int)$authorId);
            if ($author instanceof Author) {
                $book->link('authors', $author);
            }
        }
    }

    /**
     * Уведомить подписчиков авторов о новой книге.
     */
    private function notifySubscribers(Book $book): void
    {
        $authorIds = $book->getAuthors()->select('id')->column();
        if (!$authorIds) {
            return;
        }

        $subs = $this->subscriptions->findByAuthorIds($authorIds);
        if (!$subs) {
            return;
        }

        $text = 'Новая книга: ' . $book->title . ' (' . $book->year . ').';
        foreach ($subs as $sub) {
            $this->smsService->send($sub->phone, $text);
        }
    }
}