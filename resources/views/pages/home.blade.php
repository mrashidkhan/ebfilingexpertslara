@extends('layouts.app')

@section('title', 'Travisa - Visa & Immigration')

@section('content')

@include('partials.carousel')

@include('partials.about')

<!-- Counter Facts Start -->
<div class="container-fluid counter-facts py-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
    <div class="container py-5">
        <div class="text-center mb-5 wow fadeInUp" data-wow-delay="0.1s">
            <h5 class="sub-title text-primary">EB Filing Experts By Numbers</h5>
            <h1 class="display-5 mb-0">Proven Track Record of Success</h1>
        </div>
        <div class="row g-4">
            <!-- Counter 1: Successful EB Cases -->
            <div class="col-12 col-sm-6 col-md-6 col-xl-3 wow fadeInUp" data-wow-delay="0.1s">
                <div class="counter h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px; box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3); transition: transform 0.3s ease;">
                    <div class="counter-icon mb-3">
                        <i class="fas fa-certificate" style="font-size: 3.5rem; color: #fff;"></i>
                    </div>
                    <div class="counter-content text-white">
                        <h3 class="text-white mb-3">Successful EB Cases</h3>
                        <div class="d-flex align-items-center justify-content-center">
                            <span class="counter-value text-white" data-toggle="counter-up" style="font-size: 3rem; font-weight: 700;">500</span>
                            <h4 class="text-white mb-0 ms-2" style="font-weight: 600; font-size: 2rem;">+</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Counter 2: EB-1A Approvals -->
            <div class="col-12 col-sm-6 col-md-6 col-xl-3 wow fadeInUp" data-wow-delay="0.3s">
                <div class="counter h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 15px; box-shadow: 0 10px 30px rgba(245, 87, 108, 0.3); transition: transform 0.3s ease;">
                    <div class="counter-icon mb-3">
                        <i class="fas fa-star" style="font-size: 3.5rem; color: #fff;"></i>
                    </div>
                    <div class="counter-content text-white">
                        <h3 class="text-white mb-3">EB-1A Approvals</h3>
                        <div class="d-flex align-items-center justify-content-center">
                            <span class="counter-value text-white" data-toggle="counter-up" style="font-size: 3rem; font-weight: 700;">95</span>
                            <h4 class="text-white mb-0 ms-2" style="font-weight: 600; font-size: 2rem;">%</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Counter 3: EB-2 NIW Success Rate -->
            <div class="col-12 col-sm-6 col-md-6 col-xl-3 wow fadeInUp" data-wow-delay="0.5s">
                <div class="counter h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 15px; box-shadow: 0 10px 30px rgba(79, 172, 254, 0.3); transition: transform 0.3s ease;">
                    <div class="counter-icon mb-3">
                        <i class="fas fa-trophy" style="font-size: 3.5rem; color: #fff;"></i>
                    </div>
                    <div class="counter-content text-white">
                        <h3 class="text-white mb-3">EB-2 NIW Success</h3>
                        <div class="d-flex align-items-center justify-content-center">
                            <span class="counter-value text-white" data-toggle="counter-up" style="font-size: 3rem; font-weight: 700;">92</span>
                            <h4 class="text-white mb-0 ms-2" style="font-weight: 600; font-size: 2rem;">%</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Counter 4: Client Satisfaction -->
            <div class="col-12 col-sm-6 col-md-6 col-xl-3 wow fadeInUp" data-wow-delay="0.7s">
                <div class="counter h-100" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); border-radius: 15px; box-shadow: 0 10px 30px rgba(67, 233, 123, 0.3); transition: transform 0.3s ease;">
                    <div class="counter-icon mb-3">
                        <i class="fas fa-heart" style="font-size: 3.5rem; color: #fff;"></i>
                    </div>
                    <div class="counter-content text-white">
                        <h3 class="text-white mb-3">Client Satisfaction</h3>
                        <div class="d-flex align-items-center justify-content-center">
                            <span class="counter-value text-white" data-toggle="counter-up" style="font-size: 3rem; font-weight: 700;">98</span>
                            <h4 class="text-white mb-0 ms-2" style="font-weight: 600; font-size: 2rem;">%</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.counter {
    padding: 40px 20px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.counter:hover {
    transform: translateY(-10px);
}

.counter::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.1);
    transition: left 0.5s ease;
}

.counter:hover::before {
    left: 100%;
}

.counter-icon {
    animation: bounce 2s ease-in-out infinite;
}

@keyframes bounce {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-10px);
    }
}

.counter-value {
    display: inline-block;
    animation: countUp 2s ease-out;
}

@keyframes countUp {
    from {
        opacity: 0;
        transform: scale(0.5);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .counter-value {
        font-size: 2.5rem !important;
    }

    .counter h3 {
        font-size: 1rem;
    }
}
</style>
<!-- Counter Facts End -->

@include('partials.services')

<!-- Features Start -->
<div class="container-fluid features overflow-hidden py-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #e3f2fd 100%);">
    <div class="container">
        <div class="section-title text-center mb-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="sub-style">
                <h5 class="sub-title text-primary px-3">Why Choose EB Filing Experts</h5>
            </div>
            <h1 class="display-5 mb-4">Your Success is Our Priority</h1>
            <p class="mb-0">EB Filing Experts delivers strategic, personalized immigration solutions for professionals seeking U.S. permanent residency. Our specialized focus on Employment-Based green cards, combined with deep understanding of USCIS requirements, ensures your petition is positioned for success from day one.</p>
        </div>
        <div class="row g-4 justify-content-center text-center">
            <!-- Feature 1: EB Visa Specialization -->
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.1s">
                <div class="feature-item text-center p-4 h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px; box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3); transition: all 0.3s ease;">
                    <div class="feature-icon p-3 mb-4" style="background: rgba(255, 255, 255, 0.2); border-radius: 15px; display: inline-block;">
                        <i class="fas fa-certificate fa-4x text-white"></i>
                    </div>
                    <div class="feature-content d-flex flex-column">
                        <h5 class="mb-3 text-white fw-bold">EB Visa Specialists</h5>
                        <p class="mb-3 text-white">Exclusive focus on Employment-Based green cards. Deep expertise in EB-1A, EB-2 NIW, and EB-5 petitions ensures strategic case development.</p>
                        <a class="btn btn-light rounded-pill mt-auto" href="{{ route('about') }}" style="font-weight: 600;">Learn More<i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>

            <!-- Feature 2: Personalized Strategy -->
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.3s">
                <div class="feature-item text-center p-4 h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 20px; box-shadow: 0 10px 30px rgba(245, 87, 108, 0.3); transition: all 0.3s ease;">
                    <div class="feature-icon p-3 mb-4" style="background: rgba(255, 255, 255, 0.2); border-radius: 15px; display: inline-block;">
                        <i class="fas fa-chess-knight fa-4x text-white"></i>
                    </div>
                    <div class="feature-content d-flex flex-column">
                        <h5 class="mb-3 text-white fw-bold">Strategic Approach</h5>
                        <p class="mb-3 text-white">Every case receives customized strategy development. We analyze your qualifications and build compelling evidence packages tailored to USCIS criteria.</p>
                        <a class="btn btn-light rounded-pill mt-auto" href="{{ route('contactus') }}" style="font-weight: 600;">Get Started<i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>

            <!-- Feature 3: High Success Rate -->
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.5s">
                <div class="feature-item text-center p-4 h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 20px; box-shadow: 0 10px 30px rgba(79, 172, 254, 0.3); transition: all 0.3s ease;">
                    <div class="feature-icon p-3 mb-4" style="background: rgba(255, 255, 255, 0.2); border-radius: 15px; display: inline-block;">
                        <i class="fas fa-trophy fa-4x text-white"></i>
                    </div>
                    <div class="feature-content d-flex flex-column">
                        <h5 class="mb-3 text-white fw-bold">Proven Track Record</h5>
                        <p class="mb-3 text-white">95%+ approval rate for EB-1A and EB-2 NIW cases. Our meticulous preparation and comprehensive documentation consistently deliver results.</p>
                        <a class="btn btn-light rounded-pill mt-auto" href="{{ route('contactus') }}" style="font-weight: 600;">View Success<i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>

            <!-- Feature 4: End-to-End Support -->
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.7s">
                <div class="feature-item text-center p-4 h-100" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); border-radius: 20px; box-shadow: 0 10px 30px rgba(67, 233, 123, 0.3); transition: all 0.3s ease;">
                    <div class="feature-icon p-3 mb-4" style="background: rgba(255, 255, 255, 0.2); border-radius: 15px; display: inline-block;">
                        <i class="fas fa-hands-helping fa-4x text-white"></i>
                    </div>
                    <div class="feature-content d-flex flex-column">
                        <h5 class="mb-3 text-white fw-bold">Comprehensive Support</h5>
                        <p class="mb-3 text-white">From initial assessment to green card approval, we guide you through every step. Transparent communication and dedicated client service throughout.</p>
                        <a class="btn btn-light rounded-pill mt-auto" href="{{ route('contactus') }}" style="font-weight: 600;">Contact Us<i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.feature-item {
    position: relative;
    overflow: hidden;
}

.feature-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.1);
    transition: left 0.5s ease;
}

.feature-item:hover::before {
    left: 100%;
}

.feature-item:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2) !important;
}

.feature-icon {
    animation: iconFloat 3s ease-in-out infinite;
}

@keyframes iconFloat {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-10px);
    }
}

.feature-item .btn {
    transition: all 0.3s ease;
}

.feature-item:hover .btn {
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .feature-icon i {
        font-size: 3rem !important;
    }

    .feature-item h5 {
        font-size: 1.1rem;
    }

    .feature-item p {
        font-size: 0.9rem;
    }
}
</style>
<!-- Features End -->

{{-- @include('partials.testimonials') --}}

@endsection
