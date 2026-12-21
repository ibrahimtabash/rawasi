<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PledgeStatus;
use App\Http\Controllers\Controller;
use App\Models\DonationPledge;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DonationPledgeController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.donations.index', [
            'pledges' => $this->filtered($request)->latest()->paginate(20)->withQueryString(),
            'statuses' => PledgeStatus::cases(),
            'counts' => DonationPledge::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'total' => DonationPledge::count(),
            'pledgedAmount' => (float) DonationPledge::where('status', '!=', PledgeStatus::Cancelled)->sum('amount'),
            'receivedAmount' => (float) DonationPledge::where('status', PledgeStatus::Received)->sum('amount'),
        ]);
    }

    public function show(DonationPledge $donation): View
    {
        $donation->markAsRead();

        return view('admin.donations.show', [
            'pledge' => $donation,
            'statuses' => PledgeStatus::cases(),
            'previous' => DonationPledge::where('id', '>', $donation->id)->orderBy('id')->value('id'),
            'next' => DonationPledge::where('id', '<', $donation->id)->orderByDesc('id')->value('id'),
        ]);
    }

    public function update(Request $request, DonationPledge $donation): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['sometimes', Rule::enum(PledgeStatus::class)],
            'notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ]);

        $donation->update($data);

        return back()->with('status', __('admin.flash.updated'));
    }

    public function destroy(DonationPledge $donation): RedirectResponse
    {
        $donation->delete();

        return to_route('admin.donations.index')->with('status', __('admin.flash.deleted'));
    }

    public function export(Request $request): StreamedResponse
    {
        $query = $this->filtered($request)->latest();

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }

            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID', 'Date', 'Name', 'Email', 'Amount', 'Currency', 'Status', 'Message', 'Notes']);

            $query->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $p) {
                    fputcsv($out, [
                        $p->id,
                        $p->created_at->format('Y-m-d H:i'),
                        $p->name,
                        $p->email,
                        $p->amount,
                        $p->currency,
                        $p->status->label(),
                        $p->message,
                        $p->notes,
                    ]);
                }
            });

            fclose($out);
        }, 'rawasi-donations-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @return Builder<DonationPledge> */
    private function filtered(Request $request): Builder
    {
        return DonationPledge::query()
            ->search($request->string('q')->trim()->toString())
            ->when(PledgeStatus::tryFrom((string) $request->query('status')), fn (Builder $q, PledgeStatus $s) => $q->where('status', $s))
            ->when($request->query('filter') === 'unread', fn (Builder $q) => $q->unread());
    }
}
