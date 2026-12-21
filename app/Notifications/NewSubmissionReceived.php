<?php

namespace App\Notifications;

use App\Models\ContactMessage;
use App\Models\DonationPledge;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewSubmissionReceived extends Notification
{
    use Queueable;

    public function __construct(public ContactMessage|DonationPledge $submission) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $s = $this->submission;

        if ($s instanceof ContactMessage) {
            return (new MailMessage)
                ->subject(__('admin.mail.contact_subject', ['name' => $s->name]))
                ->greeting(__('admin.mail.greeting'))
                ->line(__('admin.mail.contact_intro'))
                ->line(__('admin.fields.name').': '.$s->name)
                ->line(__('admin.fields.phone').': '.$s->phone)
                ->line(__('admin.fields.email').': '.$s->email)
                ->line(__('admin.fields.subject').': '.$s->subject->label())
                ->line(__('admin.fields.message').': '.$s->message)
                ->action(__('admin.mail.open'), route('admin.messages.show', $s))
                ->replyTo($s->email, $s->name);
        }

        return (new MailMessage)
            ->subject(__('admin.mail.donation_subject', ['name' => $s->name, 'amount' => $s->formattedAmount()]))
            ->greeting(__('admin.mail.greeting'))
            ->line(__('admin.mail.donation_intro'))
            ->line(__('admin.fields.name').': '.$s->name)
            ->line(__('admin.fields.email').': '.$s->email)
            ->line(__('admin.fields.amount').': '.$s->formattedAmount())
            ->when($s->message, fn (MailMessage $m) => $m->line(__('admin.fields.message').': '.$s->message))
            ->action(__('admin.mail.open'), route('admin.donations.show', $s))
            ->replyTo($s->email, $s->name);
    }
}
