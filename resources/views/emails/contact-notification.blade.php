<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>New Contact Message</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box
    }

    body {
        background: #f0f4f8;
        font-family: 'Segoe UI', Arial, sans-serif;
        color: #1a202c
    }

    .wrap {
        max-width: 580px;
        margin: 32px auto;
        padding: 0 16px
    }

    .card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.07)
    }

    .header {
        background: #04080f;
        padding: 32px 36px
    }

    .logo-row {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 28px
    }

    .logo-box {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #22d3ee, #2563eb);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: monospace;
        font-weight: 900;
        color: #000;
        font-size: 14px
    }

    .logo-name {
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase
    }

    .logo-sub {
        color: rgba(34, 211, 238, 0.5);
        font-size: 9px;
        letter-spacing: 4px;
        text-transform: uppercase;
        font-family: monospace;
        margin-top: 1px
    }

    .header-tag {
        color: rgba(34, 211, 238, 0.7);
        font-size: 10px;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 6px;
        font-family: monospace
    }

    .header-h {
        color: #fff;
        font-size: 26px;
        font-weight: 800;
        line-height: 1.2
    }

    .header-h span {
        color: #22d3ee
    }

    .body {
        padding: 32px 36px
    }

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #e0fdf9;
        border: 1px solid #99f6e4;
        color: #0f766e;
        font-size: 11px;
        font-weight: 700;
        padding: 5px 14px;
        border-radius: 999px;
        margin-bottom: 24px;
        text-transform: uppercase;
        letter-spacing: 1px
    }

    .badge-dot {
        width: 6px;
        height: 6px;
        background: #14b8a6;
        border-radius: 50%;
        animation: pulse 1.5s infinite
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1
        }

        50% {
            opacity: .4
        }
    }

    .grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 20px
    }

    .info-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 14px
    }

    .info-label {
        font-size: 9px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 4px;
        font-family: monospace
    }

    .info-val {
        font-size: 13px;
        color: #1e293b;
        font-weight: 600;
        word-break: break-all
    }

    .info-val a {
        color: #0284c7;
        text-decoration: none
    }

    .msg-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 3px solid #22d3ee;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 22px
    }

    .msg-label {
        font-size: 9px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 10px;
        font-family: monospace
    }

    .msg-text {
        font-size: 14px;
        color: #334155;
        line-height: 1.75;
        white-space: pre-wrap
    }

    .reply-btn {
        display: inline-block;
        background: #04080f;
        color: #22d3ee;
        font-size: 13px;
        font-weight: 700;
        padding: 12px 26px;
        border-radius: 999px;
        text-decoration: none;
        letter-spacing: 0.5px;
        border: 1px solid rgba(34, 211, 238, 0.3)
    }

    .divider {
        height: 1px;
        background: #f1f5f9;
        margin: 22px 0
    }

    .timestamp {
        font-size: 10px;
        color: #cbd5e1;
        text-align: right;
        font-family: monospace
    }

    .footer {
        background: #f8fafc;
        padding: 20px 36px;
        text-align: center;
        border-top: 1px solid #f1f5f9
    }

    .footer-text {
        font-size: 11px;
        color: #94a3b8;
        line-height: 1.6
    }

    @media(max-width:480px) {
        .grid {
            grid-template-columns: 1fr
        }

        .body,
        .header {
            padding: 22px 20px
        }
    }
    </style>
</head>

<body>
    <div class="wrap">
        <div class="card">

            <!-- Header -->
            <div class="header">
                <div class="logo-row">
                    <div class="logo-box">VK</div>
                    <div>
                        <div class="logo-name">Vivek Kumar</div>
                        <div class="logo-sub">Portfolio Notification</div>
                    </div>
                </div>
                <div class="header-tag">New Message Received</div>
                <div class="header-h">Someone reached<br>out on your <span>Portfolio</span></div>
            </div>

            <!-- Body -->
            <div class="body">
                <div class="badge">
                    <span class="badge-dot"></span>
                    New Contact Form Submission
                </div>

                <div class="grid">
                    <div class="info-box">
                        <div class="info-label">From</div>
                        <div class="info-val">{{ $contact->name }}</div>
                    </div>
                    <div class="info-box">
                        <div class="info-label">Email</div>
                        <div class="info-val"><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></div>
                    </div>
                    @if($contact->subject)
                    <div class="info-box">
                        <div class="info-label">Subject</div>
                        <div class="info-val">{{ $contact->subject }}</div>
                    </div>
                    @endif
                    @if($contact->budget)
                    <div class="info-box">
                        <div class="info-label">Project Type</div>
                        <div class="info-val">{{ ucfirst($contact->budget) }}</div>
                    </div>
                    @endif
                    <div class="info-box">
                        <div class="info-label">Received</div>
                        <div class="info-val">{{ $contact->created_at->format('d M Y, h:i A') }}</div>
                    </div>
                </div>

                <div class="msg-box">
                    <div class="msg-label">Message</div>
                    <div class="msg-text">{{ $contact->message }}</div>
                </div>

                <p style="font-size:13px;color:#64748b;margin-bottom:16px;">
                    Hit reply or click below to respond to <strong>{{ $contact->name }}</strong> directly.
                </p>
                <a href="mailto:{{ $contact->email }}?subject=Re: {{ rawurlencode($contact->subject ?: 'Your Portfolio Inquiry') }}"
                    class="reply-btn">
                    Reply to {{ $contact->name }} →
                </a>

                <div class="divider"></div>
                <div class="timestamp">{{ $contact->created_at->format('D, d M Y \a\t H:i \I\S\T') }}</div>
            </div>

            <!-- Footer -->
            <div class="footer">
                <div class="footer-text">
                    This email was sent from your portfolio contact form at vivek-kumar.dev<br>
                    <span style="color:#cbd5e1">You're receiving this because someone filled your contact form.</span>
                </div>
            </div>

        </div>
    </div>
</body>

</html>
