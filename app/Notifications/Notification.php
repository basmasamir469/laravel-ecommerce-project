<?php

namespace App\Notifications;

interface Notification
{
    public function send($type, $order, $recipientName, array $context = []);
}
