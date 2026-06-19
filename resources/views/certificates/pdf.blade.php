@php
    $sealBase64 = '';
    $sealPath = public_path('images/seal.jpg');
    if (file_exists($sealPath)) {
        $sealBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($sealPath));
    }

    $sigBase64 = '';
    $sigPath = public_path('images/signature.jpg');
    if (file_exists($sigPath)) {
        $sigBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($sigPath));
    }

    $bgBase64 = '';
    $bgPath = public_path('images/cert-bg.jpg');
    if (file_exists($bgPath)) {
        $bgBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($bgPath));
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate - {{ $certificate->title }}</title>
    <style>
        @page {
            margin: 0;
            size: A4 landscape;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: #ffffff;
        }
        .certificate-container {
            width: 29.7cm;
            height: 21cm;
            position: relative;
            border: 20px solid #166534;
            @if($bgBase64)
            background: url('{{ $bgBase64 }}') no-repeat center center;
            background-size: cover;
            @endif
        }
        /* Bubble Cluster styling */
        .bubble-cluster {
            position: absolute;
            width: 150px;
            height: 150px;
            pointer-events: none;
            z-index: 5;
        }
        .bubble-cluster.top-left {
            top: 10px;
            left: 10px;
        }
        .bubble-cluster.bottom-right {
            bottom: 10px;
            right: 10px;
        }
        .bubble {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(22, 101, 52, 0.4);
            background: rgba(255, 255, 255, 0.25);
            box-shadow: inset 0 6px 10px rgba(255, 255, 255, 0.8), inset -3px -3px 6px rgba(0, 0, 0, 0.05);
        }
        .bubble-lg {
            width: 80px;
            height: 80px;
            top: 10px;
            left: 10px;
        }
        .bubble-md {
            width: 45px;
            height: 45px;
            top: 55px;
            left: 65px;
        }
        .bubble-sm {
            width: 25px;
            height: 25px;
            top: 25px;
            left: 90px;
        }
        /* Mirror for bottom right cluster */
        .bubble-cluster.bottom-right .bubble-lg {
            bottom: 10px;
            right: 10px;
            top: auto;
            left: auto;
        }
        .bubble-cluster.bottom-right .bubble-md {
            bottom: 55px;
            right: 65px;
            top: auto;
            left: auto;
        }
        .bubble-cluster.bottom-right .bubble-sm {
            bottom: 25px;
            right: 90px;
            top: auto;
            left: auto;
        }
        .watermark {
            position: absolute;
            opacity: 0.1;
            font-size: 120px;
            color: #166534;
            transform: rotate(-45deg);
            top: 30%;
            left: 10%;
            z-index: 1;
        }
        .content {
            position: relative;
            z-index: 2;
            padding: 2cm;
        }
        .header {
            text-align: center;
            margin-bottom: 1.5cm;
        }
        .header h1 {
            color: #166534;
            font-size: 36px;
            margin: 0;
            font-weight: bold;
        }
        .header p {
            color: #065f46;
            font-size: 14px;
            margin: 5px 0 0 0;
        }
        .recipient {
            text-align: center;
            margin: 2cm 0;
        }
        .recipient h2 {
            font-size: 42px;
            color: #6b21a8;
            margin: 0 0 10px 0;
            font-weight: bold;
        }
        .recipient p {
            font-size: 18px;
            color: #4b5563;
            margin: 5px 0;
        }
        .details {
            margin: 2cm 0;
            padding: 1cm;
            background: #f9fafb;
            border-radius: 10px;
            border: 2px solid #e5e7eb;
        }
        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1cm;
        }
        .detail-section h4 {
            color: #374151;
            margin-bottom: 10px;
            font-size: 16px;
            border-bottom: 2px solid #10b981;
            padding-bottom: 5px;
        }
        .detail-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .detail-item .label {
            color: #6b7280;
        }
        .detail-item .value {
            color: #111827;
            font-weight: 500;
        }
        .signatures {
            display: flex;
            justify-content: center;
            margin-top: 2cm;
            padding-top: 1cm;
            border-top: 2px solid #d1d5db;
        }
        .signature-block {
            text-align: center;
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
        }
        .signature-line {
            width: 220px;
            height: 1px;
            background: #000;
            margin: 20px auto;
        }
        .signature-block p {
            margin: 5px 0;
        }
        .signature-name {
            font-weight: bold;
            font-size: 16px;
        }
        .signature-title {
            color: #6b7280;
            font-size: 14px;
        }
        .footer {
            position: absolute;
            bottom: 1cm;
            width: 100%;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            padding: 0 2cm;
        }
        .seal {
            text-align: center;
            margin: 1cm 0;
        }
        .seal-circle {
            width: 150px;
            height: 150px;
            border: 6px solid #7c3aed;
            border-radius: 50%;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: radial-gradient(circle at 50% 50%, rgba(16, 185, 129, 0.14), rgba(124, 58, 237, 0.08) 55%, #ffffff 60%);
            box-shadow: inset 0 0 0 2px rgba(124, 58, 237, 0.18);
        }
        .seal-circle span {
            display: block;
            font-weight: bold;
            letter-spacing: 0.08em;
            line-height: 1.2;
            font-size: 11px;
        }
        .seal-circle .seal-main {
            color: #065f46;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        <!-- Top-left bubble cluster -->
        <div class="bubble-cluster top-left">
            <div class="bubble bubble-lg"></div>
            <div class="bubble bubble-md"></div>
            <div class="bubble bubble-sm"></div>
        </div>
        <!-- Bottom-right bubble cluster -->
        <div class="bubble-cluster bottom-right">
            <div class="bubble bubble-lg"></div>
            <div class="bubble bubble-md"></div>
            <div class="bubble bubble-sm"></div>
        </div>
        <!-- Watermark -->
        <div class="watermark">SOFSREA</div>
        
        <div class="content">
            <!-- Header -->
            <div class="header">
                <h1>CERTIFICATE OF MEMBERSHIP</h1>
                <p>SOCIETY OF FORENSIC SCIENCE RESEARCHERS & EXPERTS ASSOCIATION</p>
                <p>Certificate ID: {{ $certificate->certificate_number }}</p>
            </div>
            
            <!-- Recipient -->
            <div class="recipient">
                <p>This certifies that</p>
                <h2>{{ $certificate->user->name }}</h2>
                <p>has been granted membership and recognized for</p>
                <h3 style="color: #166534; font-size: 24px;">{{ $certificate->title }}</h3>
            </div>
            
            <!-- Details -->
            <div class="details">
                <div class="details-grid">
                    <div class="detail-section">
                        <h4>CERTIFICATE DETAILS</h4>
                        <div class="detail-item">
                            <span class="label">Type:</span>
                            <span class="value">{{ strtoupper($certificate->type) }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Issued:</span>
                            <span class="value">{{ $certificate->issued_at->format('F d, Y') }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Expires:</span>
                            <span class="value">
                                {{ $certificate->expires_at ? $certificate->expires_at->format('F d, Y') : 'LIFETIME' }}
                            </span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Status:</span>
                            <span class="value" style="color: {{ $certificate->isActive() ? '#059669' : '#dc2626' }};">
                                {{ $certificate->isActive() ? 'ACTIVE' : 'INACTIVE' }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="detail-section">
                        <h4>MEMBER INFORMATION</h4>
                        <div class="detail-item">
                            <span class="label">Member ID:</span>
                            <span class="value">#{{ str_pad($certificate->user->id, 6, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Member Since:</span>
                            <span class="value">{{ $certificate->user->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Membership Type:</span>
                            <span class="value">{{ strtoupper($certificate->user->membership_type ?? 'STANDARD') }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="label">Approval Status:</span>
                            <span class="value">{{ $certificate->user->is_approved ? 'APPROVED' : 'PENDING' }}</span>
                        </div>
                    </div>
                </div>
                
                <div style="margin-top: 20px; padding: 15px; background: #f3f4f6; border-radius: 5px;">
                    <p style="text-align: center; font-style: italic; color: #4b5563; margin: 0;">
                        "{{ $certificate->description }}"
                    </p>
                </div>
            </div>
            
            <!-- Official Seal -->
            <div class="seal">
                @if($sealBase64)
                    <img src="{{ $sealBase64 }}" style="width: 130px; height: 130px; border-radius: 50%; margin: 0 auto; display: block;" alt="Official Seal">
                @else
                    <div class="seal-circle">
                        <span>Official</span>
                        <span class="seal-main">SOFSREA</span>
                        <span>Seal</span>
                    </div>
                @endif
            </div>
            
            <!-- Signature -->
            <div class="signatures">
                <div class="signature-block">
                    @if($sigBase64)
                        <div style="margin: 0 auto 10px auto; height: 70px; text-align: center;">
                            <img src="{{ $sigBase64 }}" style="height: 60px; width: 60px; display: block; margin: 0 auto;" alt="Signature">
                        </div>
                    @else
                        <div class="signature-line"></div>
                    @endif
                    <p class="signature-name">James Mwenda Ndiu</p>
                    <p class="signature-title">CEO, SOFSREA</p>
                    <p class="signature-title">Date: {{ date('F d, Y') }}</p>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p>This certificate is issued by the Society of Forensic Science Researchers & Experts Association</p>
            <p>Verification URL: https://sofsrea.org/verify | Email: certificates@sofsrea.org</p>
            <p>Certificate Generated: {{ now()->format('F d, Y h:i A') }}</p>
        </div>
    </div>
</body>
</html>