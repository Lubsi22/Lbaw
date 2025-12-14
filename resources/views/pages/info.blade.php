@extends('layouts.app')

@section('content')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/info.css') }}">
@endpush

<div class="info-page">
    <div class="info-content">
        <section id="about-us">
            <div class="about-us-container">
                <div class="about-us-section">
                    <h2>About Us</h2>
                    <div class="about-us-text">
                        <p> At JobLens, we are dedicated to connecting job seekers with their dream careers. 
                            Our platform offers a seamless experience for browsing job opportunities, applying for positions, and managing applications. 
                            We believe in empowering individuals to take control of their career paths and find fulfilling employment. </p>
                        <p> Our team is passionate about innovation and continuously improving our services to meet the evolving needs of the job market. 
                            We strive to create a user-friendly environment where both employers and job seekers can thrive. </p>
                        <p> Join us on this journey to discover new opportunities and unlock your potential with JobLens! </p>
                    </div>
                </div>
                <img src="{{ asset('images/about_us_image.jpg') }}" alt="About Us Image">      
            </div>
            <div class="companies">
                <div class="companies-text">
                    <h3>+<span id=number>500</span> companies</h3> 
                    <p>trust JobLens to find the best talent </p>
                </div>
                <div class="company-info">
                    <div class="company-container">
                            @foreach($topCompanies as $company)
                            <div class="company-item">
                                <div class="company-logo">
                                    @php 
                                        $profilePath = $company->profilepicturepath ?? null; 
                                    @endphp
                                    @if($profilePath)
                                        <img class="logo" src="{{ Storage::url($profilePath) }}" alt="{{ $company->name }}" > 
                                    @else
                                        <img class="logo" src="{{ asset('images/defaultCompany.png') }}" alt="Default Logo" > 
                                    @endif
                                </div>
                                <div class="company-name">
                                    {{ $company->name ?? $company->username ?? 'Unknown Company' }}
                                </div>  
                            </div>                          
                        @endforeach                    
                    </div>
                </div>
            </div>
        </section>
        <section id="main-features">
        
        </section>
        <section id="contacts">
        
        </section>
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/numberIncrease.js') }}"></script>
@endpush

@endsection
