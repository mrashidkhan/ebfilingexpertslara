<!-- Related Visas -->
<section class="py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="display-5 fw-bold text-primary mb-3">Explore Related Visa Options</h2>
            <div class="title-underline mx-auto mb-4"></div>
            <p class="lead text-muted">Other visas for business and temporary visits</p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4">
                        <div class="visa-icon mb-3">
                            <i class="bi bi-airplane-fill text-primary" style="font-size: 2.5rem;"></i>
                        </div>
                        <h4 class="card-title mb-3">B-1/B-2 Combined Visa</h4>
                        <p class="card-text text-muted">Most common visa issued - allows both business AND tourism activities on the same visa.</p>
                        <ul class="list-unstyled small text-muted mb-4">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Business + Tourism flexibility</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>10-year validity typical</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Multiple entries allowed</li>
                            <li><i class="bi bi-info-circle text-info me-2"></i>Maximum flexibility</li>
                        </ul>
                        <a href="{{ route('b1-b2-visa') }}" class="btn btn-outline-primary w-100">
                            Learn More <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4">
                        <div class="visa-icon mb-3">
                            <i class="bi bi-building text-primary" style="font-size: 2.5rem;"></i>
                        </div>
                        <h4 class="card-title mb-3">E-2 Treaty Investor</h4>
                        <p class="card-text text-muted">For substantial investment in U.S. business. Allows active management and operation of your business.</p>
                        <ul class="list-unstyled small text-muted mb-4">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Own and operate business</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Work authorization included</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>2-5 years renewable</li>
                            <li><i class="bi bi-info-circle text-info me-2"></i>Treaty country required</li>
                        </ul>
                        <a href="{{ route('e2-visa') }}" class="btn btn-outline-primary w-100">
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
                        <p class="card-text text-muted">For specialty occupation workers with bachelor's degree. Allows employment with U.S. companies.</p>
                        <ul class="list-unstyled small text-muted mb-4">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Work for U.S. employer</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Receive U.S. salary</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>3 years renewable</li>
                            <li><i class="bi bi-info-circle text-info me-2"></i>Employer sponsorship</li>
                        </ul>
                        <a href="{{ route('h1b-visa') }}" class="btn btn-outline-primary w-100">
                            Learn More <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- B-1 vs Other Visas -->
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
                    <div class="card-body p-5 text-white">
                        <h3 class="text-center mb-4"><i class="bi bi-signpost-split me-2"></i>Choosing Between B-1 and Work Visas</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="mb-3">✅ Use B-1 If:</h5>
                                <ul>
                                    <li><strong>Temporary business activities</strong> - Short meetings, conferences</li>
                                    <li><strong>Paid by foreign employer</strong> - No U.S. source income</li>
                                    <li><strong>No productive labor</strong> - Consulting, not working</li>
                                    <li><strong>Quick trips</strong> - Days to few weeks typically</li>
                                    <li><strong>Equipment servicing</strong> - Foreign-manufactured equipment</li>
                                    <li><strong>Business negotiations</strong> - Contract discussions</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5 class="mb-3">❌ Need Work Visa If:</h5>
                                <ul>
                                    <li><strong>Working for U.S. employer</strong> - Get H-1B or L-1</li>
                                    <li><strong>U.S. source payment</strong> - Receiving U.S. salary</li>
                                    <li><strong>Long-term assignment</strong> - Months/years in U.S.</li>
                                    <li><strong>Operating U.S. business</strong> - Get E-2 investor visa</li>
                                    <li><strong>Productive labor</strong> - Performing services for hire</li>
                                    <li><strong>Employment relationship</strong> - With U.S. company</li>
                                </ul>
                            </div>
                        </div>
                        <div class="alert alert-light mt-4 mb-0">
                            <p class="mb-0 text-dark text-center"><i class="bi bi-lightbulb-fill text-warning me-2"></i><strong>Key Principle:</strong> B-1 is for temporary business activities on behalf of foreign employers. If you're working FOR a U.S. entity or receiving U.S. payment, you need a work visa (H-1B, L-1, O-1, etc.), not B-1!</p>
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
