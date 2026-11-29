<?php

namespace App\Services;

use App\Interfaces\NotificationServiceInterface;

class EmailNotificationService implements NotificationServiceInterface
{
    public function sendNotification($message)
    {
        // Logic to send email notification
        return "Email notification sent: " . $message;
    }
}