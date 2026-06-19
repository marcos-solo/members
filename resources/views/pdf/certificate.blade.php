@php
    $logoBase64 = '';
    $logoPath = public_path('images/sofsrea-logo.png');
    if (file_exists($logoPath)) {
        $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
    }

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
<html>
<head>
    <meta charset="utf-8">
    <title>Certificate - {{ $certificate->title }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: #f3f4f6;
        }
        .certificate {
            width: 100%;
            min-height: 100vh;
            padding: 2%;
            box-sizing: border-box;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .certificate-frame {
            width: 100%;
            max-width: 1200px;
            @if($bgBase64)
            background: url('{{ $bgBase64 }}') no-repeat center center;
            background-size: cover;
            @else
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            @endif
            border: 18px solid #6b21a8;
            box-shadow: 0 0 0 6px rgba(107, 33, 168, 0.15);
            padding: 40px;
            position: relative;
        }
        /* Bubble Cluster styling */
        .bubble-cluster {
            position: absolute;
            width: 150px;
            height: 150px;
            pointer-events: none;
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
            border: 1px solid rgba(107, 33, 168, 0.4);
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
        .header {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .organization {
            font-size: 2.8rem;
            font-weight: bold;
            color: #6b21a8;
            letter-spacing: 0.15em;
            margin-bottom: 0.25rem;
        }
        .org-subtitle {
            color: #334155;
            font-size: 1rem;
            margin-bottom: 1.25rem;
            letter-spacing: 0.05em;
        }
        .certificate-title {
            font-size: 2.4rem;
            margin: 0.5rem 0;
            color: #111827;
            text-transform: uppercase;
            letter-spacing: 0.2em;
        }
        .presented {
            font-size: 1.1rem;
            color: #475569;
            margin: 1rem 0 0.5rem;
            font-style: italic;
        }
        .recipient {
            font-size: 3rem;
            font-weight: bold;
            color: #0f172a;
            margin: 0.5rem 0;
            border-bottom: 3px solid #6b21a8;
            display: inline-block;
            padding-bottom: 0.35rem;
        }
        .subtitle {
            font-size: 1.1rem;
            color: #475569;
            margin: 0.75rem 0 1.75rem;
        }
        .description {
            max-width: 850px;
            margin: 0 auto;
            font-size: 1.05rem;
            color: #334155;
            line-height: 1.8;
            padding: 1rem 2rem;
            border: 1px solid #cbd5e1;
            border-radius: 1rem;
            background: rgba(226, 232, 240, 0.55);
        }
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(220px, 1fr));
            gap: 1rem;
            margin: 2rem auto 1.5rem;
            max-width: 980px;
        }
        .detail-item {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 0.85rem;
            padding: 1rem 1.25rem;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06);
        }
        .detail-item strong {
            display: block;
            margin-top: 0.5rem;
            color: #111827;
            font-size: 1rem;
        }
        .detail-item span {
            color: #475569;
            font-size: 0.95rem;
        }
        .status {
            color: #047857;
            font-weight: bold;
        }
        .seal-sign {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1.5rem;
            margin-top: 2rem;
        }
        .seal {
            width: 200px;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .signatures {
            flex: 1;
            display: grid;
            grid-template-columns: repeat(2, minmax(220px, 1fr));
            gap: 1.5rem;
        }
        .signature-block {
            text-align: center;
        }
        .signature-line {
            width: 160px;
            height: 1px;
            background: #111827;
            margin: 1.25rem auto 0.5rem;
        }
        .signature-name {
            font-weight: bold;
            color: #111827;
        }
        .signature-title {
            color: #475569;
            font-size: 0.95rem;
        }
        .footer {
            margin-top: 1.5rem;
            text-align: center;
            color: #64748b;
            font-size: 0.95rem;
            letter-spacing: 0.05em;
        }
        .subtle-watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-25deg);
            color: rgba(107, 33, 168, 0.08);
            font-size: 10rem;
            font-weight: bold;
            white-space: nowrap;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="certificate-frame">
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
            <div class="subtle-watermark">SOFSREA</div>
            <div class="header">
                @if($logoBase64)
                    <div style="text-align:center; margin-bottom:10px;">
                        <img src="{{ $logoBase64 }}" style="height:90px;" alt="SOFSREA Logo">
                    </div>
                @endif
                <div class="organization">SOFSREA</div>
                <div class="org-subtitle">Society of Forensic Science Researchers &amp; Experts Association</div>
                <div class="certificate-title">Certificate of Membership</div>
                <div class="presented">This is to certify that</div>
                <div class="recipient">{{ $certificate->user->name }}</div>
                <div class="subtitle">has been granted official membership and recognition in SOFSREA</div>
            </div>

            <div class="description">
                {{ $certificate->description ?: 'This certificate acknowledges the member’s commitment to professional excellence and ethical practice in forensic science research.' }}
            </div>

            <div class="detail-grid">
                <div class="detail-item">
                    <span>Certificate Number</span>
                    <strong>{{ $certificate->certificate_number }}</strong>
                </div>
                <div class="detail-item">
                    <span>Certificate Type</span>
                    <strong>{{ ucwords($certificate->type) }}</strong>
                </div>
                <div class="detail-item">
                    <span>Issued On</span>
                    <strong>{{ $certificate->issued_at->format('F d, Y') }}</strong>
                </div>
                <div class="detail-item">
                    <span>Expiration</span>
                    <strong>{{ $certificate->expires_at ? $certificate->expires_at->format('F d, Y') : 'Lifetime' }}</strong>
                </div>
                <div class="detail-item">
                    <span>Status</span>
                    <strong class="status">{{ $certificate->isActive() ? 'Active' : 'Inactive' }}</strong>
                </div>
                <div class="detail-item">
                    <span>Member Since</span>
                    <strong>{{ $certificate->user->created_at->format('F d, Y') }}</strong>
                </div>
            </div>

            <div class="seal-sign">
                <div class="seal">
                    @if($sealBase64)
                        <img src="{{ $sealBase64 }}" style="width: 160px; height: 160px;" alt="Official Seal">
                    @else
                        <!-- education-style inline seal -->
                        <svg width="200" height="200" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <defs>
                                <radialGradient id="sg" cx="50%" cy="40%" r="60%">
                                    <stop offset="0%" stop-color="#ffffff" stop-opacity="1"/>
                                    <stop offset="80%" stop-color="#f3faf7" stop-opacity="1"/>
                                </radialGradient>
                            </defs>
                            <circle cx="100" cy="100" r="92" fill="url(#sg)" stroke="#047857" stroke-width="6" />
                            <g transform="translate(0,8)">
                                <text x="100" y="70" text-anchor="middle" font-size="12" fill="#065f46" font-weight="700">Official</text>
                                <text x="100" y="95" text-anchor="middle" font-size="18" fill="#065f46" font-weight="900">SOFSREA</text>
                                <text x="100" y="120" text-anchor="middle" font-size="12" fill="#065f46" font-weight="700">Seal of Education</text>
                            </g>
                        </svg>
                    @endif
                </div>
                <div class="signatures">
                    <div class="signature-block">
                        <div style="margin:6px auto; height: 90px; text-align: center;">
                            @if($sigBase64)
                                <img src="{{ $sigBase64 }}" style="height: 80px; width: 80px; display: block; margin: 0 auto;" alt="Signature">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" width="300" height="90" viewBox="0 0 300 90" aria-hidden="true">
                                    <text x="10" y="55" font-family="'Segoe Script', 'Brush Script MT', cursive" font-size="36" fill="#111827">James Mwenda Ndiu</text>
                                </svg>
                            @endif
                        </div>
                        <div class="signature-name">James Mwenda Ndiu</div>
                        <div class="signature-title">CEO, SOFSREA</div>
                        <div class="signature-title">Date: {{ date('F d, Y') }}</div>
                    </div>
                </div>
            </div>

            <div class="footer">Issued by the Society of Forensic Science Researchers &amp; Experts Association</div>
        </div>
    </div>
</body>
</html>
