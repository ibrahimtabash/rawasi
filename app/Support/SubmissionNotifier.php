<?php

namespace App\Support;

use App\Models\ContactMessage;
use App\Models\DonationPledge;
use App\Models\User;
use App\Notifications\NewSubmissionReceived;
use Illuminate\Support\Facades\Notification;
use Throwable;

class SubmissionNotifier
{
    /**
     * Email every dashboard admin (and the optional RAWASI_NOTIFY_EMAIL inbox)
     * about a new submission. Failures are reported but never block the
     * visitor — the record is already safely stored in the database.
     */
    public static function send(ContactMessage|DonationPledge $submission): void
    {
        try {
            $notification = new NewSubmissionReceived($submission);

            $admins = User::where('is_admin', true)->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, $notification);
            }

            $inbox = config('rawasi.notify_email');
            if (filled($inbox) && ! $admins->contains('email', $inbox)) {
                Notification::route('mail', $inbox)->notify($notification);
            }
        } catch (Throwable $e) {
            report($e);
        }
    }
}
