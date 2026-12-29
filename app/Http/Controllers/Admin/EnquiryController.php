<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function index(Request $request)
    {
        $query = Enquiry::query();

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%")
                    ->orWhere('email_address', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%");
            });
        }

        if ($status = trim((string) $request->query('status', ''))) {
            $query->where('status', $status);
        }

        $enquiries = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        $counts = [
            'all' => Enquiry::count(),
            'new' => Enquiry::where('status', 'new')->count(),
            'read' => Enquiry::where('status', 'read')->count(),
            'replied' => Enquiry::where('status', 'replied')->count(),
            'closed' => Enquiry::where('status', 'closed')->count(),
        ];

        return view('admin.enquiries.index', compact('enquiries', 'counts'));
    }

    public function create()
    {
        return view('admin.enquiries.form', ['enquiry' => new Enquiry()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:150',
            'company_name' => 'required|string|max:150',
            'country' => 'nullable|string|max:100',
            'phone_number' => 'nullable|string|max:50',
            'email_address' => 'required|email|max:150',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string|max:5000',
            'referral_source' => 'nullable|string|max:100',
            'status' => 'required|in:new,read,replied,closed',
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        Enquiry::create($validated);

        return redirect()
            ->route('admin.enquiries.index')
            ->with('success', 'Enquiry added successfully.');
    }

    public function edit(Enquiry $enquiry)
    {
        if ($enquiry->status === 'new') {
            $enquiry->update(['status' => 'read']);
        }

        return view('admin.enquiries.form', compact('enquiry'));
    }

    public function update(Request $request, Enquiry $enquiry)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:150',
            'company_name' => 'required|string|max:150',
            'country' => 'nullable|string|max:100',
            'phone_number' => 'nullable|string|max:50',
            'email_address' => 'required|email|max:150',
            'subject' => 'nullable|string|max:200',
            'message' => 'required|string|max:5000',
            'referral_source' => 'nullable|string|max:100',
            'status' => 'required|in:new,read,replied,closed',
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        $enquiry->update($validated);

        return redirect()
            ->route('admin.enquiries.index')
            ->with('success', 'Enquiry updated successfully.');
    }

    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();

        return redirect()
            ->route('admin.enquiries.index')
            ->with('success', 'Enquiry deleted successfully.');
    }
}
