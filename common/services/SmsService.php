<?php

namespace common\services;

use common\models\Book;
use common\models\Subscription;

/**
 * Отправка SMS через smspilot.ru (для теста — ключ-эмулятор, реальная отправка не происходит).
 */
class SmsService
{
    /** @var string API-ключ (эмулятор: XXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZXXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZ) */
    public $apikey = '';

    public function __construct($config = [])
    {
        foreach ($config as $k => $v) {
            if (property_exists($this, $k)) {
                $this->$k = $v;
            }
        }
        if ($this->apikey === '' && isset(\Yii::$app->params['smspilotApikey'])) {
            $this->apikey = \Yii::$app->params['smspilotApikey'];
        }
        if ($this->apikey === '') {
            $this->apikey = getenv('SMSPILOT_APIKEY') ?: '';
        }
    }

    /**
     * Уведомить подписчиков авторов о новой книге.
     */
    public function notifyNewBook(Book $book)
    {
        if ($this->apikey === '') {
            \Yii::info('SmsService: apikey не задан, SMS не отправляются.', __METHOD__);
            return;
        }
        $authorIds = $book->getAuthors()->select('id')->column();
        if (empty($authorIds)) {
            return;
        }
        $subs = Subscription::find()
            ->where(['author_id' => $authorIds])
            ->all();
        $text = 'Новая книга: ' . $book->title . ' (' . $book->year . '). Каталог книг.';
        foreach ($subs as $sub) {
            $this->send($sub->phone, $text);
        }
    }

    /**
     * Отправить SMS на номер.
     * @param string $phone Номер в формате 79081234567
     * @param string $text Текст сообщения
     * @return bool Успех
     */
    public function send($phone, $text)
    {
        $phone = preg_replace('/\D/', '', $phone);
        if (strlen($phone) < 10) {
            return false;
        }
        if (strpos($phone, '7') !== 0 && strpos($phone, '8') !== 0) {
            $phone = '7' . $phone;
        }
        $url = 'https://smspilot.ru/api.php?' . http_build_query([
            'send' => $text,
            'to' => $phone,
            'apikey' => $this->apikey,
            'format' => 'json',
        ]);
        $ctx = stream_context_create(['http' => ['timeout' => 10]]);
        $raw = @file_get_contents($url, false, $ctx);
        if ($raw === false) {
            \Yii::warning('SmsService: не удалось выполнить запрос к API.', __METHOD__);
            return false;
        }
        $data = json_decode($raw, true);
        if (isset($data['error'])) {
            \Yii::warning('SmsService: ' . ($data['error']['description_ru'] ?? $data['error']['description'] ?? 'Unknown'), __METHOD__);
            return false;
        }
        return true;
    }
}
