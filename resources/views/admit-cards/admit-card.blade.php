<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admit Card - {{ $enrollment->roll_number }}</title>
    <style>
        @page { margin: 24px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; margin: 0; }
        .header { text-align: center; border-bottom: 2px solid #1d4ed8; padding-bottom: 10px; margin-bottom: 12px; }
        .header h1 { font-size: 20px; margin: 0 0 4px 0; color: #1d4ed8; letter-spacing: 1px; }
        .header p { margin: 2px 0; font-size: 10px; color: #444; }
        .title { text-align: center; font-size: 15px; font-weight: bold; margin: 12px 0; text-decoration: underline; }
        table.layout { width: 100%; border-collapse: collapse; }
        table.layout td { vertical-align: top; }
        table.details { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.details th, table.details td { border: 1px solid #999; padding: 5px 7px; text-align: left; }
        table.details th { background-color: #f1f5f9; width: 30%; font-weight: bold; }
        .section { font-size: 12px; font-weight: bold; margin: 12px 0 5px 0; color: #1d4ed8; }
        .roll-box { border: 2px solid #1d4ed8; padding: 10px; text-align: center; margin-bottom: 10px; }
        .roll-box .label { font-size: 10px; color: #555; text-transform: uppercase; letter-spacing: 1px; }
        .roll-box .value { font-size: 22px; font-weight: bold; color: #1d4ed8; letter-spacing: 2px; margin-top: 4px; }
        .qr { text-align: center; }
        .qr img { width: 140px; height: 140px; }
        .qr p { font-size: 9px; color: #555; margin: 2px 0 0 0; }
        .instructions { margin-top: 10px; }
        .instructions ol { margin: 4px 0 0 16px; padding: 0; }
        .instructions li { margin-bottom: 3px; }
        .footer { margin-top: 22px; border-top: 1px solid #999; padding-top: 6px; font-size: 9px; color: #555; text-align: center; }
        .sign { margin-top: 36px; width: 100%; }
        .sign td { width: 50%; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>BDITEC</h1>
        <p>Bangladesh Computer Council, ICT Tower, Agargaon, Dhaka</p>
        <p>Email: info@bditec.gov.bd</p>
    </div>

    <div class="title">Admit Card</div>

    <table class="layout">
        <tr>
            <td style="width: 70%; padding-right: 14px;">
                <div class="roll-box">
                    <div class="label">Roll Number</div>
                    <div class="value">{{ $enrollment->roll_number }}</div>
                </div>

                <table class="details">
                    <tr>
                        <th>Candidate Name</th>
                        <td>{{ $enrollment->user?->name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>Date of Birth</th>
                        <td>{{ $enrollment->user?->profile?->date_of_birth?->format('d M Y') ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>Mobile</th>
                        <td>
                            @if ($enrollment->user?->profile?->mobile_number)
                                +8801{{ $enrollment->user->profile->mobile_number }}
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $enrollment->user?->email ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th>Address</th>
                        <td>{{ $enrollment->user?->profile?->present_address ?? '—' }}</td>
                    </tr>
                </table>
            </td>
            <td style="width: 30%;">
                <div class="qr">
                    <img src="{{ $qrCode }}" alt="QR Code">
                    <p>Scan at the exam venue for attendance</p>
                </div>
            </td>
        </tr>
    </table>

    <div class="section">Examination Details</div>
    <table class="details">
        <tr>
            <th>Exam</th>
            <td>{{ $enrollment->exam?->name ?? '—' }}@if ($enrollment->exam?->acronym) ({{ $enrollment->exam->acronym }})@endif</td>
        </tr>
        <tr>
            <th>Type</th>
            <td>{{ $enrollment->type?->name ?? '—' }}</td>
        </tr>
        <tr>
            <th>Intake</th>
            <td>{{ $enrollment->intake?->name ?? '—' }}</td>
        </tr>
        <tr>
            <th>Exam Date</th>
            <td>{{ $enrollment->intake?->exam_date?->format('d M Y') ?? '—' }}</td>
        </tr>
        <tr>
            <th>Exam Venue</th>
            <td>
                {{ $enrollment->site?->name ?? '—' }}
                @if ($enrollment->site?->division?->name)
                    , {{ $enrollment->site->division->name }}
                @endif
            </td>
        </tr>
        <tr>
            <th>Enrollment ID</th>
            <td>#{{ $enrollment->id }}</td>
        </tr>
    </table>

    <div class="section instructions">Instructions for Candidates</div>
    <div class="instructions">
        <ol>
            <li>Bring this admit card and a valid photo ID to the examination hall.</li>
            <li>Report to the venue at least 30 minutes before the examination starts.</li>
            <li>Electronic devices, mobile phones, and study materials are not allowed.</li>
            <li>This admit card is not transferable and is valid only for the named candidate.</li>
            <li>Preserve this admit card for future reference and result verification.</li>
        </ol>
    </div>

    <table class="sign">
        <tr>
            <td>______________________<br>Candidate Signature</td>
            <td style="text-align: right;">______________________<br>Authorized Signature</td>
        </tr>
    </table>

    <div class="footer">
        This is a system-generated admit card. For queries, contact info@bditec.gov.bd quoting the roll number.
    </div>
</body>
</html>
