<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <p>Hello {{ $jobSeeker->user->name }},</p>

    <p>
        We found a new job opportunity that matches your profile on JobLens!
    </p>

    <p>
        <strong>Position:</strong> {{ $jobOffer->title }} <br>
        <strong>Company:</strong> {{ $jobOffer->employer->user->name }} <br>
        @if($jobOffer->location)
            <strong>Location:</strong> {{ $jobOffer->location }} <br>
        @endif
    </p>

    <p>
        This role aligns with your skills and experience.
        Don't miss the chance to apply!
    </p>

    <p>
        Best of luck,<br>
        <strong>JobLens Team</strong>
    </p>
</body>
</html>
