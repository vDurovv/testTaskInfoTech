<?php

namespace common\repositories;

use common\models\Subscription;

/**
 * Репозиторий для подписок на авторов.
 */
class SubscriptionRepository
{
    public function save(Subscription $subscription): bool
    {
        return $subscription->save();
    }

    /**
     * Подписки по авторам.
     *
     * @param int[] $authorIds
     * @return Subscription[]
     */
    public function findByAuthorIds(array $authorIds): array
    {
        if (!$authorIds) {
            return [];
        }

        return Subscription::find()
            ->where(['author_id' => $authorIds])
            ->all();
    }
}

