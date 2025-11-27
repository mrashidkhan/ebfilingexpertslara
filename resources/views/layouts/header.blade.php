<!-- Topbar Start -->
<div class="container-fluid bg-primary px-5 d-none d-lg-block">
    <div class="row gx-0 align-items-center">
        <div class="col-lg-5 text-center text-lg-start mb-lg-0">
            <div class="d-flex">
                <a href="mailto:info@ebfilingexperts.com" class="text-muted me-4">
                    <i class="fas fa-envelope text-secondary me-2"></i>info@ebfilingexperts.com
                </a>
                {{-- <a href="tel:+12146796818" class="text-muted me-0">
                    <i class="fas fa-phone-alt text-secondary me-2"></i>+1 (214) 679-6818
                </a> --}}
            </div>
        </div>
        <div class="col-lg-3 row-cols-1 text-center mb-2 mb-lg-0">
            <div class="d-inline-flex align-items-center" style="height: 45px;">
                <a class="btn btn-sm btn-outline-light btn-square rounded-circle me-2" href="#"><i class="fab fa-twitter fw-normal text-secondary"></i></a>
                <a class="btn btn-sm btn-outline-light btn-square rounded-circle me-2" href="#"><i class="fab fa-facebook-f fw-normal text-secondary"></i></a>
                <a class="btn btn-sm btn-outline-light btn-square rounded-circle me-2" href="#"><i class="fab fa-linkedin-in fw-normal text-secondary"></i></a>
                <a class="btn btn-sm btn-outline-light btn-square rounded-circle me-2" href="#"><i class="fab fa-instagram fw-normal text-secondary"></i></a>
                <a class="btn btn-sm btn-outline-light btn-square rounded-circle" href="#"><i class="fab fa-youtube fw-normal text-secondary"></i></a>
            </div>
        </div>
        <div class="col-lg-4 text-center text-lg-end">
            <div class="d-inline-flex align-items-center" style="height: 45px;">
                <a href="#" class="text-muted me-2">Help</a><small> / </small>
                <a href="#" class="text-muted mx-2">Support</a><small> / </small>
                <a href="{{ route('contactus') }}" class="text-muted ms-2">Contact</a>
            </div>
        </div>
    </div>
</div>
<!-- Topbar End -->

<!-- Navbar Start -->
<div class="container-fluid nav-bar p-0">
    <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 px-lg-5 py-3 py-lg-0">
        <a href="{{ route('home') }}" >
    <img src="{{ asset('img/logo1.jpg') }}" alt="EB Filing Experts" style="height: 80px; width: auto; max-width: 300px;">
</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="fa fa-bars"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto py-0">

                <!-- Home -->
                <a href="{{ route('home') }}" class="nav-item nav-link {{ Request::routeIs('home') ? 'active' : '' }}">Home</a>

                <!-- Services Dropdown -->
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle {{ Request::routeIs('eb1a-visa', 'o1avisa', 'eb2-niw') ? 'active' : '' }}" data-bs-toggle="dropdown">
                        Services
                    </a>
                    <div class="dropdown-menu m-0">
                        <a href="{{ route('eb1a-visa') }}" class="dropdown-item {{ Request::routeIs('eb1a-visa') ? 'active' : '' }}">EB1 Visa (Green Card)</a>
                        <a href="{{ route('o1a-visa') }}" class="dropdown-item {{ Request::routeIs('o1avisa') ? 'active' : '' }}">O1A (Work Visa)</a>
                        <a href="{{ route('eb2niw-visa') }}" class="dropdown-item {{ Request::routeIs('eb2-niw') ? 'active' : '' }}">EB2-NIW (Green Card)</a>
                    </div>
                </div>

                <!-- Other Visas Mega Dropdown -->
                <div class="nav-item dropdown dropdown-mega">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        Other Visas
                    </a>
                    <div class="dropdown-menu dropdown-menu-mega m-0 p-4">
                        <div class="row">
                            <!-- Work Visas Column -->
                            <div class="col-lg-2 mb-3">
                                <h6 class="dropdown-header">Work Visas</h6>
                                <a href="{{ route('h1b-visa') }}" class="dropdown-item">H1B Visa</a>
                                <a href="{{ route('l1-visa') }}" class="dropdown-item">L1 Visa</a>
                                <a href="{{ route('tn-visa') }}" class="dropdown-item">TN Visa</a>
                                <a href="{{ route('h2a-visa') }}" class="dropdown-item">H2A Visa</a>
                                <a href="{{ route('h2b-visa') }}" class="dropdown-item">H2B Visa</a>
                                <a href="{{ route('e3-visa') }}" class="dropdown-item">E3 Visa</a>
                            </div>

                            <!-- Student Visas Column -->
                            <div class="col-lg-2 mb-3">
                                <h6 class="dropdown-header">Student Visas</h6>
                                <a href="{{ route('f1-visa') }}" class="dropdown-item">F1 Visa</a>
                                <a href="{{ route('m1-visa') }}" class="dropdown-item">M1 Visa</a>
                                <a href="{{ route('j1-visa') }}" class="dropdown-item">J1 Visa</a>
                            </div>

                            <!-- Business & Investor Column -->
                            <div class="col-lg-2 mb-3">
                                <h6 class="dropdown-header">Business & Investor</h6>
                                <a href="{{ route('e2-visa') }}" class="dropdown-item">E2 Visa (Investor)</a>
                                <a href="{{ route('e1-visa') }}" class="dropdown-item">E1 Visa (Treaty Trader)</a>
                                <a href="{{ route('eb5-visa') }}" class="dropdown-item">EB5 Visa </a>
                            </div>

                            <!-- Family-Based Visas Column -->
                            <div class="col-lg-2 mb-3">
                                <h6 class="dropdown-header">Family-Based Visas</h6>
                                <a href="{{ route('k1-visa') }}" class="dropdown-item">K1 Visa (Fiancé)</a>
                                <a href="{{ route('k3-visa') }}" class="dropdown-item">K3 Visa (Spouse)</a>
                                <a href="{{ route('cr1-ir1-visa') }}" class="dropdown-item">CR1/IR1 Visa (Spouse)</a>
                                <a href="{{ route('ir5-visa') }}" class="dropdown-item">IR5 Visa (Parents)</a>
                            </div>

                            <!-- Tourist & Visitor Column -->
                            <div class="col-lg-2 mb-3">
                                <h6 class="dropdown-header">Tourist & Visitor</h6>
                                <a href="{{ route('b1-b2-visa') }}" class="dropdown-item">B1/B2 Visa</a>
                                <a href="{{ route('b1-visa') }}" class="dropdown-item">B1 Visa (Business)</a>
                                <a href="{{ route('b2-visa') }}" class="dropdown-item">B2 Visa (Tourist)</a>
                            </div>

                            <!-- Special Categories Column -->
                            <div class="col-lg-2 mb-3">
                                <h6 class="dropdown-header">Special Categories</h6>
                                <a href="{{ route('p1-visa') }}" class="dropdown-item">P1 Visa </a>
                                <a href="{{ route('r1-visa') }}" class="dropdown-item">R1 Visa </a>
                                <a href="{{ route('i-visa') }}" class="dropdown-item">I Visa </a>
                                <a href="{{ route('u-visa') }}" class="dropdown-item">U Visa </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Our Story Dropdown -->
                {{-- <div class="nav-item dropdown">
                    <a href="{{ route('our-story') }}" class="nav-link dropdown-toggle {{ Request::routeIs('our-story', 'why-choose-us', 'leadership-team') ? 'active' : '' }}" data-bs-toggle="dropdown">
                        Our Story
                    </a>
                    <div class="dropdown-menu m-0">
                        <a href="{{ route('why-choose-us') }}" class="dropdown-item {{ Request::routeIs('why-choose-us') ? 'active' : '' }}">Why Choose Us?</a>
                        <a href="{{ route('leadership-team') }}" class="dropdown-item {{ Request::routeIs('leadership-team') ? 'active' : '' }}">Leadership Team</a>
                    </div>
                </div> --}}

                <!-- Testimonials -->
                {{-- <a href="{{ route('reviews') }}" class="nav-item nav-link {{ Request::routeIs('reviews') ? 'active' : '' }}">Testimonials</a> --}}

                <!-- About us -->
                <a href="{{ route('about') }}" class="nav-item nav-link {{ Request::routeIs('reviews') ? 'active' : '' }}">About Us</a>
                <!-- Resources Dropdown -->
                {{-- <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle {{ Request::routeIs('blog', 'faqs') ? 'active' : '' }}" data-bs-toggle="dropdown">
                        Resources
                    </a>
                    <div class="dropdown-menu m-0">
                        <a href="{{ route('blog') }}" class="dropdown-item {{ Request::routeIs('blog') ? 'active' : '' }}">Blog</a>
                        <a href="{{ route('faqs') }}" class="dropdown-item {{ Request::routeIs('faqs') ? 'active' : '' }}">FAQ's</a>
                    </div>
                </div> --}}

                <!-- Contact Us -->
                <a href="{{ route('contactus') }}" class="nav-item nav-link {{ Request::routeIs('contactus') ? 'active' : '' }}">Contact Us</a>
            </div>

            <!-- CTA Button -->
            <a href="{{ route('contactus') }}#calendar" class="btn btn-primary border-secondary rounded-pill py-2 px-4 px-lg-3 mb-3 mb-md-3 mb-lg-0">Schedule Consultation</a>
        </div>
    </nav>
</div>
<!-- Navbar End -->

<!-- Add Custom CSS for Mega Dropdown -->
<style>
.dropdown-mega {
    position: static;
}

.dropdown-menu-mega {
    width: 100%;
    left: 0;
    right: 0;
    max-width: 1200px;
    margin: 0 auto;
}

.dropdown-header {
    font-weight: 600;
    color: #003a66;
    font-size: 14px;
    padding: 0.5rem 1rem;
    margin-bottom: 0.5rem;
    border-bottom: 2px solid #003a66;
}

.dropdown-menu-mega .dropdown-item {
    padding: 0.4rem 1rem;
    font-size: 14px;
}

.dropdown-menu-mega .dropdown-item:hover {
    background-color: #f8f9fa;
    color: #003a66;
    padding-left: 1.2rem;
    transition: all 0.3s ease;
}

/* Mobile Responsive */
@media (max-width: 991.98px) {
    .dropdown-menu-mega {
        width: 100%;
        max-width: 100%;
    }

    .dropdown-menu-mega .row > div {
        margin-bottom: 1rem;
    }
}
</style>
