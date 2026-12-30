<?php

namespace App\Http\Controllers;

use App\Mail\ContactAdminNotification;
use App\Mail\ContactUserConfirmation;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class ContactController extends Controller
{
    /**
     * Handle incoming procurement & sourcing enquiries
     */
    public function submit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'fullName'       => 'required|string|max:150',
            'companyName'    => 'required|string|max:150',
            'country'        => 'nullable|string|max:100',
            'phoneNumber'    => 'nullable|string|max:50',
            'emailAddress'   => 'required|email|max:150',
            'subject'        => 'nullable|string|max:200',
            'message'        => 'required|string|max:5000',
            'referralSource' => 'nullable|string|max:100',
        ]);

        $enquiryId = null;

        // Save enquiry to database if table exists
        if (Schema::hasTable('enquiries')) {
            $enquiry = Enquiry::create([
                'full_name'       => $validated['fullName'],
                'company_name'    => $validated['companyName'],
                'country'         => $validated['country'] ?? null,
                'phone_number'    => $validated['phoneNumber'] ?? null,
                'email_address'   => $validated['emailAddress'],
                'subject'         => $validated['subject'] ?? null,
                'message'         => $validated['message'],
                'referral_source' => $validated['referralSource'] ?? null,
                'status'          => 'new',
                'ip_address'      => $request->ip(),
            ]);
            $enquiryId = $enquiry->id;
        }

        $emailData = array_merge($validated, [
            'ipAddress'   => $request->ip(),
            'submittedAt' => now()->format('d M Y, h:i A'),
        ]);

        $adminEmail = config('mail.admin_address', 'sales@pearlcon.com');

        // 1. Send notification email to Admin
        try {
            if (!empty($adminEmail)) {
                Mail::to($adminEmail)->send(new ContactAdminNotification($emailData, $enquiryId));
            }
        } catch (\Throwable $e) {
            Log::error('Contact admin email failed: ' . $e->getMessage(), [
                'admin_email' => $adminEmail,
                'enquiry_id'  => $enquiryId,
            ]);
        }

        // 2. Send confirmation email to the User who filled the form
        try {
            Mail::to($validated['emailAddress'])->send(new ContactUserConfirmation($emailData));
        } catch (\Throwable $e) {
            Log::error('Contact user confirmation email failed: ' . $e->getMessage(), [
                'user_email' => $validated['emailAddress'],
                'enquiry_id' => $enquiryId,
            ]);
        }

        return redirect()
            ->route('contact')
            ->with('success', 'Thank you for contacting Pearlcon Rail. Your enquiry has been received by our procurement desk. We aim to respond within 1 business day.');
    }
}
