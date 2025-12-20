<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <p>Hello,</p>

    <p>
        The job seeker <strong>{{ $application->jobSeeker->user->name }}</strong>
        has requested a change for the interview scheduled for the position
        <strong>{{ $application->jobOffer->title }}</strong>.
    </p>

    <p>
        <strong>Proposed new date and time:</strong> {{ $changeRequest->requested_date->format('d/m/Y \a\t H:i') }}<br>
        <strong>Proposed new location:</strong> {{ $changeRequest->requested_location }}
    </p>

    <p>
        Please review the request in your dashboard.
    </p>

    <p>
        Best regards,<br>
        <strong>JobLens Team</strong>
    </p>
</body>
</html>