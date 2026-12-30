<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>New Contact Enquiry</title>
</head>
<body style="margin:0;padding:0;background:#F1F5F9;font-family:Arial,Helvetica,sans-serif;color:#0F172A;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#F1F5F9;padding:28px 16px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;background:#FFFFFF;border-radius:12px;overflow:hidden;border:1px solid #E2E8F0;">
          <!-- Header -->
          <tr>
            <td style="background:#0D1F3C;padding:24px 28px;border-bottom:4px solid #E98423;">
              <h1 style="margin:0;color:#FFFFFF;font-size:20px;font-weight:700;">
                PEARLCON <span style="color:#E98423;">RAIL</span>
              </h1>
              <p style="margin:6px 0 0;color:#CBD5E1;font-size:13px;">
                New Website Enquiry Received
                @if($enquiryId) (#{{ $enquiryId }}) @endif
              </p>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:28px;">
              <p style="margin:0 0 18px;font-size:14px;line-height:1.6;color:#334155;">
                A new enquiry has been submitted through the <strong>pearlconrail.com</strong> contact form. Details are below:
              </p>

              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;font-size:13.5px;margin-bottom:20px;">
                <tr>
                  <td style="padding:10px 12px;background:#F8FAFC;border:1px solid #E2E8F0;width:36%;font-weight:700;color:#0D1F3C;">Full Name</td>
                  <td style="padding:10px 12px;border:1px solid #E2E8F0;color:#1E293B;">{{ $enquiryData['fullName'] ?? '-' }}</td>
                </tr>
                <tr>
                  <td style="padding:10px 12px;background:#F8FAFC;border:1px solid #E2E8F0;font-weight:700;color:#0D1F3C;">Company Name</td>
                  <td style="padding:10px 12px;border:1px solid #E2E8F0;color:#1E293B;">{{ $enquiryData['companyName'] ?? '-' }}</td>
                </tr>
                <tr>
                  <td style="padding:10px 12px;background:#F8FAFC;border:1px solid #E2E8F0;font-weight:700;color:#0D1F3C;">Email Address</td>
                  <td style="padding:10px 12px;border:1px solid #E2E8F0;">
                    <a href="mailto:{{ $enquiryData['emailAddress'] ?? '' }}" style="color:#E98423;text-decoration:none;font-weight:600;">
                      {{ $enquiryData['emailAddress'] ?? '-' }}
                    </a>
                  </td>
                </tr>
                <tr>
                  <td style="padding:10px 12px;background:#F8FAFC;border:1px solid #E2E8F0;font-weight:700;color:#0D1F3C;">Phone Number</td>
                  <td style="padding:10px 12px;border:1px solid #E2E8F0;color:#1E293B;">{{ !empty($enquiryData['phoneNumber']) ? $enquiryData['phoneNumber'] : '-' }}</td>
                </tr>
                <tr>
                  <td style="padding:10px 12px;background:#F8FAFC;border:1px solid #E2E8F0;font-weight:700;color:#0D1F3C;">Country</td>
                  <td style="padding:10px 12px;border:1px solid #E2E8F0;color:#1E293B;">{{ !empty($enquiryData['country']) ? $enquiryData['country'] : '-' }}</td>
                </tr>
                <tr>
                  <td style="padding:10px 12px;background:#F8FAFC;border:1px solid #E2E8F0;font-weight:700;color:#0D1F3C;">Subject</td>
                  <td style="padding:10px 12px;border:1px solid #E2E8F0;color:#1E293B;">{{ !empty($enquiryData['subject']) ? $enquiryData['subject'] : '-' }}</td>
                </tr>
                <tr>
                  <td style="padding:10px 12px;background:#F8FAFC;border:1px solid #E2E8F0;font-weight:700;color:#0D1F3C;">Referral Source</td>
                  <td style="padding:10px 12px;border:1px solid #E2E8F0;color:#1E293B;">{{ !empty($enquiryData['referralSource']) ? $enquiryData['referralSource'] : '-' }}</td>
                </tr>
                <tr>
                  <td style="padding:10px 12px;background:#F8FAFC;border:1px solid #E2E8F0;font-weight:700;color:#0D1F3C;">IP Address</td>
                  <td style="padding:10px 12px;border:1px solid #E2E8F0;color:#475569;font-family:monospace;">{{ $enquiryData['ipAddress'] ?? '-' }}</td>
                </tr>
                <tr>
                  <td style="padding:10px 12px;background:#F8FAFC;border:1px solid #E2E8F0;font-weight:700;color:#0D1F3C;">Submitted At</td>
                  <td style="padding:10px 12px;border:1px solid #E2E8F0;color:#475569;">{{ $enquiryData['submittedAt'] ?? now()->format('d M Y, h:i A') }}</td>
                </tr>
              </table>

              <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-left:4px solid #E98423;border-radius:6px;padding:14px 16px;margin-bottom:22px;">
                <div style="font-size:12px;font-weight:700;text-transform:uppercase;color:#0D1F3C;margin-bottom:6px;">Message / Details</div>
                <div style="font-size:14px;line-height:1.65;color:#1E293B;white-space:pre-line;">{{ $enquiryData['message'] ?? '' }}</div>
              </div>

              <a href="{{ url('/admin/enquiries') }}" style="display:inline-block;background:#E98423;color:#0D1F3C;text-decoration:none;font-weight:700;font-size:13.5px;padding:11px 20px;border-radius:7px;">
                Open Enquiries in Admin Dashboard
              </a>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background:#F8FAFC;padding:16px 28px;border-top:1px solid #E2E8F0;font-size:12px;color:#64748B;text-align:center;">
              You can reply directly to this email to respond to {{ $enquiryData['fullName'] ?? 'the sender' }}.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
