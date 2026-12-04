{{-- resources/views/forms/attendance-sheet.blade.php --}}
@php
// ===== Galing sa PDFController::nominatedEmployee() =====
$officeName = $officeName ?? 'City Human Resource Management Office';
$title = $training_title ?? '';
$activity = $training_activity ?? '';
$date = $training_date ?? '';
$venue = $training_venue ?? '';

$time_in_from = $time_in_from ?? '';
$time_in_to = $time_in_to ?? '';
$time_out_from = $time_out_from ?? '';
$time_out_to = $time_out_to ?? '';

// Time: simula ng time-in hanggang dulo ng time-out (hal. 9:00 AM - 5:00 PM)
$timeStart = $time_in_from;
$timeEnd = $time_out_to ?: $time_out_from;
$timeText = trim($timeStart . ($timeStart && $timeEnd ? ' - ' : '') . $timeEnd);

$rows = collect($participants ?? [])->values();
$minRows = 30;
$totalRows = max($minRows, $rows->count());

// Logo as base64 (safe sa DomPDF)
$logoPath = public_path('assets/image/logo.png');
$logo = file_exists($logoPath)
? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
: null;
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Attendance Sheet</title>
  <style>
    @page {
      margin: 8mm;
    }

    body {
      margin: 0;
      padding: 0;
      font-family: 'Helvetica', 'Arial', sans-serif;
      color: #000;
    }

    /* ===== Letterhead (landscape: ~1060px usable width) ===== */
    .letterhead {
      position: relative;
      width: 100%;
      height: 125px;
    }

    .letterhead .bar-left {
      position: absolute;
      left: 0;
      top: 82px;
      width: 70px;
      height: 29px;
      background: #0e7a12;
    }

    .letterhead .seal {
      position: absolute;
      left: 76px;
      top: 8px;
      width: 116px;
      height: 104px;
    }

    .letterhead .seal img {
      width: 104px;
      height: 104px;
    }

    .letterhead .gov {
      position: absolute;
      left: 222px;
      top: 34px;
      line-height: 1.2;
      color: #0e7a12;
    }

    .letterhead .gov .small {
      font-size: 8px;
      text-transform: uppercase;
    }

    .letterhead .gov .city {
      font-size: 18px;
      font-weight: bold;
      text-transform: uppercase;
    }

/* ===== Letterhead (portrait: ~730px usable width) ===== */
.letterhead .office {
  position: absolute;
  left: 207px;
  top: 82px;
  width: 523px;          /* dating 850px (landscape) */
  height: 29px;
  padding-left: 13px;
  background: #0e7a12;
  color: #fff;
  font-size: 15px;       /* dating 16px, para kasya ang mahahabang pangalan ng office */
  font-weight: bold;
  line-height: 29px;
  text-transform: uppercase;
  white-space: nowrap;
  overflow: hidden;      /* para hindi tumagas kung mahaba ang office name */
  box-sizing: border-box;
}

    /* ===== Title ===== */
    .title {
      text-align: center;
      font-size: 20px;
      font-weight: bold;
      margin: 6px 0 12px;
    }

    /* ===== Meta (Activity / Date / Time / Venue) ===== */
    table.meta {
      border-collapse: collapse;
      margin: 0 0 10px 4px;
      font-size: 13px;
    }

    table.meta td {
      padding: 1px 0;
      vertical-align: top;
      line-height: 1.35;
    }

    table.meta td.label {
      width: 70px;
      font-weight: bold;
    }

    table.meta td.colon {
      width: 12px;
      font-weight: bold;
    }

    table.meta td.value {
      text-decoration: underline;
    }

    /* ===== Table ===== */
    table.attendance {
      width: 100%;
      border-collapse: collapse;
      font-size: 11px;
    }

    /* ulitin ang header sa bawat page */
    table.attendance thead {
      display: table-header-group;
    }

    table.attendance tr {
      page-break-inside: avoid;
    }

    table.attendance th,
    table.attendance td {
      border: 1px solid #000;
      padding: 4px 6px;
    }

    table.attendance thead th {
      text-align: center;
      vertical-align: middle;
      font-size: 11px;
      font-weight: bold;
      text-transform: uppercase;
      height: 28px;
    }

table.attendance tbody td {
  height: 26px;   /* dating 30px */
  vertical-align: middle;
}

    table.attendance td.center {
      text-align: center;
    }

    table.attendance td.designation {
      line-height: 1.25;
    }
  </style>
</head>

<body>

  {{-- ===== Letterhead ===== --}}
  <div class="letterhead">
    <div class="bar-left"></div>

    <div class="seal">
      @if($logo)
      <img src="{{ $logo }}" alt="City of Tagum Seal">
      @endif
    </div>

    <div class="gov">
      <div class="small">Republic of the Philippines</div>
      <div class="small">Province of Davao del Norte</div>
      <div class="city">City of Tagum</div>
    </div>

    <div class="office">{{ $officeName }}</div>
  </div>

  <div class="title">ATTENDANCE SHEET</div>

  <table class="meta">
    <tr>
      <td class="label">Activity</td>
      <td class="colon">:</td>
      <td class="value">{{ $activity }}{{ $activity && $title ? ' | ' : '' }}{{ $title }}</td>
    </tr>
    <tr>
      <td class="label">Date</td>
      <td class="colon">:</td>
      <td class="value">{{ $date }}</td>
    </tr>
    <tr>
      <td class="label">Time</td>
      <td class="colon">:</td>
      <td class="value">{{ $timeText }}</td>
    </tr>
    <tr>
      <td class="label">Venue</td>
      <td class="colon">:</td>
      <td class="value">{{ $venue }}</td>
    </tr>
  </table>

  <table class="attendance">
    <thead>
      <tr>
        <th style="width:4%">&nbsp;</th>
        <th style="width:30%">Name</th>
        <th style="width:36%">Position/Designation</th>
        <th style="width:30%">Signature</th>
      </tr>
    </thead>
    <tbody>
      @for ($i = 0; $i < $totalRows; $i++)
        @php $p = $rows->get($i); @endphp
        <tr>
          <td class="center">{{ $i + 1 }}</td>
          <td>{{ $p->full_name ?? '' }}</td>
          <td class="designation">{!! nl2br(e($p->designation ?? '')) !!}</td>
          <td></td>
        </tr>
      @endfor
    </tbody>
  </table>

</body>

</html>