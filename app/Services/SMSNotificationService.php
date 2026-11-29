<?php

namespace App\Services;

use App\Interfaces\NotificationServiceInterface;

class SMSNotificationService implements NotificationServiceInterface
{
    public function sendNotification($message)
    {
        // Logic to send SMS notification
        return "SMS notification sent: " . $message;
    }
}