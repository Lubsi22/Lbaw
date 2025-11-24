@once
    @push('styles')
    <link rel="stylesheet" href="{{ asset('css/Card.css') }}">
    @endpush
@endonce

<article class="job-card">
    <a href="#" class="card-link"></a>
    <div class="container">
        <header class="card-header">
            <div class="header-content">
                <div class="job-title-date">
                    <div class="job-title">
                        {{ $job->title }}
                    </div>
                    <p class="start-date">
                        Start Date: {{ \Carbon\Carbon::parse($job->startDate)->format('d/m/Y') }}
                    </p>
                </div>
                {{-- Acrescentar coração --}} 
            </div>
        </header>

        <div class="company-section">
            <div class="company-logo">
                @if($job->employer->user->profilePicturePath)
                    <img class="logo" src="{{Storage::url($job->employer->user->profilePicturePath) }}" alt="Company Logo"> 
                @else
                    <img class="logo" src="{{asset('images/defaultCompany.png') }}" alt="Default Company Logo"> 
                @endif
            </div>

            <div class="company-info">
                <div class="company-name">
                    {{ $job->employer->user->name }}
                </div>
                <div class="company-location-schedule">
                    <div class="company-location">
                        {{ $job->employer->user->location }}
                    </div>
                    <span class="separator"> - </span>
                    <div class="company-schedule">
                        {{ $job->schedule }}
                    </div>
                </div>              
            </div>
        </div>
        
        <div class="card-body">
            <div class="job-description">
                {{ Str::limit($job->description, 100) }}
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