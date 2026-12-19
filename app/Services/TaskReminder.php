<?php

namespace App\Services;

use App\Models\Post;
use Illuminate\Support\Facades\Log;
use Smronju\NativephpLocalNotifications\Facades\LocalNotifications;

class TaskReminder
{
    // Statuses that mean "no reminder needed"
    private const FINISHED_STATUSES = ['completed', 'done', 'cancelled'];

    public static function schedule(Post $post): void
    {
        // Always clear the old reminder first (handles edits)
        self::cancel($post);

        // Skip if there is no date/time, or the post is finished
        if (! $post->scheduler || in_array($post->status, self::FINISHED_STATUSES, true)) {
            return;
        }

        // Skip if that moment has already passed
        if ($post->scheduler->isPast()) {
            return;
        }

        LocalNotifications::schedule(
            id: self::idFor($post),
            title: 'Reminder: ' . ucfirst($post->priority),
            body: $post->title,
            at: $post->scheduler,
        );
    }

    public static function cancel(Post $post): void
    {
        LocalNotifications::cancel(self::idFor($post));
    }

    private static function idFor(Post $post): string
    {
        return 'post-' . $post->id;
    }
}