<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Thank You — Pearlcon Rail Services</title>
</head>
<body style="margin:0;padding:0;background:#F1F5F9;font-family:Arial,Helvetica,sans-serif;color:#0F172A;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#F1F5F9;padding:28px 16px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;background:#FFFFFF;border-radius:12px;overflow:hidden;border:1px solid #E2E8F0;">
          <!-- Header -->
          <tr>
            <td style="background:#0D1F3C;padding:26px 28px;border-bottom:4px solid #E98423;">
              <h1 style="margin:0;color:#FFFFFF;font-size:21px;font-weight:700;">
                PEARLCON <span style="color:#E98423;">RAIL</span>
              </h1>
              <p style="margin:6px 0 0;color:#CBD5E1;font-size:13px;">Global Railway Procurement &amp; Supply Chain Solutions</p>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:28px;">
              <h2 style="margin:0 0 12px;color:#0D1F3C;font-size:18px;">
                Dear {{ $enquiryData['fullName'] ?? 'Valued Customer' }},
              </h2>
              <p style="margin:0 0 16px;font-size:14.5px;line-height:1.7;color:#334155;">
                Thank you for contacting <strong>Pearlcon Rail Services Ltd</strong>. Your enquiry has been received by our procurement desk. We aim to respond within <strong>1 business day</strong>.
              </p>

              <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-left:4px solid #E98423;border-radius:6px;padding:16px 18px;margin:20px 0;">
                <div style="font-size:12px;font-weight:700;text-transform:uppercase;color:#0D1F3C;margin-bottom:10px;">Summary of Your Enquiry</div>
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="font-size:13.5px;color:#334155;">
                  <tr>
                    <td style="padding:4px 0;width:34%;font-weight:700;color:#0D1F3C;">Company:</td>
                    <td style="padding:4px 0;">{{ $enquiryData['companyName'] ?? '-' }}</td>
                  </tr>
                  @if(!empty($enquiryData['subject']))
                    <tr>
                      <td style="padding:4px 0;font-weight:700;color:#0D1F3C;">Subject:</td>
                      <td style="padding:4px 0;">{{ $enquiryData['subject'] }}</td>
                    </tr>
                  @endif
                  @if(!empty($enquiryData['phoneNumber']))
                    <tr>
                      <td style="padding:4px 0;font-weight:700;color:#0D1F3C;">Phone:</td>
                      <td style="padding:4px 0;">{{ $enquiryData['phoneNumber'] }}</td>
                    </tr>
                  @endif
                  <tr>
                    <td style="padding:4px 0;vertical-align:top;font-weight:700;color:#0D1F3C;">Message:</td>
                    <td style="padding:4px 0;white-space:pre-line;">{{ $enquiryData['message'] ?? '' }}</td>
                  </tr>
                </table>
              </div>

              <p style="margin:0 0 10px;font-size:14px;line-height:1.65;color:#334155;">
                If your requirement is urgent, please reach us directly:
              </p>
              <p style="margin:0 0 18px;font-size:13.5px;line-height:1.7;color:#1E293B;">
                <strong>Tel:</strong> +44 (0) 1234 440 530<br>
                <strong>Email:</strong> <a href="mailto:sales@pearlcon.com" style="color:#E98423;text-decoration:none;">sales@pearlcon.com</a><br>
                <strong>Website:</strong> <a href="https://pearlconrail.com" style="color:#E98423;text-decoration:none;">pearlconrail.com</a>
              </p>

              <p style="margin:0;font-size:14px;color:#0D1F3C;">
                Kind regards,<br>
                <strong>Pearlcon Rail Services Ltd</strong>
              </p>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background:#F8FAFC;padding:16px 28px;border-top:1px solid #E2E8F0;font-size:11.5px;color:#64748B;text-align:center;line-height:1.6;">
              UK Office: 38F Chigwell Lane, Oakhill Industrial Estate, Loughton IG10 3NY, UK<br>
              Saudi Arabia: Pearlcon LLC, 2996 Najd Street, Al Tubayshi, Dammam 32233, Saudi Arabia
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
