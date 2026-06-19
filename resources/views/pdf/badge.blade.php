<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Badge - {{ $badge->name }}</title>
    <style>
        @page {
            margin: 0;
            padding: 0;
            size: A4 portrait;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 40px;
            width: 100%;
            min-height: 100vh;
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .badge-wrapper {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .badge-container {
            background: white;
            border: 20px solid #f8f9fa;
            border-radius: 25px;
            padding: 80px 60px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            text-align: center;
            width: 100%;
            max-width: 800px;
            position: relative;
        }
        .badge-icon {
            font-size: 100px;
            color: {{ $badge->color == 'blue' ? '#3b82f6' : ($badge->color == 'green' ? '#10b981' : ($badge->color == 'purple' ? '#8b5cf6' : '#f59e0b')) }};
            margin-bottom: 30px;
        }
        .badge-name {
            font-size: 42px;
            color: #1f2937;
            margin: 30px 0;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .badge-description {
            font-size: 20px;
            color: #6b7280;
            line-height: 1.6;
            margin: 30px 0;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        .awarded-to {
            font-size: 22px;
            color: #374151;
            margin: 40px 0 15px;
            font-style: italic;
        }
        .recipient-name {
            font-size: 36px;
            color: #111827;
            font-weight: bold;
            margin-bottom: 40px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .badge-details {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 40px 30px;
            margin: 40px 0;
            border: 2px solid #e5e7eb;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding: 12px 0;
            border-bottom: 2px solid #e5e7eb;
            font-size: 18px;
        }
        .detail-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        .detail-label {
            color: #6b7280;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .detail-value {
            color: #374151;
            font-weight: bold;
        }
        .organization {
            margin-top: 40px;
            color: #9ca3af;
            font-size: 18px;
            font-style: italic;
        }
        .badge-number {
            margin-top: 30px;
            color: #d1d5db;
            font-size: 16px;
            font-family: 'Courier New', monospace;
        }
        .validity {
            margin-top: 30px;
            padding: 20px;
            border-radius: 12px;
            background: {{ $badge->isActive() ? '#d1fae5' : '#fee2e2' }};
            color: {{ $badge->isActive() ? '#065f46' : '#991b1b' }};
            font-weight: bold;
            font-size: 18px;
            border: 2px solid {{ $badge->isActive() ? '#10b981' : '#ef4444' }};
        }

        @media print {
            body {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .badge-container {
                box-shadow: none;
                border: 20px solid #f8f9fa !important;
            }
        }
    </style>
</head>
<body>
    <div class="badge-wrapper">
        <div class="badge-container">
            <div class="badge-icon">
                <i class="fas fa-{{ $badge->icon }}"></i>
            </div>
            
            <div class="badge-name">
                {{ $badge->name }}
            </div>

            <div class="badge-description">
                {{ $badge->description }}
            </div>

            <div class="awarded-to">Awarded To</div>
            <div class="recipient-name">{{ $badge->user->name }}</div>

            <div class="badge-details">
                <div class="detail-row">
                    <span class="detail-label">Badge Type:</span>
                    <span class="detail-value">{{ ucfirst($badge->type) }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date Awarded:</span>
                    <span class="detail-value">{{ $badge->awarded_at->format('F d, Y') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Expiration Date:</span>
                    <span class="detail-value">
                        {{ $badge->expires_at ? $badge->expires_at->format('F d, Y') : 'Never Expires' }}
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Status:</span>
                    <span class="detail-value">{{ $badge->isActive() ? 'Active' : 'Inactive' }}</span>
                </div>
            </div>

            <div class="validity">
                {{ $badge->isActive() ? '✓ This badge is currently active and valid' : '✗ This badge is no longer active' }}
            </div>

            <div class="organization">
                <i class="fas fa-microscope"></i> Society of Forensic Science and Researchers Association
            </div>

            <div class="badge-number">
                Badge ID: BADGE-{{ str_pad($badge->id, 6, '0', STR_PAD_LEFT) }}
            </div>
        </div>
    </div>
</body>
</html>