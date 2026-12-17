<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>L&amp;D Competency Needs Screening Form</title>
<style>
    @page { margin: 0; }

    body {
        margin: 0;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10px;
        color: #000;
    }

    .header-img { width: 100%; height: auto; display: block; }
    .content { padding: 4px 36px 20px 36px; }

    .form-title {
        text-align: center;
        font-weight: bold;
        font-size: 13px;
        color: #0b6623;
        margin: 8px 0 8px;
    }

    /* Checkbox */
    .cb {
        display: inline-block;
        width: 9px;
        height: 9px;
        border: 1px solid #000;
        vertical-align: middle;
        margin-right: 3px;
    }

    table { width: 100%; border-collapse: collapse; }
    td, th { border: 1px solid #000; padding: 2px 5px; vertical-align: middle; }

    .gap { height: 10px; }

    /* Top info table */
    table.info td.label { width: 22%; font-weight: bold; }
    table.info td { height: 14px; }
    table.info .opt { display: inline-block; width: 32%; }

    /* L&D type */
    table.type td { width: 50%; height: 26px; }

    /* Position classification */
    table.position th { text-align: left; font-weight: normal; }
    table.position th.num { width: 22%; text-align: center; font-weight: bold; vertical-align: middle; }
    table.position td.count { width: 22%; text-align: center; }
    table.position td.total { text-align: right; font-weight: bold; border-bottom: 1px solid #000; }
    table.position small { display: block; font-size: 9px; }

    /* Competency tables */
    table.comp th.group {
        background: #0b6623;
        color: #fff;
        text-align: center;
        font-weight: bold;
        font-size: 10px;
        letter-spacing: 0.5px;
    }
    table.comp th.sub { text-align: center; font-weight: bold; font-size: 10.5px; }
    table.comp td.select { width: 8%; text-align: center; height: 28px; }
    table.comp td.name { width: 24%; text-align: center; }
    table.comp td.just { font-size: 9px; }

    /* Signatories */
    table.sign, table.sign td { border: none; }
    table.sign td { width: 33.33%; padding: 0 4px; vertical-align: top; }
    .sign .by { margin-bottom: 26px; }
    .sign .line { border-bottom: 1px solid #000; height: 14px; margin-right: 24px; }
    .sign .cap { font-size: 9px; margin-top: 2px; }
</style>
</head>
<body>

    <img src="{{ public_path('assets/image/header.png') }}" alt="" class="header-img">

    <div class="content">

        <div class="form-title">LEARNING AND DEVELOPMENT (L&amp;D) COMPETENCY NEEDS SCREENING FORM</div>

        {{-- Activity details --}}
        <table class="info">
            <tr><td class="label">Activity/Training Title:</td><td colspan="3"></td></tr>
            <tr><td class="label">Proposed Date/Time:</td><td colspan="3"></td></tr>
            <tr><td class="label">Proposed Venue:</td><td colspan="3"></td></tr>
            <tr>
                <td class="label">Mode of Delivery:</td>
                <td colspan="3" style="border-left: 1px solid #000;">
                    <span class="opt"><span class="cb"></span>Face-to-Face</span>
                    <span class="opt"><span class="cb"></span>Online</span>
                    <span class="opt"><span class="cb"></span>Hybrid</span>
                </td>
            </tr>
            <tr>
                <td class="label">Competency Category:</td>
                <td colspan="3">
                    <span class="opt"><span class="cb"></span>Core</span>
                    <span class="opt"><span class="cb"></span>Technical</span>
                    <span class="opt"><span class="cb"></span>Leadership</span>
                </td>
            </tr>
            <tr><td class="label">Training Hours:</td><td colspan="3"></td></tr>
        </table>

        <div class="gap"></div>

        {{-- Type of L&D activity --}}
        <table class="type">
            <tr>
                <td colspan="2">
                    <b>TYPE OF LEARNING AND DEVELOPMENT (L&amp;D) ACTIVITY.</b>
                    <i>Please identify the applicable type of L&amp;D activity:</i>
                </td>
            </tr>
            <tr>
                <td><span class="cb"></span>In-House L&amp;D activity conducted by CHRMO-HRDD</td>
                <td><span class="cb"></span>In-House L&amp;D activity conducted by Concerned Office: ______________________</td>
            </tr>
            <tr>
                <td><span class="cb"></span>External L&amp;D activity conducted by CHRMO-HRDD</td>
                <td><span class="cb"></span>External L&amp;D activity conducted by Concerned Office: ______________________</td>
            </tr>
        </table>

        <div class="gap"></div>

        {{-- Position classification --}}
        <table class="position">
            <tr>
                <th>
                    <b>POSITION CLASSIFICATION.</b>
                    <i>Indicate the estimated number of participants under each position classification.</i>
                </th>
                <th class="num">Number of Participants</th>
            </tr>
            <tr>
                <td>
                    <b>Top Management</b>
                    <small>Mayor/Vice Mayor/SP Members/Department Heads (Leads and makes policies)</small>
                </td>
                <td class="count"></td>
            </tr>
            <tr>
                <td>
                    <b>Middle Management (Supervisory)</b>
                    <small>Division Heads / Section Heads / Unit Heads (Implements and supervises)</small>
                </td>
                <td class="count"></td>
            </tr>
            <tr>
                <td>
                    <b>Rank-and-File (Salary Grade 17 and below)</b>
                    <small>Clerk / Technician / Utility Worker (Performs daily tasks and services)</small>
                </td>
                <td class="count"></td>
            </tr>
            <tr>
                <td class="total" style="border-right: none;">TOTAL:</td>
                <td class="count"></td>
            </tr>
        </table>

        <div class="gap"></div>

        {{-- Core competencies --}}
        <table class="comp">
            <tr><th class="group" colspan="3">CORE COMPETENCIES</th></tr>
            <tr>
                <th class="sub" style="width: 8%;">Select</th>
                <th class="sub" style="width: 24%;">Sub-competency</th>
                <th class="sub">Justification / Basis for Selection</th>
            </tr>
            @foreach (['Delivering Service Excellence', 'Exemplifying Integrity', 'Interpersonal Skills'] as $name)
                <tr>
                    <td class="select"><span class="cb" style="margin: 0;"></span></td>
                    <td class="name">{{ $name }}</td>
                    <td class="just"></td>
                </tr>
            @endforeach
        </table>

        <div class="gap"></div>

        {{-- Technical competencies --}}
        <table class="comp">
            <tr><th class="group" colspan="3">TECHNICAL COMPETENCIES</th></tr>
            <tr>
                <th class="sub" style="width: 8%;">Select</th>
                <th class="sub" style="width: 24%;">Sub-competency</th>
                <th class="sub">Justification / Basis for Selection</th>
            </tr>
            @foreach ([
                'Planning and Organizing',
                'Monitoring and Evaluation',
                'Records Management',
                'Partnering and Networking',
                'Process Management',
                'Attention to Detail',
            ] as $name)
                <tr>
                    <td class="select"><span class="cb" style="margin: 0;"></span></td>
                    <td class="name">{{ $name }}</td>
                    <td class="just"></td>
                </tr>
            @endforeach
        </table>

        <div class="gap"></div>

        {{-- Leadership competencies --}}
        <table class="comp">
            <tr><th class="group" colspan="3">LEADERSHIP COMPETENCIES</th></tr>
            <tr>
                <th class="sub" style="width: 8%;">Select</th>
                <th class="sub" style="width: 24%;">Sub-competency</th>
                <th class="sub">Justification / Basis for Selection</th>
            </tr>
            @foreach ([
                'Managing Performance and Coaching Results',
                'Building Collaborative and Inclusive Working Relationships',
                'Thinking Strategically and Creatively',
                'Problem Solving and Decision Making',
            ] as $name)
                <tr>
                    <td class="select"><span class="cb" style="margin: 0;"></span></td>
                    <td class="name">{{ $name }}</td>
                    <td class="just"></td>
                </tr>
            @endforeach
        </table>

        {{-- Signatories --}}
        <table class="sign" style="margin-top: 18px;">
            <tr>
                <td>
                    <div class="by">Prepared by:</div>
                    <div class="line"></div>
                    <div class="cap">Name / Position</div>
                </td>
                <td>
                    <div class="by">Reviewed by:</div>
                    <div class="line"></div>
                    <div class="cap">Name / Position</div>
                </td>
                <td>
                    <div class="by">Noted by:</div>
                    <div class="line"></div>
                    <div class="cap">Name / Position</div>
                </td>
            </tr>
        </table>

    </div>

</body>
</html>