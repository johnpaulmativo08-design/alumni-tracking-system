<?php

namespace App\Libraries;

/**
 * In-app notifications (the bell). Email stays in Mailer; this is the portal inbox.
 */
class Notify
{
    public static function user(int $userId, string $type, string $title, ?string $body = null, ?string $url = null): void
    {
        db_connect()->table('notifications')->insert([
            'user_id' => $userId, 'type' => $type, 'title' => mb_substr($title, 0, 200),
            'body' => $body !== null ? mb_substr($body, 0, 500) : null, 'url' => $url, 'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /** Send to many users at once. @return int number notified */
    public static function many(array $userIds, string $type, string $title, ?string $body = null, ?string $url = null): int
    {
        $now  = date('Y-m-d H:i:s');
        $rows = array_map(static fn ($id) => ['user_id' => (int) $id, 'type' => $type, 'title' => mb_substr($title, 0, 200),
            'body' => $body !== null ? mb_substr($body, 0, 500) : null, 'url' => $url, 'created_at' => $now], array_unique($userIds));
        foreach (array_chunk($rows, 500) as $chunk) {
            db_connect()->table('notifications')->insertBatch($chunk);
        }

        return count($rows);
    }

    public static function unreadCount(int $userId): int
    {
        return db_connect()->table('notifications')->where('user_id', $userId)->where('read_at', null)->countAllResults();
    }
}
