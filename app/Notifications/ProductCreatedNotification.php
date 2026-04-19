<?php

namespace App\Notifications;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProductCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Product $product)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Produto criado')
            ->line('Um novo produto foi criado.')
            ->line('UUID: ' . $this->product->uuid)
            ->line('Nome: ' . $this->product->name)
            ->line('Slug: ' . $this->product->slug)
            ->line('Preço: ' . $this->product->price);
    }
}