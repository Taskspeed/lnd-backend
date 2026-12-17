{{-- resources/views/forms/post-activity-report.blade.php --}}
@php
    $officeName        = $officeName        ?? '';
    $title_of_activity = $title_of_activity ?? '';
    $date_of_activity  = $date_of_activity  ?? '';
    $venue             = $venue             ?? '';

    $sections = [
        'I. Introduction'                   => $introduction    ?? '',
        'II. Objective/s'                   => $objectives      ?? '',
        'III. Activity Highlights'          => $highlights      ?? '',
        'IV. Accomplishments/ Outputs/ Outcomes' => $accomplishments ?? '',
        'V. Issues and Concerns Identified' => $issues          ?? '',
        'VI. Recommendations/ Agreements'   => $recommendations ?? '',
        'VII. Conclusion'                   => $conclusion      ?? '',
    ];

    $placeholder = 'XXXXXXXXXXXXXXXXXXXXX';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Post-Activity Report</title>
<style>
  @page { margin: 8mm 10mm 24mm 10mm; }
  body { margin: 0; font-family: 'DejaVu Sans', sans-serif; color: #111; font-size: 10px; }

  .content { padding: 6px 20px 0; }

  .title { text-align: center; font-weight: bold; font-size: 13px; margin-top: 6px; }
  .subtitle { text-align: center; font-size: 10px; margin-bottom: 12px; }

  table.report { width: 100%; border-collapse: collapse; }
  table.report td, table.report th { border: 1px solid #000; padding: 3px 5px; vertical-align: top; }
  table.report td.label { width: 22%; font-weight: bold; }
  table.report td.section-title { font-weight: bold; }
  table.report td.section-body { height: 28px; white-space: pre-line; }

  .attachments { font-style: italic; }
  .attachments ul { margin: 2px 0 0 0; padding-left: 28px; }

  table.sign { width: 100%; border-collapse: collapse; margin-top: 14px; page-break-inside: avoid; }
  table.sign td { width: 50%; vertical-align: top; padding-bottom: 8px; }
  .sign .name { font-weight: bold; text-transform: uppercase; margin-top: 10px; }

  .footer { position: fixed; bottom: -18mm; left: 0; right: 0; text-align: center; }
  .footer img { width: 70%; }
</style>
</head>
<body>

  @include('header', ['officeName' => $officeName])

  <div class="content">

    <div class="title">POST-ACTIVITY REPORT</div>
    <div class="subtitle">(Evaluation/ Planning/ Team Building/ Action Learning Activity Report)</div>

    <table class="report">
      <tr>
        <td class="label">Title of Activity:</td>
        <td>{{ $title_of_activity }}</td>
      </tr>
      <tr>
        <td class="label">Date of Activity:</td>
        <td>{{ $date_of_activity }}</td>
      </tr>
      <tr>
        <td class="label">Venue:</td>
        <td>{{ $venue }}</td>
      </tr>

      @foreach ($sections as $heading => $body)
        <tr><td colspan="2" class="section-title">{{ $heading }}</td></tr>
        <tr><td colspan="2" class="section-body">{{ $body }}</td></tr>
      @endforeach

      <tr><td colspan="2" class="section-title">VIII. Attachments</td></tr>
      <tr>
        <td colspan="2" class="attachments">
          Attached to this report are the following documents:
          <ul>
            <li>Accomplished Attendance Sheet</li>
            <li>Activity Program/ Agenda</li>
            <li>Photos Documentation (10 Action Pictures)</li>
            <li>Copies of Presentation Materials</li>
            <li>Action Plan/ Planning Matrix</li>
          </ul>
        </td>
      </tr>
    </table>

    <table class="sign">
      <tr>
        <td>
          Prepared by:
          <div class="name">{{ !empty($prepared_by) ? $prepared_by : $placeholder }}</div>
          <div>{{ !empty($prepared_position) ? $prepared_position : 'Position' }}</div>
        </td>
        <td>
          Reviewed by:
          <div class="name">{{ !empty($reviewed_by) ? $reviewed_by : $placeholder }}</div>
          <div>{{ !empty($reviewed_position) ? $reviewed_position : 'Position' }}</div>
        </td>
      </tr>
      <tr>
        <td colspan="2">
          Approved by:
          <div class="name">{{ !empty($approved_by) ? $approved_by : $placeholder }}</div>
          <div>Head of Office</div>
        </td>
      </tr>
    </table>

  </div>

  <div class="footer">
    <img src="{{ public_path('assets/image/footer.jpg') }}" alt="">
  </div>

</body>
</html>