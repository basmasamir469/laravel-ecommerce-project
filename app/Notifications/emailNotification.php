<?php

namespace App\Notifications;

use Illuminate\Support\Facades\Mail;

class emailNotification implements Notification
{
    protected $messageBuilder;

    public function __construct(NotificationMessageBuilder $messageBuilder)
    {
        $this->messageBuilder = $messageBuilder;
    }

    public function send($type, $order, $recipientName, array $context = [])
    {
        $emailContent = $this->messageBuilder->build($type, $order, $recipientName, $context);

        Mail::send(['html' => 'emails.order_email'], $emailContent, function ($message) use ($emailContent) {
            $message->to($emailContent['recipient'], $emailContent['recipient_name'])
                ->subject($emailContent['subject']);
            $message->from('codetalentum@btao.in', isset($emailContent['sender_name']) ? $emailContent['sender_name'] : 'Gainaloe');
        });
    }
}
