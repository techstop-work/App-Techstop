<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Welcome to TechStop - {{ $contact->name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { margin: 0; padding: 0; background: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; line-height: 1.6; color: #334155; }
        .email-container { max-width: 600px; margin: 0 auto; background: #ffffff; }
        .header { background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%); padding: 40px 20px; text-align: center; }
        .logo { max-width: 140px; height: auto; margin-bottom: 24px; }
        .header-title { color: #ffffff; font-size: 32px; font-weight: 700; margin: 0 0 8px 0; }
        .header-subtitle { color: #cbd5e1; font-size: 18px; margin: 0; }
        .content { padding: 48px 32px; }
        .greeting { font-size: 24px; color: #0f172a; margin-bottom: 24px; font-weight: 600; }
        .intro-text { font-size: 16px; color: #475569; margin-bottom: 32px; line-height: 1.7; }
        .next-steps { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border: 1px solid #f59e0b; border-radius: 12px; padding: 24px; margin: 32px 0; }
        .next-steps-title { color: #92400e; font-size: 16px; font-weight: 700; margin: 0 0 12px 0; }
        .next-steps-text { color: #78350f; font-size: 14px; line-height: 1.6; margin: 0; }
        .timeline { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 24px; margin: 32px 0; }
        .timeline-title { color: #15803d; font-size: 18px; font-weight: 700; margin: 0 0 16px 0; }
        .timeline-list { list-style: none; padding: 0; margin: 0; counter-reset: timeline-counter; }
        .timeline-item { display: flex; align-items: flex-start; margin-bottom: 12px; padding: 12px; background: #ffffff; border-radius: 8px; border: 1px solid #dcfce7; }
        .timeline-item::before { content: counter(timeline-counter); counter-increment: timeline-counter; background: #16a34a; color: #ffffff; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; margin-right: 12px; flex-shrink: 0; }
        .timeline-text { color: #166534; font-size: 14px; font-weight: 500; }
        .cta-section { text-align: center; margin: 40px 0; }
        .cta-button { display: inline-block; background: #ffffff; color: #0f172a; border: 2px solid #0f172a; padding: 16px 32px; text-decoration: none; border-radius: 12px; font-weight: 600; font-size: 16px; transition: all 0.3s ease; }
        .cta-button:hover { background: #0f172a; color: #ffffff; }
        .footer { background: #0f172a; color: #cbd5e1; padding: 40px 32px; text-align: center; }
        .footer-logo { max-width: 100px; height: auto; margin-bottom: 16px; filter: brightness(0) invert(1); }
        .footer-title { color: #ffffff; font-size: 20px; font-weight: 700; margin: 0 0 8px 0; }
        .footer-text { font-size: 14px; margin: 4px 0; }
        @media only screen and (max-width: 600px) {
            .content { padding: 32px 20px !important; }
            .header { padding: 32px 20px !important; }
            .header-title { font-size: 28px !important; }
            .greeting { font-size: 20px !important; }
            .footer { padding: 32px 20px !important; }
            .cta-button { padding: 14px 24px !important; font-size: 15px !important; }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <img src="https://d3jlee53a2unt8.cloudfront.net/site-frotend/emaillogo.png" alt="TechStop" class="logo">
            <h1 class="header-title">Welcome, {{ explode(' ', $contact->name)[0] }}!</h1>
            <p class="header-subtitle">Your {{ $serviceDetails['title'] }} inquiry is confirmed</p>
        </div>
        
        <div class="content">
            <h2 class="greeting">Thank you for choosing TechStop</h2>
            <p class="intro-text">
                TechStop is excited to help bring your vision to life. Your inquiry has been received and assigned to a specialized {{ strtolower($serviceDetails['title']) }} person.
            </p>
            
            <div class="next-steps">
                <h4 class="next-steps-title">What Happens Next</h4>
                <p class="next-steps-text">{{ $serviceDetails['next_steps'] }}</p>
            </div>
            
            <div class="timeline">
                <h4 class="timeline-title">24-Hour Response Timeline</h4>
                <ul class="timeline-list">
                    <li class="timeline-item">
                        <span class="timeline-text">Detailed project proposal tailored to your needs</span>
                    </li>
                    <li class="timeline-item">
                        <span class="timeline-text">Comprehensive timeline with key milestones</span>
                    </li>
                    <li class="timeline-item">
                        <span class="timeline-text">Transparent pricing breakdown</span>
                    </li>
                    <li class="timeline-item">
                        <span class="timeline-text">Next steps to begin the project</span>
                    </li>
                </ul>
            </div>
            
            <div class="cta-section">
                <a href="mailto:business@techstop.pro?subject=Re: {{ $serviceDetails['title'] }} Inquiry" class="cta-button">
                    Need Help? Get in Touch
                </a>
            </div>
        </div>
        
        <div class="footer">
            <img src="https://d3jlee53a2unt8.cloudfront.net/site-frotend/emaillogo.png" alt="TechStop" class="logo">
            <p class="footer-text">Professional Technology Solutions</p>
            <p class="footer-text" style="margin-top: 16px; font-size: 12px; color: #64748b;">
                You received this email because you submitted a contact form on techstop.pro requesting {{ strtolower($serviceDetails['title']) }}. This is an automated confirmation of your inquiry.
            </p>
            <p class="footer-text" style="margin-top: 8px; font-size: 12px; color: #64748b;">
                © {{ date('Y') }} TechStop. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>