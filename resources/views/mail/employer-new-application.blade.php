<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <p>Hello,</p>

    <p>
        You have received a new application for the position
        <strong>{{ $jobOffer->title }}</strong>.
    </p>

    <p>
        <strong>Candidate:</strong> {{ $jobSeeker->user->name }} <br>
        <strong>Email:</strong> {{ $jobSeeker->user->email }}
    </p>

    <p>
        Log in to your JobLens Applicants to review the application,
        view the CV, and take action.
    </p>

    <p>
        Best regards,<br>
        <strong>JobLens Team</strong>
    </p>
</body>
</html>