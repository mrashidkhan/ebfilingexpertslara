<!-- Related Visas -->
<section class="py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="display-5 fw-bold text-primary mb-3">Explore Other Student & Work Visas</h2>
            <div class="title-underline mx-auto mb-4"></div>
            <p class="lead text-muted">Alternative visa options for international students</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4">
                        <div class="visa-icon mb-3">
                            <i class="bi bi-mortarboard-fill text-primary" style="font-size: 2.5rem;"></i>
                        </div>
                        <h4 class="card-title mb-3">F-1 Student Visa</h4>
                        <p class="card-text text-muted">For full-time academic and language students at SEVP-approved schools. Offers more flexibility than M-1 with Duration of Status and OPT opportunities.</p>
                        <ul class="list-unstyled small text-muted mb-4">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Academic programs</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>12-36 months OPT</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Duration of Status (D/S)</li>
                        </ul>
                        <a href="{{ route('f1-visa') }}" class="btn btn-outline-primary w-100">
                            Learn More <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4">
                        <div class="visa-icon mb-3">
                            <i class="bi bi-globe text-primary" style="font-size: 2.5rem;"></i>
                        </div>
                        <h4 class="card-title mb-3">J-1 Exchange Visa</h4>
                        <p class="card-text text-muted">For exchange visitors including students, interns, and trainees. Offers practical training opportunities but may include 212(e) home residency requirement.</p>
                        <ul class="list-unstyled small text-muted mb-4">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Exchange programs</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Academic Training available</li>
                            <li><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>212(e) may apply</li>
                        </ul>
                        <a href="{{ route('j1-visa') }}" class="btn btn-outline-primary w-100">
                            Learn More <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4">
                        <div class="visa-icon mb-3">
                            <i class="bi bi-briefcase-fill text-primary" style="font-size: 2.5rem;"></i>
                        </div>
                        <h4 class="card-title mb-3">H-1B Work Visa</h4>
                        <p class="card-text text-muted">Specialty occupation work visa for skilled professionals. Not available directly after M-1 PT, but possible pathway after returning home.</p>
                        <ul class="list-unstyled small text-muted mb-4">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Specialty occupations</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>3-6 year validity</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Green card pathway</li>
                        </ul>
                        <a href="{{ route('h1b-visa') }}" class="btn btn-outline-primary w-100">
                            Learn More <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Comparison Note -->
        <div class="row mt-4">
            <div class="col-lg-10 mx-auto">
                <div class="alert alert-info border-0 shadow-sm">
                    <div class="d-flex align-items-start">
                        <i class="bi bi-info-circle-fill me-3 mt-1" style="font-size: 1.5rem;"></i>
                        <div>
                            <h5 class="alert-heading mb-2">Choosing Between M-1 and F-1?</h5>
                            <p class="mb-0">The M-1 visa is specifically designed for vocational and technical programs, while the F-1 is for academic studies. If your program qualifies as academic, the F-1 visa offers more flexibility including Duration of Status, on-campus employment, and longer OPT periods (12-36 months vs. max 6 months PT). However, if you're pursuing vocational training like flight school, culinary arts, or technical certifications at a non-academic institution, the M-1 is your appropriate visa category. <strong>Note:</strong> You cannot change from M-1 to F-1 status while in the United States.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.hover-lift {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
}
</style>
