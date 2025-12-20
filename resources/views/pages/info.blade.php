@extends('layouts.app')

@section('content')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/info.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
                    <h3>+<span id=number>500</span> COMPANIES</h3> 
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
            <div class="features-section">
                <h2>Main Features</h2>
                <p class="features-subtitle">
                    Everything you need to hire smarter or get hired faster — all in one place.
                </p>

                <div class="features-grid">

                    <div class="feature-card">
                        <h3><i class="fas fa-magnifying-glass fa-flip-horizontal"></i> Smart Job Matching</h3>
                        <p>
                            Discover job opportunities tailored to your skills, experience, and preferences.
                        </p>
                    </div>

                    <div class="feature-card">
                        <h3><i class="fas fa-list-check"></i> Application Tracking</h3>
                        <p>
                            Track your applications in real time — from submission to interview.
                        </p>
                    </div>

                    <div class="feature-card">
                        <h3><i class="fas fa-address-card"></i> Employer Dashboard</h3>
                        <p>
                            Manage applications, review candidates, and make decisions efficiently.
                        </p>
                    </div>

                    <div class="feature-card">
                        <h3><i class="fas fa-calendar"></i> Interview Scheduling</h3>
                        <p>
                            Schedule interviews seamlessly and keep communication organized.
                        </p>
                    </div>

                    <div class="feature-card">
                        <h3><i class="fas fa-shield"></i> Secure & Reliable</h3>
                        <p>
                            Your data is protected with industry-standard security and privacy measures.
                        </p>
                    </div>

                    <div class="feature-card">
                        <h3><i class="fas fa-rocket"></i> Fast Hiring Process</h3>
                        <p>
                            Reduce hiring time with intuitive workflows and smart notifications.
                        </p>
                    </div>

                </div>
            </div>
        </section>
        <section id="contacts">
            <div class="contacts-section">
                <h2>Contact Us</h2>
                <div class="contact-container">
                    <div class="email">
                        <div class="icon-circle">
                            <img src="{{ asset('images/email.png') }}" alt="Email Icon">
                        </div>
                        <div class="email-info">
                            <h3>EMAIL</h3>
                            <p>support@joblens.com</p>
                            <p>careers@joblens.com</p>
                        </div>
                    </div>
                    <div class="phone">
                        <div class="icon-circle">
                            <img src="{{ asset('images/phone.png') }}" alt="Phone Icon">
                        </div>
                        <div class="phone-info">
                            <h3>PHONE</h3>
                            <p>+351 210 000 000</p>
                            <p>+351 912 345 678</p>
                        </div>
                    </div>
                    <div class="address">
                        <div class="icon-circle">
                            <img src="{{ asset('images/address.png') }}" alt="Location Icon">
                        </div>
                        <div class="address-info">
                            <h3>LOCATION</h3>
                            <p>Edifício JobLens, Piso 2</p>
                            <p>Avenida da Inovação, 1000-001</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/numberIncrease.js') }}"></script>
@endpush

@endsection
