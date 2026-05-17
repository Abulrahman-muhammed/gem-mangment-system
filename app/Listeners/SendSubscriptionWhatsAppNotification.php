<?php
namespace App\Listeners;

use App\Events\SubscriptionCreated;
use App\Services\WhatsAppService;

class SendSubscriptionWhatsAppNotification
{
    public function __construct(
        private WhatsAppService $whatsApp
    ) {}

    public function handle(SubscriptionCreated $event): void
    {
        $s = $event->subscription;
        $message = "Hi {$s->member->name} 👋

        Your subscription is confirmed 🎉

        📦 Offer: {$s->offer->name}
        💰 Paid: {$s->amount_paid} EGP
        📅 Start: {$s->start_date}
        📅 End: {$s->end_date}

        Welcome to our Gym 💪";

        $this->whatsApp->sendMessage(
            $s->member->phone,
            $message
        );

    }
}