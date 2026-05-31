<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactSubmissionController extends Controller
{
    public function index()
    {
        $contacts = ContactSubmission::with('assignedUser')->latest()->paginate(20);
        return view('admin.contacts.index', compact('contacts'));
    }

    public function show(ContactSubmission $contact)
    {
        if ($contact->status === 'new') {
            $contact->update(['status' => 'in_progress']);
        }
        return view('admin.contacts.show', compact('contact'));
    }

    public function respond(Request $request, ContactSubmission $contact)
    {
        $validated = $request->validate([
            'response' => 'required|string|min:10',
        ]);

        $contact->update([
            'response' => $validated['response'],
            'status' => 'resolved',
            'assigned_to' => auth()->id(),
        ]);

        // Send email reply to the submitter
        try {
            Mail::send([], [], function ($message) use ($contact, $validated) {
                $message->to($contact->email, $contact->name)
                    ->from(config('mail.from.address'), config('mail.from.name'))
                    ->subject('Re: ' . $contact->subject . ' - UAF ORIC')
                    ->html(
                        '<div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;">'
                        . '<div style="background:#15803d;padding:20px;color:white;">'
                        . '<h2 style="margin:0;">UAF ORIC — Response to Your Inquiry</h2>'
                        . '</div>'
                        . '<div style="padding:24px;background:#f9fafb;">'
                        . '<p>Dear ' . htmlspecialchars($contact->name) . ',</p>'
                        . '<p>Thank you for contacting the Office of Research, Innovation &amp; Commercialization. '
                        . 'Below is our response to your inquiry regarding: <strong>' . htmlspecialchars($contact->subject) . '</strong></p>'
                        . '<div style="background:white;border-left:4px solid #15803d;padding:16px;margin:16px 0;">'
                        . nl2br(htmlspecialchars($validated['response']))
                        . '</div>'
                        . '<p style="color:#6b7280;font-size:13px;">If you have further questions, please reply to this email or contact us at oric@uaf.edu.pk</p>'
                        . '</div>'
                        . '<div style="background:#e5e7eb;padding:12px;text-align:center;font-size:12px;color:#6b7280;">'
                        . 'University of Agriculture, Faisalabad | ORIC | oric@uaf.edu.pk'
                        . '</div></div>'
                    );
            });
        } catch (\Exception $e) {
            \Log::error('Contact response email failed: ' . $e->getMessage());
        }

        return redirect()->route('admin.contacts.index')
            ->with('success', 'Response sent successfully.');
    }

    public function destroy(ContactSubmission $contact)
    {
        $contact->delete();
        return redirect()->route('admin.contacts.index')
            ->with('success', 'Contact submission deleted.');
    }
}
