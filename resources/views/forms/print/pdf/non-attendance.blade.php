<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Justification for Non/Incomplete Attendance</title>
<style>
    @page { margin: 0; }

    body {
        margin: 0;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 11.5pt;
        color: #000;
    }

    .header-img { width: 100%; height: auto; display: block; }

    .footer {
        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;
    }
    .footer img { width: 100%; height: auto; display: block; }

    /* padding-bottom keeps the text clear of the fixed footer */
    .content { padding: 14px 60px 120px 60px; }

    p { margin: 0; }
    .mb { margin-bottom: 18px; }

    .fill { font-weight: bold; text-decoration: underline; }

    .body-text { text-align: justify; line-height: 2; }

    .sign-block { display: inline-block; text-align: center; }
    .sign-name { font-weight: bold; text-decoration: underline; }
</style>
</head>
<body>

    <img src="{{ public_path('assets/image/header.png') }}" alt="" class="header-img">

    <div class="content">

        {{-- Date of letter --}}
        <p class="mb" style="margin-top: 14px;">{{ now()->format('F d, Y') }}</p>

        {{-- Addressee --}}
        <p><b>{{ $administrator ?? 'EDGAR C. DE GUZMAN' }}</b></p>
        <p>City Administrator/ PDC Chairperson</p>
        <p class="mb">This City</p>

        <div class="mb" style="margin-left: 60px;">
            <p>Thru: <b>{{ 'JANYLENE A. PALERMO, MM' }}</b></p>
            <p style="margin-left: 28px;">City Human Resource Mgt. Officer</p>
        </div>

        <p class="mb">Dear Sir:</p>

        <p class="mb"><i>Greetings of Peace &amp; Safety!</i></p>

        {{-- Body --}}
        <p class="body-text mb">
            Please be informed that I, <span class="fill">{{ $participant }}</span>
            was unable to attend/complete
            the <span class="fill">{{ $event }}</span>
            last <span class="fill">[date conducted],</span>,
            conducted by the City Human Resource Management Office.
        </p>

        <p class="body-text mb">
            This is due to <span class="fill">[state the reason/s].</span>.
        </p>

        <p class="body-text mb">
            I sincerely appreciate your understanding and consideration regarding this matter.
            Rest assured that as an employee of the City Government of Tagum, I remain fully
            committed to supporting its objectives through continuous learning and professional
            development.
        </p>

        {{-- Signature --}}
        <p style="margin-top: 22px;">Sincerely yours,</p>

        <div class="sign-block" style="margin-top: 38px;">
            <div class="sign-name">{{ $participant }}</div>
            <div>{{ $position }}</div>
        </div>

        <p style="margin-top: 26px;">Noted by:</p>

        <div class="sign-block" style="margin-top: 38px;">
            <div class="sign-name">{{ $headOfOffice ?? 'Signature Over Printed Name' }}</div>
            <div>(Head of Office)</div>
        </div>

    </div>

    <div class="footer">
        <img src="{{ public_path('assets/image/footer.jpg') }}" alt="">
    </div>
</body>
</html>