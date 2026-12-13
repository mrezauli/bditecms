<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Verify Certificate — {{ config('app.name', 'BD-ITEC') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet" />

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background: #f8fafc;
            color: #0f172a;
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        h1,
        h2,
        h3 {
            font-family: 'Sora', sans-serif;
        }

        .govbar {
            background: #1e1b4b;
            border-bottom: 2px solid #6366f1;
            padding: 8px 0;
        }

        .govbar-inner,
        .nav-inner,
        .footer-inner {
            max-width: 1060px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .govbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .govbar a,
        .govbar span {
            color: #a5b4fc;
            font-size: 11.5px;
            font-weight: 500;
            text-decoration: none;
            letter-spacing: .02em;
        }

        .govbar a:hover {
            color: #fff;
        }

        .navbar {
            background: rgba(255, 255, 255, .96);
            border-bottom: 1px solid #e2e8f0;
            padding: 13px 0;
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .navbar img {
            height: 42px;
            width: auto;
            display: block;
        }

        .nav-link {
            font-size: 13.5px;
            font-weight: 600;
            color: #334155;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 8px;
            transition: all .2s;
        }

        .nav-link:hover {
            color: #4f46e5;
            background: #eef2ff;
        }

        .page {
            max-width: 1060px;
            margin: 0 auto;
            padding: 64px 24px 88px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #eef2ff;
            color: #4338ca;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            padding: 7px 13px;
            border-radius: 999px;
            margin-bottom: 18px;
        }

        .page-title {
            font-size: clamp(30px, 5vw, 46px);
            line-height: 1.12;
            letter-spacing: -.035em;
            margin-bottom: 14px;
        }

        .page-title span {
            color: #4f46e5;
        }

        .page-desc {
            max-width: 620px;
            color: #475569;
            font-size: 15px;
            line-height: 1.75;
            margin-bottom: 36px;
        }

        .card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 18px 50px rgba(15, 23, 42, .06);
            padding: 32px;
        }

        .search-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 9px;
        }

        .search-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .search-input {
            flex: 1;
            min-width: 220px;
            height: 50px;
            border: 1.5px solid #cbd5e1;
            border-radius: 11px;
            padding: 0 16px;
            font-family: 'Sora', monospace;
            font-size: 17px;
            font-weight: 600;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #0f172a;
            background: #f8fafc;
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        .search-input::placeholder {
            color: #94a3b8;
            font-weight: 500;
            letter-spacing: .1em;
        }

        .search-input:focus {
            border-color: #6366f1;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, .13);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 50px;
            padding: 0 26px;
            border: none;
            border-radius: 11px;
            background: #4f46e5;
            color: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: all .2s;
        }

        .btn:hover {
            background: #4338ca;
            box-shadow: 0 9px 26px rgba(79, 70, 229, .3);
        }

        .hint {
            color: #64748b;
            font-size: 12.5px;
            margin-top: 12px;
        }

        .alert {
            margin-top: 22px;
            border-radius: 11px;
            padding: 13px 16px;
            font-size: 13.5px;
            font-weight: 600;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
        }

        .result {
            margin-top: 32px;
        }

        .result-card {
            border: 1px solid #d1fae5;
            border-radius: 18px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 18px 50px rgba(6, 95, 70, .08);
        }

        .result-head {
            display: flex;
            align-items: center;
            gap: 13px;
            background: linear-gradient(135deg, #065f46, #059669);
            color: #fff;
            padding: 20px 28px;
        }

        .result-head h2 {
            font-size: 18px;
            letter-spacing: -.01em;
        }

        .result-head p {
            font-size: 12.5px;
            color: #d1fae5;
            margin-top: 3px;
        }

        .check-badge {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .16);
            border: 1.5px solid rgba(255, 255, 255, .35);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .result-body {
            padding: 28px;
        }

        .details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .detail {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            padding: 15px 17px;
        }

        .detail dt {
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .detail dd {
            color: #0f172a;
            font-size: 15px;
            font-weight: 600;
            line-height: 1.45;
            word-break: break-word;
        }

        .detail-wide {
            grid-column: 1 / -1;
        }

        .result-foot {
            border-top: 1px solid #e2e8f0;
            margin-top: 24px;
            padding-top: 16px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.65;
        }

        .not-found {
            margin-top: 32px;
            background: #fff;
            border: 1px solid #fecaca;
            border-radius: 18px;
            padding: 28px;
            text-align: center;
            box-shadow: 0 18px 50px rgba(15, 23, 42, .05);
        }

        .not-found h2 {
            font-size: 19px;
            margin-bottom: 8px;
        }

        .not-found p {
            color: #64748b;
            font-size: 13.5px;
            line-height: 1.7;
            max-width: 460px;
            margin: 0 auto;
        }

        .info-note {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            border-radius: 13px;
            padding: 16px 18px;
            color: #3730a3;
            font-size: 12.5px;
            line-height: 1.7;
        }

        .info-note strong {
            display: block;
            margin-bottom: 2px;
        }

        footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 26px 0;
            font-size: 12px;
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }

        @media (max-width: 640px) {
            .page {
                padding: 44px 20px 64px;
            }

            .card,
            .result-body {
                padding: 22px;
            }

            .details {
                grid-template-columns: 1fr;
            }

            .search-row .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="govbar">
        <div class="govbar-inner">
            <div style="display:flex;align-items:center;gap:10px">
                <span>Government of the People's Republic of Bangladesh</span>
            </div>
            <div style="display:flex;align-items:center;gap:16px">
                <a href="#">ICT Division</a>
                <span>|</span>
                <a href="#">Bangladesh Computer Council</a>
            </div>
        </div>
    </div>

    <header class="navbar">
        <div class="nav-inner">
            <a href="{{ route('home') }}" aria-label="Back to home">
                <img src="{{ asset('assets/bditecLogo.png') }}" alt="ITEE Logo">
            </a>
            <a href="{{ route('home') }}" class="nav-link">← Back to Home</a>
        </div>
    </header>

    <main class="page">
        <div class="eyebrow">Certificate Authenticity</div>
        <h1 class="page-title">Verify an ITEE <span>Certificate</span></h1>
        <p class="page-desc">
            Enter the passer ID printed on the certificate to confirm that it was issued by BD-ITEC.
            The result shows the examination, intake, examinee name, and date of birth on record.
        </p>

        <section class="card">
            <form method="GET" action="{{ route('certificate.verify') }}">
                <label for="passer_id" class="search-label">Passer ID</label>
                <div class="search-row">
                    <input
                        id="passer_id"
                        name="passer_id"
                        type="text"
                        class="search-input"
                        value="{{ $passerId }}"
                        placeholder="XXXX-XXXX"
                        maxlength="9"
                        pattern="[A-Za-z0-9]{4}-[A-Za-z0-9]{4}"
                        autocomplete="off"
                        spellcheck="false"
                        required
                        autofocus>
                    <button type="submit" class="btn">Verify Certificate</button>
                </div>
                <p class="hint">The passer ID is a 4-character code, a hyphen, and 4 more characters (for example: A1B2-C3D4).</p>
            </form>

            @if ($error)
                <div class="alert alert-error">{{ $error }}</div>
            @endif
        </section>

        @if ($enrollment)
            <section class="result" aria-live="polite">
                <div class="result-card">
                    <div class="result-head">
                        <div class="check-badge">✓</div>
                        <div>
                            <h2>Certificate Verified</h2>
                            <p>This passer ID matches a record in the BD-ITEC examination database.</p>
                        </div>
                    </div>
                    <div class="result-body">
                        <dl class="details">
                            <div class="detail">
                                <dt>Passer ID</dt>
                                <dd>{{ $enrollment->passer_id }}</dd>
                            </div>
                            <div class="detail">
                                <dt>Examinee Name</dt>
                                <dd>{{ $enrollment->user?->name ?? '—' }}</dd>
                            </div>
                            <div class="detail">
                                <dt>Examination</dt>
                                <dd>
                                    {{ $enrollment->exam?->name ?? '—' }}
                                    @if ($enrollment->exam?->acronym)
                                        ({{ $enrollment->exam->acronym }})
                                    @endif
                                </dd>
                            </div>
                            <div class="detail">
                                <dt>Intake</dt>
                                <dd>{{ $enrollment->intake?->name ?? '—' }}</dd>
                            </div>
                            <div class="detail detail-wide">
                                <dt>Date of Birth</dt>
                                <dd>{{ $enrollment->user?->profile?->date_of_birth?->format('d F Y') ?? '—' }}</dd>
                            </div>
                        </dl>
                        <p class="result-foot">
                            Verification confirms the details above are recorded against this passer ID.
                            For corrections or further assistance, contact the BD-ITEC office at
                            <a href="mailto:info@bditec.gov.bd">info@bditec.gov.bd</a>.
                        </p>
                    </div>
                </div>
            </section>
        @elseif ($hasSearched)
            <section class="result" aria-live="polite">
                <div class="not-found">
                    <h2>No Certificate Found</h2>
                    <p>
                        No record matches the passer ID <strong>{{ $passerId }}</strong>. Please check the ID
                        printed on the certificate and try again, or contact the BD-ITEC office if the problem
                        continues.
                    </p>
                </div>
            </section>
        @endif

        <aside class="info-note">
            <div>
                <strong>Privacy notice</strong>
                For privacy, certificate details are only shown when the passer ID matches our records exactly.
            </div>
        </aside>
    </main>

    <footer>
        <div class="footer-inner">
            <span>© {{ date('Y') }} BD-ITEC — Bangladesh Computer Council. All rights reserved.</span>
            <span>Certificate verification service</span>
        </div>
    </footer>
</body>

</html>
