@extends('admin.layouts.app')

@section('title', $enquiry->exists ? 'Edit Enquiry' : 'Add Enquiry')
@section('page_title', $enquiry->exists ? 'View / Edit Enquiry' : 'Add New Enquiry')

@section('content')
  <div style="margin-bottom:16px;">
    <a href="{{ route('admin.enquiries.index') }}" class="btn btn-outline btn-sm">
      <i class="fa-solid fa-arrow-left"></i> Back to Enquiries
    </a>
  </div>

  <div class="panel">
    <div class="panel__head">
      <div class="panel__title">
        <i class="fa-solid fa-envelope-open-text" style="color:var(--orange);"></i>
        {{ $enquiry->exists ? 'Enquiry #' . $enquiry->id : 'New Enquiry Details' }}
      </div>
      @if($enquiry->exists && $enquiry->ip_address)
        <span class="badge badge-slate" style="font-family:monospace;">IP: {{ $enquiry->ip_address }}</span>
      @endif
    </div>
    <div class="panel__body">
      <form method="POST" action="{{ $enquiry->exists ? route('admin.enquiries.update', $enquiry) : route('admin.enquiries.store') }}">
        @csrf
        @if($enquiry->exists)
          @method('PUT')
        @endif

        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Full Name *</label>
            <input type="text" name="full_name" value="{{ old('full_name', $enquiry->full_name) }}" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Company Name *</label>
            <input type="text" name="company_name" value="{{ old('company_name', $enquiry->company_name) }}" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Email Address *</label>
            <input type="email" name="email_address" value="{{ old('email_address', $enquiry->email_address) }}" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Phone Number</label>
            <input type="text" name="phone_number" value="{{ old('phone_number', $enquiry->phone_number) }}" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Country</label>
            <input type="text" name="country" value="{{ old('country', $enquiry->country) }}" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Referral Source</label>
            <input type="text" name="referral_source" value="{{ old('referral_source', $enquiry->referral_source) }}" class="form-control" placeholder="Google Search, LinkedIn, Referral...">
          </div>
          <div class="form-group">
            <label class="form-label">Subject</label>
            <input type="text" name="subject" value="{{ old('subject', $enquiry->subject) }}" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Status *</label>
            <select name="status" class="form-control" required>
              @foreach(['new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'closed' => 'Closed'] as $val => $label)
                <option value="{{ $val }}" {{ old('status', $enquiry->status ?: 'new') === $val ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group full">
            <label class="form-label">Message / Details *</label>
            <textarea name="message" class="form-control" rows="5" required>{{ old('message', $enquiry->message) }}</textarea>
          </div>
          <div class="form-group full">
            <label class="form-label">Admin Notes (Internal Only)</label>
            <textarea name="admin_notes" class="form-control" rows="3" placeholder="Add follow-up notes or quotation status...">{{ old('admin_notes', $enquiry->admin_notes) }}</textarea>
          </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:8px;">
          <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk"></i> {{ $enquiry->exists ? 'Update Enquiry' : 'Save Enquiry' }}
          </button>
          <a href="{{ route('admin.enquiries.index') }}" class="btn btn-outline">Cancel</a>
        </div>
      </form>
    </div>
  </div>
@endsection
