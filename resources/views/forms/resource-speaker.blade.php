<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Resource Speaker's Profile Form</title>
<style>
    @page { margin: 0; }

    body {
        margin: 0;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 11px;
        color: #000;
    }

    .header-img { width: 100%; height: auto; display: block; }
    .content { padding: 8px 45px 30px 45px; }

    .form-title {
        text-align: center;
        font-weight: bold;
        font-size: 15px;
        margin: 18px 0 14px;
    }

    /* Activity / Date / Venue */
    table.top { width: 100%; border-collapse: collapse; }
    table.top td { padding: 3px 0; vertical-align: bottom; }
    table.top td.label { width: 22%; font-weight: bold; }
    table.top td.blank { border-bottom: 1px solid #000; height: 15px; }

    /* Picture box + personal details */
    table.personal { width: 100%; border-collapse: collapse; margin-top: 6px; }
    table.personal td { vertical-align: top; }
    .photo-box {
        border: 1px solid #000;
        height: 150px;
        text-align: center;
        line-height: 150px;
        font-size: 11px;
        overflow: hidden;
    }
    .photo-box img { width: 100%; height: 150px; }

    .section-title {
        font-weight: bold;
        font-style: italic;
        font-size: 12px;
        margin: 6px 0 6px;
    }

    /* Label : ______ rows */
    table.fields { width: 100%; border-collapse: collapse; }
    table.fields td { padding: 4px 0; vertical-align: bottom; }
    table.fields td.label { font-weight: bold; white-space: nowrap; }
    table.fields td.colon { width: 10px; font-weight: bold; text-align: center; }
    table.fields td.blank { border-bottom: 1px solid #000; height: 15px; padding-left: 4px; }

    .divider { border-top: 2px solid #000; margin: 16px 0 10px; }

    .sub-heading { font-weight: bold; margin: 18px 0 6px; }

    /* Bullet lines */
    table.bullets { width: 100%; border-collapse: collapse; }
    table.bullets td { padding: 5px 0; vertical-align: bottom; }
    table.bullets td.dot { width: 18px; font-size: 12px; }
    table.bullets td.blank { border-bottom: 1px solid #000; height: 15px; padding-left: 4px; }

    /* Declaration */
    .declaration { text-align: center; margin-top: 22px; }
    .declaration .d-title { font-weight: bold; margin-bottom: 4px; }
    .signature { width: 55%; margin: 55px auto 0; text-align: center; }
    .signature .sig-line { border-top: 2px solid #000; padding-top: 4px; }

    /* Page 2 */
    .page-break { page-break-before: always; }
    .ep-title { font-weight: bold; font-size: 11px; margin: 14px 0 14px; }
    table.pics { width: 100%; border-collapse: separate; border-spacing: 0; margin-bottom: 26px; }
    table.pics td { width: 48%; vertical-align: top; }
    table.pics td.gap { width: 4%; }
    .pic-box {
        border: 1px solid #000;
        height: 190px;
        text-align: center;
        line-height: 190px;
        font-size: 11px;
    }

    /* Page number: "1 of 2" */
    .pageno {
        position: fixed;
        left: 0; right: 0; bottom: 18px;
        text-align: center;
        font-size: 11px;
    }
    .pageno .pn:after { content: counter(page) " of " counter(pages); }
</style>
</head>
<body>

    <div class="pageno"><span class="pn"></span></div>

    {{-- ===================== PAGE 1 ===================== --}}
    <img src="{{ public_path('assets/image/header.png') }}" alt="" class="header-img">

    <div class="content">

        <div class="form-title">RESOURCE SPEAKER’S PROFILE FORM</div>

        {{-- Activity / Date / Venue (optional, blank when not passed) --}}
        <table class="top">
            <tr>
                <td class="label">Activity/Training Title:</td>
                <td class="blank">{{ $activity ?? '' }}</td>
            </tr>
            <tr>
                <td class="label">Date:</td>
                <td class="blank">{{ $date ?? '' }}</td>
            </tr>
            <tr>
                <td class="label">Venue:</td>
                <td class="blank">{{ $venue ?? '' }}</td>
            </tr>
        </table>

        {{-- Picture + Personal Details --}}
        <table class="personal">
            <tr>
                <td style="width: 36%; padding-right: 14px;">
                    <div class="photo-box">
                        @if (!empty($photo))
                            <img src="{{ $photo }}" alt="">
                        @else
                            PICTURE
                        @endif
                    </div>
                </td>
                <td style="width: 64%;">
                    <div class="section-title">Personal Details</div>
                    <table class="fields">
                        <tr><td class="label">Full Name</td><td class="colon">:</td><td class="blank">{{ $full_name }}</td></tr>
                        <tr><td class="label">Sex</td><td class="colon">:</td><td class="blank">{{ $sex }}</td></tr>
                        <tr><td class="label">Date of Birth</td><td class="colon">:</td><td class="blank">{{ $birth_date }}</td></tr>
                        <tr><td class="label">Civil Status</td><td class="colon">:</td><td class="blank">{{ $civil_status }}</td></tr>
                        <tr><td class="label">Religion</td><td class="colon">:</td><td class="blank">{{ $religion }}</td></tr>
                        <tr><td class="label">Residential Address</td><td class="colon">:</td><td class="blank">{{ $address }}</td></tr>
                        <tr><td class="label">Contact Number</td><td class="colon">:</td><td class="blank">{{ $contact_number }}</td></tr>
                        <tr><td class="label">Email Account</td><td class="colon">:</td><td class="blank">{{ $email }}</td></tr>
                        <tr><td class="label">TIN #</td><td class="colon">:</td><td class="blank">{{ $tin }}</td></tr>
                    </table>
                </td>
            </tr>
        </table>

        <div class="divider"></div>

        {{-- Educational Background --}}
        <div class="section-title">Educational Background</div>
        <table class="fields" style="margin-left: 14px; width: 96%;">
            <tr><td class="label" style="width: 30%;">Primary</td><td class="colon">:</td><td class="blank">{{ $education['primary'] }}</td></tr>
            <tr><td class="label">Secondary</td><td class="colon">:</td><td class="blank">{{ $education['secondary'] }}</td></tr>
            <tr><td class="label">Vocational/ Trade Course</td><td class="colon">:</td><td class="blank">{{ $education['trade_course'] }}</td></tr>
            <tr><td class="label">College</td><td class="colon">:</td><td class="blank">{{ $education['college'] }}</td></tr>
            <tr><td class="label">Graduate Studies</td><td class="colon">:</td><td class="blank">{{ $education['graduate_studies'] }}</td></tr>
        </table>

        <div class="divider"></div>

        {{-- Professional Background --}}
        <div class="section-title">Professional Background</div>
        <table class="fields" style="margin-left: 14px; width: 96%;">
            <tr><td class="label" style="width: 30%;">Current Occupation/Position</td><td class="colon">:</td><td class="blank">{{ $professional['current_occupation'] }}</td></tr>
            <tr><td class="label">Office/Organization/Company</td><td class="colon">:</td><td class="blank">{{ $professional['organization'] }}</td></tr>
            <tr><td class="label"></td><td class="colon"></td><td class="blank"></td></tr>
            <tr><td class="label"></td><td class="colon"></td><td class="blank"></td></tr>
            <tr><td class="label">Years of Experience</td><td class="colon">:</td><td class="blank">{{ $professional['year_of_experience'] }}</td></tr>
        </table>

        {{-- Trainings and Seminars (blank lines for now) --}}
        <div class="sub-heading">Trainings and Seminars Attended (topic-related):</div>
        <table class="bullets">
            @for ($i = 0; $i < 3; $i++)
                <tr><td class="dot">&#9679;</td><td class="blank"></td></tr>
            @endfor
        </table>

        {{-- Rendered as Resource Speaker (blank lines for now) --}}
        <div class="sub-heading">Rendered as Resource Speaker/ Lecturer:</div>
        <table class="bullets">
            @for ($i = 0; $i < 3; $i++)
                <tr><td class="dot">&#9679;</td><td class="blank"></td></tr>
            @endfor
        </table>

        {{-- Declaration --}}
        <div class="declaration">
            <div class="d-title">DECLARATION</div>
            <div>I hereby declare that all the abovementioned information is true to the best of my knowledge and belief.</div>
        </div>

        <div class="signature">
            <div class="sig-line">Signature over Printed Name</div>
        </div>

    </div>

    {{-- ===================== PAGE 2 ===================== --}}
    <div class="page-break"></div>

    <img src="{{ public_path('assets/image/header.png') }}" alt="" class="header-img">

    <div class="content">

        <div class="form-title">RESOURCE SPEAKER’S PROFILE FORM</div>

        <div class="ep-title">EVIDENCE OF PARTICIPATION</div>
        <table class="pics">
            <tr>
                <td><div class="pic-box">PICTURE</div></td>
                <td class="gap"></td>
                <td><div class="pic-box">PICTURE</div></td>
            </tr>
        </table>

        <div class="ep-title">VALID ID</div>
        <table class="pics">
            <tr>
                <td><div class="pic-box">PICTURE</div></td>
                <td class="gap"></td>
                <td><div class="pic-box">PICTURE</div></td>
            </tr>
        </table>

    </div>

</body>
</html>