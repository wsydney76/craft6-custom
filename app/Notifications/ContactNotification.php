<?php

namespace App\Notifications;

use App\Data\ContactDTO;
use DateTime;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class ContactNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * The number of times the notification may be attempted.
     *
     * @var int
     */
    public $tries = 10;

    /**
     * The number of seconds the notification can run before timing out.
     *
     * @var int
     */
    public $timeout = 120;

    /**
     * The maximum number of unhandled exceptions to allow before failing.
     *
     * @var int
     */
    public $maxExceptions = 3;

    /**
     * Calculate the number of seconds to wait before retrying the notification.
     */
    public function backoff(): int
    {
        return 60;
    }

    /**
     * Determine the time at which the notification should timeout.
     */
    public function retryUntil(): DateTime
    {
        return now()->plus(minutes: 600);
    }

    /**
     * Create a new notification instance.
     */
    public function __construct(public ContactDTO $data)
    {
        //
    }

    public function databaseType(): string
    {
        return 'contact-notification';
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return new MailMessage()
            ->subject('Message from ' . $this->data->name)
            ->line('Name: ' . $this->data->name)
            ->line('Email: ' . $this->data->email)
            ->line(new HtmlString(nl2br(e($this->data->message))));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'name' => $this->data->name,
            'email' => $this->data->email,
            'message' => $this->data->message,
        ];
    }
}
