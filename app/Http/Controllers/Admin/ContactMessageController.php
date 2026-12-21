<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContactSubject;
use App\Enums\MessageStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.messages.index', [
            'messages' => $this->filtered($request)->latest()->paginate(20)->withQueryString(),
            'statuses' => MessageStatus::cases(),
            'subjects' => ContactSubject::cases(),
            'counts' => ContactMessage::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'total' => ContactMessage::count(),
        ]);
    }

    public function show(ContactMessage $message): View
    {
        $message->markAsRead();

        return view('admin.messages.show', [
            'message' => $message,
            'statuses' => MessageStatus::cases(),
            'previous' => ContactMessage::where('id', '>', $message->id)->orderBy('id')->value('id'),
            'next' => ContactMessage::where('id', '<', $message->id)->orderByDesc('id')->value('id'),
        ]);
    }

    public function update(Request $request, ContactMessage $message): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['sometimes', Rule::enum(MessageStatus::class)],
            'notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ]);

        $message->update($data);

        return back()->with('status', __('admin.flash.updated'));
    }

    public function markUnread(ContactMessage $message): RedirectResponse
    {
        $message->forceFill(['read_at' => null])->save();

        return to_route('admin.messages.index')->with('status', __('admin.flash.marked_unread'));
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return to_route('admin.messages.index')->with('status', __('admin.flash.deleted'));
    }

    public function export(Request $request): StreamedResponse
    {
        $query = $this->filtered($request)->latest();

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }

            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel renders Arabic correctly.
            fputcsv($out, ['ID', 'Date', 'Name', 'Phone', 'Email', 'Subject', 'Status', 'Message', 'Notes']);

            $query->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $m) {
                    fputcsv($out, [
                        $m->id,
                        $m->created_at->format('Y-m-d H:i'),
                        $m->name,
                        $m->phone,
                        $m->email,
                        $m->subject->label(),
                        $m->status->label(),
                        $m->message,
                        $m->notes,
                    ]);
                }
            });

            fclose($out);
        }, 'rawasi-messages-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @return Builder<ContactMessage> */
    private function filtered(Request $request): Builder
    {
        return ContactMessage::query()
            ->search($request->string('q')->trim()->toString())
            ->when(MessageStatus::tryFrom((string) $request->query('status')), fn (Builder $q, MessageStatus $s) => $q->where('status', $s))
            ->when(ContactSubject::tryFrom((string) $request->query('subject')), fn (Builder $q, ContactSubject $s) => $q->where('subject', $s))
            ->when($request->query('filter') === 'unread', fn (Builder $q) => $q->unread());
    }
}
