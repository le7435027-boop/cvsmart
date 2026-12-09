<?php

class NotificationController extends Controller
{
    public function index()
    {
        $this->render('client/notifications/index', [
            'notifications' => (new Notification())->byUser($this->userId()),
        ], 'Thông báo');
    }

    // JSON: số thông báo chưa đọc (cho chuông trên thanh menu)
    public function unreadCount()
    {
        $this->json(['count' => (new Notification())->unreadCount($this->userId())]);
    }

    // POST
    public function markRead()
    {
        (new Notification())->markRead($this->intInput('id'), $this->userId());
        if ($this->input('ajax')) {
            $this->json(['ok' => true]);
        }
        $this->back('notifications');
    }

    // POST
    public function markAllRead()
    {
        (new Notification())->markAllRead($this->userId());
        $this->redirect('notifications');
    }
}
