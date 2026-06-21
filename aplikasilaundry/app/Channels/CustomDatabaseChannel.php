<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;

class CustomDatabaseChannel
{
    /**
     * Send the given notification.
     *
     * @param  mixed  $notifiable
     * @param  \Illuminate\Notifications\Notification  $notification
     * @return \Illuminate\Database\Eloquent\Model
     */
    public function send($notifiable, Notification $notification)
    {
        $data = $notification->toCustomDatabase($notifiable);

        return $notifiable->notifications()->create([
            'title'   => $data['title'],
            'message' => $data['message'],
            'is_read' => false,
        ]);
    }
}
