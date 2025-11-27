<!-- Service Start -->
<div class="container-fluid service py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
            <h5 class="sub-title text-primary">Our Specialized Services</h5>
            <h1 class="display-3 text-capitalize mb-3">{{ $sectionTitle ?? 'Expert EB Visa Immigration Services' }}</h1>
            <p class="mb-0">{{ $sectionDescription ?? 'EB Filing Experts specializes in Employment-Based green card petitions. We provide strategic guidance and comprehensive support for professionals seeking U.S. permanent residency through EB-1A, EB-2 NIW, EB-5, and other employment-based immigration categories.' }}</p>
        </div>
        <div class="row g-4 justify-content-center">
            @forelse($services ?? [] as $service)
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="{{ $loop->iteration * 0.2 }}s">
                <div class="service-item">
                    <div class="service-img">
                        <img src="{{ asset($service['image'] ?? 'img/service-1.jpg') }}" class="img-fluid rounded-top w-100" alt="{{ $service['title'] ?? 'Service' }}">
                        <div class="service-icon p-3">
                            <i class="{{ $service['icon'] ?? 'fas fa-certificate' }} fa-2x"></i>
                        </div>
                    </div>
                    <div class="service-content p-4">
                        <div class="service-content-inner">
                            <a href="{{ $service['link'] ?? '#' }}" class="d-inline-block h4 mb-4">{{ $service['title'] ?? 'Service Title' }}</a>
                            <p class="mb-4">{{ $service['description'] ?? 'Service description goes here.' }}</p>
                            <a href="{{ $service['link'] ?? '#' }}" class="btn btn-primary rounded-pill py-2 px-4">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <!-- Default EB Visa Services -->

            <!-- Service 1: EB-1A Extraordinary Ability -->
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.2s">
                <div class="service-item">
                    <div class="service-img">
                        <img src="{{ asset('img/service-1.jpg') }}" class="img-fluid rounded-top w-100" alt="EB-1A Extraordinary Ability">
                        <div class="service-icon p-3">
                            <i class="fas fa-star fa-2x"></i>
                        </div>
                    </div>
                    <div class="service-content p-4">
                        <div class="service-content-inner">
                            <a href="{{ route('eb1a-visa') }}" class="d-inline-block h4 mb-4">EB-1A </a>
                            <p class="mb-4">For professionals with extraordinary ability in sciences, arts, education, business, or athletics. No employer sponsorship required.</p>
                            <a href="{{ route('eb1a-visa') }}" class="btn btn-primary rounded-pill py-2 px-4">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service 2: EB-2 NIW -->
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.4s">
                <div class="service-item">
                    <div class="service-img">
                        <img src="{{ asset('img/service-2.jpg') }}" class="img-fluid rounded-top w-100" alt="EB-2 NIW National Interest Waiver">
                        <div class="service-icon p-3">
                            <i class="fas fa-flag-usa fa-2x"></i>
                        </div>
                    </div>
                    <div class="service-content p-4">
                        <div class="service-content-inner">
                            <a href="{{ route('eb2niw-visa') }}" class="d-inline-block h4 mb-4">EB-2 NIW</a>
                            <p class="mb-4">National Interest Waiver for advanced degree professionals whose work benefits the United States. Self-petition without employer.</p>
                            <a href="{{ route('eb2niw-visa') }}" class="btn btn-primary rounded-pill py-2 px-4">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service 3: EB-5 Investor -->
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.6s">
                <div class="service-item">
                    <div class="service-img">
                        <img src="{{ asset('img/service-3.jpg') }}" class="img-fluid rounded-top w-100" alt="EB-5 Immigrant Investor">
                        <div class="service-icon p-3">
                            <i class="fas fa-chart-line fa-2x"></i>
                        </div>
                    </div>
                    <div class="service-content p-4">
                        <div class="service-content-inner">
                            <a href="{{ route('eb5-visa') }}" class="d-inline-block h4 mb-4">EB-5 </a>
                            <p class="mb-4">Green card through investment. Invest in U.S. businesses and secure permanent residency for you and your family.</p>
                            <a href="{{ route('eb5-visa') }}" class="btn btn-primary rounded-pill py-2 px-4">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service 4: O-1A Visa -->
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.8s">
                <div class="service-item">
                    <div class="service-img">
                        <img src="{{ asset('img/service-4.jpg') }}" class="img-fluid rounded-top w-100" alt="O-1A Extraordinary Ability Work Visa">
                        <div class="service-icon p-3">
                            <i class="fas fa-trophy fa-2x"></i>
                        </div>
                    </div>
                    <div class="service-content p-4">
                        <div class="service-content-inner">
                            <a href="{{ route('o1a-visa') }}" class="d-inline-block h4 mb-4">O-1A Work Visa</a>
                            <p class="mb-4">Temporary work visa for individuals with extraordinary ability or achievement in their field. Path to EB-1A green card.</p>
                            <a href="{{ route('o1a-visa') }}" class="btn btn-primary rounded-pill py-2 px-4">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service 5: H-1B Specialty Occupation Visa -->
<div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="1.0s">
    <div class="service-item">
        <div class="service-img">
            <img src="{{ asset('img/service-1.jpg') }}" class="img-fluid rounded-top w-100" alt="H-1B Specialty Occupation Visa">
            <div class="service-icon p-3">
                <i class="fas fa-laptop-code fa-2x"></i>
            </div>
        </div>
        <div class="service-content p-4">
            <div class="service-content-inner">
                <a href="{{ route('h1b-visa') }}" class="d-inline-block h4 mb-4">H-1B Work Visa</a>
                <p class="mb-4">Temporary work visa for specialty occupations requiring specialized knowledge. Popular pathway for tech professionals to work in the U.S.</p>
                <a href="{{ route('h1b-visa') }}" class="btn btn-primary rounded-pill py-2 px-4">Learn More</a>
            </div>
        </div>
    </div>
</div>

            <!-- Service 6: H-2A Temporary Agricultural Workers -->
<div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="1.2s">
    <div class="service-item">
        <div class="service-img">
            <img src="{{ asset('img/service-2.jpg') }}" class="img-fluid rounded-top w-100" alt="H-2A Temporary Agricultural Workers Visa">
            <div class="service-icon p-3">
                <i class="fas fa-seedling fa-2x"></i>
            </div>
        </div>
        <div class="service-content p-4">
            <div class="service-content-inner">
                <a href="{{ route('h2a-visa') }}" class="d-inline-block h4 mb-4">H-2A Agricultural Visa</a>
                <p class="mb-4">Temporary work visa for agricultural workers to perform seasonal or temporary agricultural labor when U.S. workers are not available.</p>
                <a href="{{ route('h2a-visa') }}" class="btn btn-primary rounded-pill py-2 px-4">Learn More</a>
            </div>
        </div>
    </div>
</div>

           <!-- Service 7: F-1 Student Visa -->
<div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="1.4s">
    <div class="service-item">
        <div class="service-img">
            <img src="{{ asset('img/service-3.jpg') }}" class="img-fluid rounded-top w-100" alt="F-1 Student Visa">
            <div class="service-icon p-3">
                <i class="fas fa-graduation-cap fa-2x"></i>
            </div>
        </div>
        <div class="service-content p-4">
            <div class="service-content-inner">
                <a href="{{ route('f1-visa') }}" class="d-inline-block h4 mb-4">F-1 Student Visa</a>
                <p class="mb-4">For international students pursuing full-time academic studies at U.S. colleges and universities. Optional work authorization available after graduation.</p>
                <a href="{{ route('f1-visa') }}" class="btn btn-primary rounded-pill py-2 px-4">Learn More</a>
            </div>
        </div>
    </div>
</div>

            <!-- Service 8: L-1 to Green Card -->
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="1.6s">
                <div class="service-item">
                    <div class="service-img">
                        <img src="{{ asset('img/service-4.jpg') }}" class="img-fluid rounded-top w-100" alt="L-1 to Green Card Pathway">
                        <div class="service-icon p-3">
                            <i class="fas fa-route fa-2x"></i>
                        </div>
                    </div>
                    <div class="service-content p-4">
                        <div class="service-content-inner">
                            <a href="{{ route('l1-visa') }}" class="d-inline-block h4 mb-4">L-1 to Green Card</a>
                            <p class="mb-4">Strategic pathway from L-1A/L-1B visa to permanent residency through EB-1C or other employment-based categories.</p>
                            <a href="{{ route('l1-visa') }}" class="btn btn-primary rounded-pill py-2 px-4">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>
<!-- Service End -->
