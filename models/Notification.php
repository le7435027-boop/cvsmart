<?php

class Notification extends BaseModel
{
    protected $table = 'notifications';
    protected $fillable = ['user_id', 'title', 'body', 'is_read', 'created_at'];

    public function push(int $userId, string $title, ?string $body = null): int
    {
        return $this->insert([
            'user_id'    => $userId,
            'title'      => mb_substr($title, 0, 255),
            'body'       => $body,
            'is_read'    => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function byUser(int $userId, int $limit = 50): array
    {
        $limit = max(1, min(200, $limit));
        return $this->fetchAll("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC, id DESC LIMIT $limit", [$userId]);
    }

    public function unreadCount(int $userId): int
    {
        return $this->count('user_id = ? AND is_read = 0', [$userId]);
    }

    public function markRead(int $id, int $userId): void
    {
        $this->run("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?", [$id, $userId]);
    }

    public function markAllRead(int $userId): void
    {
        $this->run("UPDATE notifications SET is_read = 1 WHERE user_id = ?", [$userId]);
    }
}
