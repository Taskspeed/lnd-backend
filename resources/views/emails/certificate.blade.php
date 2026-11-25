<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <p>Dear {{ $recipientName }},</p>

    <p>Congratulations on completing <strong>{{ $trainingTitle }}</strong>.</p>

    <p>Your certificate is attached to this email.</p>

    <p>
        Issued on {{ $dateIssued }}<br>
        {{ $signatoryName }}<br>
        {{ $signatoryTitle }}
    </p>
</body>
</html>
