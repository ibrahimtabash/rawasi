<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\DonationPledge;
use App\Support\SubmissionNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Home');
    }

    public function about(): Response
    {
        return Inertia::render('About');
    }

    public function product(): Response
    {
        return Inertia::render('Products');
    }

    public function support(): Response
    {
        return Inertia::render('Support');
    }

    public function contact(Request $request): Response
    {
        return Inertia::render('Contact', [
            'subject' => $request->query('subject'),
        ]);
    }

    public function donate(): Response
    {
        return Inertia::render('Donate');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'in:product,partnership,support,general'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $message = ContactMessage::create([
            ...$data,
            ...$this->meta($request),
        ]);

        SubmissionNotifier::send($message);

        return back()->with('success', __('contact.form.success'));
    }

    public function submitDonate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'in:25,50,100,custom'],
            'custom_amount' => ['nullable', 'required_if:amount,custom', 'numeric', 'min:1', 'max:1000000'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $pledge = DonationPledge::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'amount' => $data['amount'] === 'custom' ? $data['custom_amount'] : $data['amount'],
            'message' => $data['message'] ?? null,
            ...$this->meta($request),
        ]);

        SubmissionNotifier::send($pledge);

        return back()->with('success', __('donate.success'));
    }

    /**
     * Request context stored alongside each submission.
     *
     * @return array<string, string|null>
     */
    private function meta(Request $request): array
    {
        return [
            'locale' => app()->getLocale(),
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ];
    }
}
