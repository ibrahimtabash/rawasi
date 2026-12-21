<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContactSubject;
use App\Enums\MessageStatus;
use App\Enums\PledgeStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\DonationPledge;
use Carbon\CarbonInterface;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const CHART_DAYS = 14;

    public function __invoke(): View
    {
        $monthStart = now()->startOfMonth();
        $lastMonthStart = now()->subMonthNoOverflow()->startOfMonth();

        $messagesThisMonth = ContactMessage::where('created_at', '>=', $monthStart)->count();
        $messagesLastMonth = ContactMessage::whereBetween('created_at', [$lastMonthStart, $monthStart])->count();

        $activePledges = DonationPledge::where('status', '!=', PledgeStatus::Cancelled);

        $stats = [
            'unread_messages' => ContactMessage::unread()->count(),
            'open_messages' => ContactMessage::whereIn('status', [MessageStatus::New, MessageStatus::InProgress])->count(),
            'total_messages' => ContactMessage::count(),
            'messages_this_month' => $messagesThisMonth,
            'messages_trend' => $this->trend($messagesThisMonth, $messagesLastMonth),
            'partnership_requests' => ContactMessage::where('subject', ContactSubject::Partnership)->count(),
            'total_pledges' => (clone $activePledges)->count(),
            'pledged_amount' => (float) (clone $activePledges)->sum('amount'),
            'received_amount' => (float) DonationPledge::where('status', PledgeStatus::Received)->sum('amount'),
            'unread_pledges' => DonationPledge::unread()->count(),
        ];

        $subjectCounts = ContactMessage::selectRaw('subject, count(*) as total')
            ->groupBy('subject')
            ->pluck('total', 'subject');

        $subjects = collect(ContactSubject::cases())->map(fn (ContactSubject $s) => [
            'label' => $s->label(),
            'value' => (int) ($subjectCounts[$s->value] ?? 0),
        ]);

        return view('admin.dashboard', [
            'stats' => $stats,
            'chart' => $this->activityChart(),
            'subjects' => $subjects,
            'subjectsMax' => max(1, $subjects->max('value')),
            'recentMessages' => ContactMessage::latest()->limit(6)->get(),
            'recentPledges' => DonationPledge::latest()->limit(5)->get(),
        ]);
    }

    /**
     * Daily submission counts for the last CHART_DAYS days.
     *
     * @return array{days: list<array{label: string, date: string, messages: int, pledges: int}>, max: int}
     */
    private function activityChart(): array
    {
        $from = now()->subDays(self::CHART_DAYS - 1)->startOfDay();

        $count = fn (string $model) => $model::where('created_at', '>=', $from)
            ->pluck('created_at')
            ->countBy(fn (CarbonInterface $d) => $d->toDateString());

        $messages = $count(ContactMessage::class);
        $pledges = $count(DonationPledge::class);

        $days = [];
        for ($i = 0; $i < self::CHART_DAYS; $i++) {
            $day = $from->addDays($i);
            $key = $day->toDateString();
            $days[] = [
                'label' => $day->translatedFormat('j M'),
                'date' => $key,
                'messages' => (int) ($messages[$key] ?? 0),
                'pledges' => (int) ($pledges[$key] ?? 0),
            ];
        }

        $max = max(1, ...array_map(fn ($d) => $d['messages'] + $d['pledges'], $days));

        return ['days' => $days, 'max' => $max];
    }

    private function trend(int $current, int $previous): ?int
    {
        if ($previous === 0) {
            return $current > 0 ? null : 0;
        }

        return (int) round((($current - $previous) / $previous) * 100);
    }
}
