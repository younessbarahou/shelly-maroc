<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

class ContactController extends Controller
{
    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
            'consent' => ['accepted'],
        ], $this->validationMessages(), $this->validationAttributes());

        $message = $this->storeMessage($request, $validated, 'contact');
        $this->notifyTeam($message, __('site.contact.form.type_contact'));

        return redirect()
            ->route(app()->getLocale().'.contact')
            ->with('status', __('site.contact.form.success'));
    }

    public function submitQuote(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['required', 'string', 'max:40'],
            'city' => ['required', 'string', 'max:120'],
            'project_type' => ['required', Rule::in(['home', 'apartment', 'business', 'hotel', 'industry', 'other'])],
            'products' => ['nullable', 'string', 'max:1000'],
            'message' => ['nullable', 'string', 'max:5000'],
            'consent' => ['accepted'],
        ], $this->validationMessages(), $this->validationAttributes());

        $message = $this->storeMessage($request, $validated, 'quote');
        $this->notifyTeam($message, __('site.quote.form.type_quote'));

        return redirect()
            ->route(app()->getLocale().'.quote')
            ->with('status', __('site.quote.form.success'));
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function storeMessage(Request $request, array $validated, string $type): ContactMessage
    {
        return ContactMessage::create([
            ...$validated,
            'type' => $type,
            'message' => $validated['message'] ?? __('site.quote.form.no_message'),
            'consent' => $request->boolean('consent'),
            'locale' => app()->getLocale(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }

    private function notifyTeam(ContactMessage $message, string $type): void
    {
        try {
            Mail::raw(
                $this->mailBody($message),
                function (Message $mail) use ($type): void {
                    $mail->to(config('company.email'))
                        ->subject(__('site.form.mail_subject', ['type' => $type]));
                },
            );
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    private function mailBody(ContactMessage $message): string
    {
        return collect([
            __('site.form.name').': '.$message->name,
            __('site.form.email').': '.$message->email,
            __('site.form.phone').': '.($message->phone ?: '—'),
            __('site.form.city').': '.($message->city ?: '—'),
            __('site.form.project_type').': '.($message->project_type ?: '—'),
            __('site.form.subject').': '.($message->subject ?: '—'),
            __('site.form.products').': '.($message->products ?: '—'),
            '',
            $message->message,
        ])->implode(PHP_EOL);
    }

    /**
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'required' => __('site.validation.required'),
            'email' => __('site.validation.email'),
            'max' => __('site.validation.max'),
            'accepted' => __('site.validation.accepted'),
        ];
    }

    /**
     * @return array<string, string>
     */
    private function validationAttributes(): array
    {
        return [
            'name' => __('site.form.name'),
            'email' => __('site.form.email'),
            'phone' => __('site.form.phone'),
            'city' => __('site.form.city'),
            'project_type' => __('site.form.project_type'),
            'subject' => __('site.form.subject'),
            'products' => __('site.form.products'),
            'message' => __('site.form.message'),
            'consent' => __('site.form.consent'),
        ];
    }
}
