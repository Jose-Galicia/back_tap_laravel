<?php

namespace App\Extensions;

use SessionHandlerInterface;
use MongoDB\Collection;

class MongoSessionHandler implements SessionHandlerInterface
{
    protected Collection $collection;

    public function __construct(Collection $collection)
    {
        $this->collection = $collection;
    }

    public function open($savePath, $sessionName): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    public function read($sessionId): string
    {
        $session = $this->collection->findOne(['_id' => $sessionId]);

        return $session['payload'] ?? '';
    }

    public function write($sessionId, $data): bool
    {
        $this->collection->updateOne(
            ['_id' => $sessionId],
            [
                '$set' => [
                    '_id' => $sessionId,
                    'id' => $sessionId, // ✅ Esto evita el error del índice único
                    'payload' => $data,
                    'last_activity' => time(),
                ],
            ],
            ['upsert' => true]
        );

        return true;
    }

    public function destroy($sessionId): bool
    {
        $this->collection->deleteOne(['_id' => $sessionId]);

        return true;
    }

    public function gc($maxLifetime): int|false
    {
        $result = $this->collection->deleteMany([
            'last_activity' => ['$lt' => time() - $maxLifetime],
        ]);

        return $result->getDeletedCount();
    }
}