<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Cascading Learning Session Report</title>
<style>
    @page { margin: 0; }

    body {
        margin: 0;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10.5px;
        color: #000;
    }

    .header-img { width: 100%; height: auto; display: block; }
    .content { padding: 6px 40px 30px 40px; }

    .title {
        text-align: center;
        font-weight: bold;
        font-size: 14px;
        color: #1b4d1b;
        margin: 10px 0 14px;
    }

    .section-title {
        font-weight: bold;
        font-size: 12px;
        color: #1b4d1b;
        margin: 14px 0 3px;
    }

    .hint {
        font-style: italic;
        font-size: 10px;
        color: #1b4d1b;
        margin: 0 0 4px;
    }

    /* Info tables */
    table.info { width: 100%; border-collapse: collapse; border: 1px solid #000; }
    table.info td {
        border: 1px solid #000;
        padding: 3px 6px;
        font-size: 10.5px;
        vertical-align: middle;
        height: 15px;
    }
    table.info td.label {
        width: 32%;
        font-weight: bold;
        color: #1b4d1b;
    }

    /* Checkbox */
    .cb {
        display: inline-block;
        width: 9px;
        height: 9px;
        border: 1px solid #000;
        text-align: center;
        font-family: 'DejaVu Sans', sans-serif;
        font-size: 8px;
        line-height: 9px;
        vertical-align: middle;
        margin-right: 4px;
    }
    .opt { display: inline-block; margin-right: 40px; font-weight: bold; color: #1b4d1b; }

    /* Description box */
    .desc-box {
        border: 1px solid #000;
        height: 330px;
        padding: 6px 8px;
        white-space: pre-line;
        line-height: 1.5;
        overflow: hidden;
    }

    /* Photos */
    table.photos { width: 100%; border-collapse: collapse; margin-top: 6px; }
    table.photos td { width: 50%; padding: 3px; text-align: center; vertical-align: middle; }
    table.photos img { max-width: 100%; max-height: 150px; }

    /* Signatories */
    table.sign { width: 100%; border-collapse: collapse; margin-top: 26px; }
    table.sign td { width: 50%; vertical-align: top; padding: 0; }
    .sign .by { margin-bottom: 26px; }
    .sign .name { font-weight: bold; text-transform: uppercase; }
</style>
</head>
<body>

    <img src="{{ public_path('assets/image/cascading-header.jpg') }}" alt="" class="header-img">

    <div class="content">

        <!-- <div class="title">CASCADING LEARNING SESSION REPORT</div> -->

        {{-- I. GENERAL INFORMATION --}}
        <div class="section-title">I. General Information</div>
        <table class="info">
            <tr><td class="label">L&amp;D Program Participant (Cascader):</td><td>{{ $cascader ?? '' }}</td></tr>
            <tr><td class="label">Position/Designation:</td><td>{{ $position ?? '' }}</td></tr>
            <tr><td class="label">Office/Department/Unit:</td><td>{{ $office ?? '' }}</td></tr>
            <tr><td class="label">Name of Training/ Conference/ Convention Attended:</td><td>{{ $training ?? '' }}</td></tr>
            <tr><td class="label">Training Provider/Organizer:</td><td>{{ $provider ?? '' }}</td></tr>
            <tr><td class="label">Date Conducted:</td><td>{{ $dateConducted ?? '' }}</td></tr>
            <tr><td class="label">Training Venue:</td><td>{{ $venue ?? '' }}</td></tr>
        </table>

        {{-- II. CASCADING SESSION DETAILS --}}
        <div class="section-title">II. Cascading Session Details</div>
        <table class="info">
            <tr><td class="label">Date of Cascading Session:</td><td>{{ $sessionDate ?? '' }}</td></tr>
            <tr><td class="label">Session Venue:</td><td>{{ $sessionVenue ?? '' }}</td></tr>
            <tr><td class="label">Duration of Session:</td><td>{{ $duration ?? '' }}</td></tr>
            <tr>
                <td class="label">Mode of Delivery:</td>
                <td>
                    @foreach (['Face-to-Face', 'Online', 'Hybrid'] as $mode)
                        <span class="opt">
                            <span class="cb">{!! strcasecmp($modeOfDelivery ?? '', $mode) === 0 ? '&#10003;' : '' !!}</span>{{ $mode }}
                        </span>
                    @endforeach
                </td>
            </tr>
            <tr><td class="label">Target Competencies:</td><td>{{ $competencies ?? '' }}</td></tr>
        </table>

        {{-- III. DESCRIPTION --}}
        <div class="section-title">III. Brief Description of the Activity/Discussion:</div>
        <div class="hint">
            (Provide a brief narrative description of the topics discussed, methodologies used, and significant points shared during the cascading session.)
        </div>
        <div class="desc-box">{{ $description ?? '' }}</div>

        {{-- IV. DOCUMENTATION --}}
        <div class="section-title">IV. Documentation:</div>
        <div class="hint">(Attach at least four (4) action photos showing the actual conduct of the cascading session.)</div>

        @if (!empty($photos))
            <table class="photos">
                @foreach (array_chunk($photos, 2) as $pair)
                    <tr>
                        @foreach ($pair as $photo)
                            <td><img src="{{ $photo }}" alt=""></td>
                        @endforeach
                        @if (count($pair) === 1)<td></td>@endif
                    </tr>
                @endforeach
            </table>
        @endif

        {{-- V. PARTICIPANTS --}}
        <div class="section-title">V. Cascading Learning Participants:</div>
        <div class="hint">(Attach accomplished attendance sheet/s as part of this report -Target Participants/Office Beneficiaries)</div>

        {{-- SIGNATORIES --}}
        <table class="sign">
            <tr>
                <td>
                    <div class="by">Prepared by:</div>
                    <div class="name">{{ $cascader ?? '(Name of Cascader)' }}</div>
                    <div>{{ $position ?? 'Position/Designation' }}</div>
                </td>
                <td>
                    <div class="by">Noted by:</div>
                    <div class="name">{{ $notedBy ?? '(Name of Immediate Supervisor)' }}</div>
                    <div>{{ $notedByPosition ?? 'Position/Designation' }}</div>
                </td>
            </tr>
        </table>

    </div>
</body>
</html>