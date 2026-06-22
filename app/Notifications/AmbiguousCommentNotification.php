<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Comment;

class AmbiguousCommentNotification extends Notification
{
    use Queueable;

    protected $comment;
    protected $type; // 'ambiguous' atau 'negative'

    public function __construct(Comment $comment, string $type)
    {
        $this->comment = $comment;
        $this->type    = $type;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $isNegative = $this->type === 'negative';

        return [
            'comment_id'  => $this->comment->id ?? null,
            'thread_id'   => $this->comment->thread_id,
            'thread_title'=> $this->comment->thread->title,
            'user_name'   => $this->comment->user->name,
            'body'        => $this->comment->body,
            'type'        => $this->type,
            'message'     => $isNegative
                ? "⚠️ Komentar negatif dari {$this->comment->user->name} lolos filter di thread \"{$this->comment->thread->title}\""
                : "🔍 Komentar ambigu dari {$this->comment->user->name} perlu ditinjau di thread \"{$this->comment->thread->title}\"",
        ];
    }
}