<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <p>Hello,</p>

    <p>
        Your application for the position
        <strong>{{ $jobOffer->title }}</strong>
        has been <strong>{{ strtolower($status) }}</strong>.
    </p>

    @if ($status === 'Accepted')
        <p>
            🎉 Congratulations! You have been selected for the next step.
            Please check your dashboard for interview details.
        </p>
    @elseif ($status === 'Rejected')
        <p>
            Thank you for your interest. Unfortunately, the employer decided not to proceed.
            We encourage you to apply for other opportunities.
        </p>
    @endif

    <p>
        Best regards,<br>
        <strong>JobLens Team</strong>
    </p>
</body>
</html>
