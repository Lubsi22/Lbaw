@once
@push('styles')
<link rel="stylesheet" href="{{ asset('css/Card.css') }}">
@endpush
@endonce


<article class="job-card">
    @php
        $jobId = $job->idoffer ?? $job->idOffer ?? $job->id ?? null;
        $employerUser = optional(optional($job->employer)->user);
        $user = Auth::user();
        $isJobSeeker = $user && $user->jobSeeker; 
        $isFav = $isJobSeeker && $user->favorites->contains($jobId);
    @endphp
    <div class="container">
        <header class="card-header">
            <div class="fav-link">
                <a href=" {{ route('job-offers.show', ['id' => $jobId]) }} " class="card-link">
                    <div class="job-title">
                        {{ $job->title }}
                    </div>
                </a>
                @if($isJobSeeker)
                    <button class="heart-btn {{ $isFav ? 'fav' : '' }}" data-id="{{ $jobId }}" onclick="toggleFavorite(this)" aria-label="Add to favorites"></button>
                @endif
            </div>
            <div class="card">
                <div class="company-logo-info">
                    <div class="company-logo">
                        @php $profilePath = $employerUser->profilepicturepath ?? $employerUser->profilePicturePath ?? null; @endphp
                        @if($profilePath)
                        <img class="logo" src="{{ Storage::url($profilePath) }}" alt="Company Logo">
                        @else
                        <img class="logo" src="{{ asset('images/defaultCompany.png') }}" alt="Default Company Logo">
                        @endif
                    </div>

                    <div class="company-info">
                        <div class="company-name">
                            {{ $employerUser->name ?? $employerUser->username ?? 'Unknown Company' }}
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <body class="card-body">

            <div class="dates">
                Date: 
                 @if(!empty($job->startdate)) {{ \Carbon\Carbon::parse($job->startdate)->format('d/m/Y') }} @else N/A @endif

                to @if(!empty($job->enddate)) {{ \Carbon\Carbon::parse($job->enddate)->format('d/m/Y') }} @else N/A @endif
            </div>

            <div class="job-category">
                Category: {{ \Illuminate\Support\Str::limit($job->tag?? '', 100) }}
            </div>

            <div class="company-schedule">
                Schedule: {{ $job->schedule ?? 'Unknown Schedule' }}
            </div>

            <div class="company-location">
                Location: {{ $employerUser->location ?? 'Unknown Location' }}
            </div>

            <div class="salary">
                @if($job->salary)
                Salary: {{ number_format($job->salary, 2, ',', '.') }} €
                @else
                To be Determined
                @endif
            </div>
        </body>

    </div>
</article>

@push('scripts')
    <script src="{{ asset('js/favorites.js') }}"></script>
@endpush