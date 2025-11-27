<!-- Footer Start -->
<div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.2s">
    <div class="container py-5">
        <div class="row g-5">
            <!-- Contact Info -->
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="text-secondary mb-4">EB Filing Experts</h4>
                    <p class="text-white mb-3">Dallas-based immigration specialists focused on Employment-Based green cards and work visas.</p>
                    <a href="mailto:info@ebfilingexperts.com"><i class="fas fa-envelope me-2"></i> info@ebfilingexperts.com</a>
                    <a href="tel:+12146796818"><i class="fas fa-phone me-2"></i> +1 (214) 679-6818</a>
                    <a href="" class="mb-3"><i class="fa fa-map-marker-alt me-2"></i> Dallas, TX 75234</a>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-share fa-2x text-secondary me-2"></i>
                        <a class="btn mx-1" href="https://www.facebook.com/ebfilingexperts" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn mx-1" href="https://twitter.com/ebfilingexperts" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a class="btn mx-1" href="https://www.instagram.com/ebfilingexperts" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a class="btn mx-1" href="https://www.linkedin.com/company/ebfilingexperts" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>

            <!-- Opening Time -->
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="text-secondary mb-4">Office Hours</h4>
                    <div class="mb-3">
                        <h6 class="text-muted mb-0">Monday - Friday:</h6>
                        <p class="text-white mb-0">09:00 AM to 06:00 PM CST</p>
                    </div>
                    <div class="mb-3">
                        <h6 class="text-muted mb-0">Saturday:</h6>
                        <p class="text-white mb-0">By Appointment Only</p>
                    </div>
                    <div class="mb-3">
                        <h6 class="text-muted mb-0">Sunday:</h6>
                        <p class="text-white mb-0">Closed</p>
                    </div>
                    <a href="{{ route('contactus') }}" class="btn btn-primary rounded-pill mt-3">
                        <i class="fas fa-calendar-check me-2"></i>Schedule Consultation
                    </a>
                </div>
            </div>

            <!-- Our Services -->
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item d-flex flex-column">
                    <h4 class="text-secondary mb-4">Popular Visas</h4>
                    <a href="{{ route('eb1a-visa') }}"><i class="fas fa-angle-right me-2"></i> EB-1A Extraordinary Ability</a>
                    <a href="{{ route('eb2niw-visa') }}"><i class="fas fa-angle-right me-2"></i> EB-2 NIW (National Interest)</a>
                    <a href="{{ route('o1a-visa') }}"><i class="fas fa-angle-right me-2"></i> O-1A Work Visa</a>
                    <a href="{{ route('h1b-visa') }}"><i class="fas fa-angle-right me-2"></i> H-1B Specialty Occupation</a>
                    <a href="{{ route('f1-visa') }}"><i class="fas fa-angle-right me-2"></i> F-1 Student Visa</a>
                    <a href="{{ route('j1-visa') }}"><i class="fas fa-angle-right me-2"></i> J-1 Exchange Visitor</a>
                    <a href="{{ route('family-visas') }}"><i class="fas fa-angle-right me-2"></i> Family-Based Visas</a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-md-6 col-lg-6 col-xl-3">
                <div class="footer-item">
                    <h4 class="text-secondary mb-4">Quick Links</h4>
                    <a href="{{ route('home') }}"><i class="fas fa-angle-right me-2"></i> Home</a>
                    <a href="{{ route('about') }}"><i class="fas fa-angle-right me-2"></i> About Us</a>
                    <a href="{{ route('services') }}"><i class="fas fa-angle-right me-2"></i> Our Services</a>
                    <a href="{{ route('blog') }}"><i class="fas fa-angle-right me-2"></i> Blog & Resources</a>
                    <a href="{{ route('faqs') }}"><i class="fas fa-angle-right me-2"></i> FAQs</a>
                    <a href="{{ route('reviews') }}"><i class="fas fa-angle-right me-2"></i> Client Reviews</a>
                    <a href="{{ route('contactus') }}" class="mb-3"><i class="fas fa-angle-right me-2"></i> Contact Us</a>

                    <div class="mt-4">
                        <h6 class="text-secondary mb-3">Stay Updated</h6>
                        <p class="text-white small mb-0">Follow us on social media for immigration news and updates.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->

<!-- Copyright Start -->
<div class="container-fluid copyright py-4">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-md-6 text-center text-md-start mb-md-0">
                <span class="text-white">
                    <a href="{{ route('home') }}" class="border-bottom text-white">
                        <i class="fas fa-copyright text-light me-2"></i>EB Filing Experts
                    </a>, {{ date('Y') }}. All rights reserved.
                </span>
            </div>
            <div class="col-md-6 text-center text-md-end text-white">
                Dallas Immigration Specialists |
                <a class="border-bottom text-white" href="{{ route('contactus') }}">Contact Us</a> |
                <a class="border-bottom text-white" href="{{ route('about') }}">About Us</a>
            </div>
        </div>
    </div>
</div>
<!-- Copyright End -->
