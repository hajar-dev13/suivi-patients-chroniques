<?php

namespace App\Policies;

use App\Models\Notification;
use App\Models\User;

class NotificationPolicy
{
    // On ne marque comme lues que ses propres notifications
    public function marquerLue(User $user, Notification $notification): bool
    {
        return (int) $notification->user_id === (int) $user->id;
    }
}