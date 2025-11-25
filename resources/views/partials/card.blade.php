@once
    @push('styles')
    <link rel="stylesheet" href="{{ asset('css/Card.css') }}">
    @endpush
@endonce

<article class="job-card">
    @php
        $jobId = $job->idoffer ?? $job->idOffer ?? $job->id ?? null;
        $employerUser = optional(optional($job->employer)->user);
    @endphp
    <div class="container">
        <header class="card-header">
            <div class="header-content">
                <div class="job-title-date">
                    <a href=" {{ route('job-offers.show', ['id' => $jobId]) }} " class="card-link">
                        <div class="job-title">
                            {{ $job->title }}
                        </div>
                    </a>
                    <p class="start-date">
                        Start Date: @if(!empty($job->startdate)) {{ \Carbon\Carbon::parse($job->startdate)->format('d/m/Y') }} @else N/A @endif
                    </p>
                </div>
                {{-- Acrescentar coração --}} 
            </div>
        </header>

        <div class="company-section">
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
                <div class="company-location-schedule">
                    <div class="company-location">
                        {{ $employerUser->location ?? 'Unknown Location' }}
                    </div>
                    <span class="separator"> - </span>
                    <div class="company-schedule">
                        {{ $job->schedule ?? 'Unknown Schedule' }}
                    </div>
                </div>              
            </div>
        </div>
        
        <div class="card-body">
                <div class="job-description">
                {{ \Illuminate\Support\Str::limit($job->description ?? '', 100) }}
            </div>

            <div class="salary">
                @if($job->salary)
                    {{ number_format($job->salary, 2, ',', '.') }} €
                @else
                    To be Determined
                @endif
            </div>
        </div>
    </div>
</article>