<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>New Lead Alert - TechStop</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { margin: 0; padding: 0; background: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; line-height: 1.6; color: #334155; }
        .email-container { max-width: 650px; margin: 0 auto; background: #ffffff; }
        .header { background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: white; padding: 30px; text-align: center; }
        .logo { max-width: 100px; height: auto; margin-bottom: 16px; filter: brightness(0) invert(1); }
        .header h2 { margin: 0; font-size: 24px; font-weight: 500; }
        .service-badge { background: rgba(255,255,255,0.2); padding: 8px 16px; border-radius: 20px; font-size: 14px; margin-top: 12px; display: inline-block; font-weight: 500; }
        .content { padding: 30px; }
        .alert { background: #fef3c7; border: 1px solid #f59e0b; border-left: 4px solid #f59e0b; color: #92400e; padding: 16px; border-radius: 8px; margin-bottom: 24px; }
        .alert strong { color: #dc2626; font-weight: 600; }
        .info-card { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 24px; margin: 20px 0; }
        .info-card h3 { color: #156373; margin: 0 0 16px 0; font-size: 18px; font-weight: 600; border-bottom: 2px solid #156373; padding-bottom: 8px; }
        .details-table { width: 100%; border-collapse: collapse; margin: 16px 0; }
        .details-table td { padding: 12px 8px; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
        .details-table td:first-child { font-weight: 600; color: #4b5563; width: 120px; }
        .details-table a { color: #156373; text-decoration: none; font-weight: 500; }
        .message-box { background: white; border: 1px solid #e5e7eb; border-left: 4px solid #156373; padding: 20px; border-radius: 8px; font-style: italic; line-height: 1.7; color: #4b5563; }
        .action-buttons { text-align: center; margin: 30px 0; }
        .btn { background: #ffffff; color: #0f172a; border: 2px solid #0f172a; padding: 14px 28px; text-decoration: none; border-radius: 8px; display: inline-block; margin: 0 8px; font-weight: 500; font-size: 14px; transition: all 0.3s ease; }
        .btn:hover { background: #0f172a; color: #ffffff; }
        .btn-secondary { background: #ffffff; color: #6b7280; border: 2px solid #6b7280; }
        .btn-secondary:hover { background: #6b7280; color: #ffffff; }
        .footer { background: #111827; color: #d1d5db; padding: 24px 30px; text-align: center; }
        .footer p { margin: 4px 0; font-size: 14px; }
        .footer .company-name { color: white; font-weight: 600; font-size: 16px; }
        .timestamp { color: #6b7280; font-size: 14px; }
        .service-tag { background: #eff6ff; color: #1e40af; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 500; }
        .summary-box { background: #eff6ff; border: 1px solid #dbeafe; padding: 20px; border-radius: 8px; margin-top: 24px; }
        .summary-box h4 { margin: 0 0 12px 0; color: #1e40af; font-size: 16px; font-weight: 600; }
        .summary-box ul { margin: 12px 0; padding-left: 20px; }
        .summary-box li { margin: 6px 0; color: #1e3a8a; }
        @media only screen and (max-width: 600px) {
            .content { padding: 20px !important; }
            .header { padding: 20px !important; }
            .info-card { padding: 16px !important; }
            .btn { padding: 12px 20px !important; font-size: 13px !important; }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <img src="https://d3jlee53a2unt8.cloudfront.net/site-frotend/emaillogo.png" alt="TechStop" class="logo">
            <h2>🚨 New Lead Alert</h2>
            <div class="service-badge">{{ ucwords(str_replace('-', ' ', $contact->service)) }}</div>
        </div>
        
        <div class="content">
            <div class="alert">
                <strong>⚡ Action Required:</strong> New inquiry received {{ $contact->created_at->diffForHumans() }} - Response expected within 24 hours
            </div>
            
            <div class="info-card">
                <h3>👤 Contact Information</h3>
                <table class="details-table">
                    <tr>
                        <td>Full Name:</td>
                        <td><strong>{{ $contact->name }}</strong></td>
                    </tr>
                    <tr>
                        <td>Email:</td>
                        <td><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></td>
                    </tr>
                    @if($contact->phone)
                    <tr>
                        <td>Phone:</td>
                        <td><a href="tel:{{ $contact->phone }}">{{ $contact->phone }}</a></td>
                    </tr>
                    @endif
                    @if($contact->company)
                    <tr>
                        <td>Company:</td>
                        <td><strong>{{ $contact->company }}</strong></td>
                    </tr>
                    @endif
                    <tr>
                        <td>Service:</td>
                        <td><span class="service-tag">{{ ucwords(str_replace('-', ' ', $contact->service)) }}</span></td>
                    </tr>
                    <tr>
                        <td>Submitted:</td>
                        <td class="timestamp">{{ $contact->created_at->format('l, M j, Y \a\t g:i A') }}</td>
                    </tr>
                </table>
            </div>
            
            <div class="info-card">
                <h3>📋 Project Requirements</h3>
                <div class="message-box">
                    "{{ $contact->message }}"
                </div>
            </div>
            
            <div class="action-buttons">
                <a href="mailto:{{ $contact->email }}?subject=Re: Your {{ ucwords(str_replace('-', ' ', $contact->service)) }} Inquiry&body=Hi {{ explode(' ', $contact->name)[0] }},%0D%0A%0D%0AThank you for your interest in TechStop {{ ucwords(str_replace('-', ' ', $contact->service)) }} services.%0D%0A%0D%0A" class="btn">
                    📧 Respond to {{ explode(' ', $contact->name)[0] }}
                </a>
                @if($contact->phone)
                <a href="tel:{{ $contact->phone }}" class="btn btn-secondary">
                    📞 Call Now
                </a>
                @endif
            </div>
            
            <div class="summary-box">
                <h4>📊 Lead Summary</h4>
                <ul>
                    <li><strong>Lead ID:</strong> #{{ $contact->id }}</li>
                    <li><strong>Service Category:</strong> {{ ucwords(str_replace('-', ' ', $contact->service)) }}</li>
                    <li><strong>Contact Method:</strong> {{ $contact->phone ? 'Email + Phone' : 'Email Only' }}</li>
                    <li><strong>Company Inquiry:</strong> {{ $contact->company ? 'Yes (' . $contact->company . ')' : 'Individual' }}</li>
                    <li><strong>Priority:</strong> <span style="color: #dc2626; font-weight: 600;">High - New Lead</span></li>
                </ul>
            </div>
        </div>
        
        <div class="footer">
            <p class="company-name">TechStop Admin Dashboard</p>
            <p>Lead ID: #{{ $contact->id }} | {{ $contact->created_at->format('M j, Y') }}</p>
            <p>Automated notification system</p>
        </div>
    </div>
</body>
</html>