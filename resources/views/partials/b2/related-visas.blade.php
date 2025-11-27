<!-- Related Visas -->
<section class="py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="display-5 fw-bold text-primary mb-3">Explore Related Visa Options</h2>
            <div class="title-underline mx-auto mb-4"></div>
            <p class="lead text-muted">Other visas for visiting and living in the U.S.</p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-lift">
                    <div class="card-body p-4">
                        <div class="visa-icon mb-3">
                            <i class="bi bi-briefcase-fill text-primary" style="font-size: 2.5rem;"></i>
                        </div>
                        <h4 class="card-title mb-3">B-1 Business Visa</h4>
                        <p class="card-text text-muted">For temporary business activities, meetings, and conferences on behalf of foreign employer.</p>
                        <ul class="list-unstyled small text-muted mb-4">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Business meetings allowed</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Attend conferences</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Contract negotiations</li>
                            <li><i class="bi bi-info-circle text-info me-2"></i>Foreign employer pays</li>
                        </ul>
                        <a href="{{ route('b1-visa') }}" class="btn btn-outline-primary w-100">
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
                        <h4 class="card-title mb-3">B-1/B-2 Combined Visa</h4>
                        <p class="card-text text-muted">Most common visa issued - allows both business AND tourism activities on same visa.</p>
                        <ul class="list-unstyled small text-muted mb-4">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Business + Tourism flexibility</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>10-year validity typical</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Multiple entries</li>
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
                            <i class="bi bi-mortarboard-fill text-primary" style="font-size: 2.5rem;"></i>
                        </div>
                        <h4 class="card-title mb-3">F-1 Student Visa</h4>
                        <p class="card-text text-muted">For full-time academic study at U.S. colleges and universities. Includes work authorization.</p>
                        <ul class="list-unstyled small text-muted mb-4">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Full-time study authorized</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>On-campus work allowed</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>OPT work authorization</li>
                            <li><i class="bi bi-info-circle text-info me-2"></i>School admission required</li>
                        </ul>
                        <a href="{{ route('f1-visa') }}" class="btn btn-outline-primary w-100">
                            Learn More <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- When to Use B-2 vs Other Visas -->
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #198754 0%, #146c43 100%);">
                    <div class="card-body p-5 text-white">
                        <h3 class="text-center mb-4"><i class="bi bi-signpost-split me-2"></i>Choosing the Right Visa</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="mb-3">✅ Use B-2 If You Want To:</h5>
                                <ul>
                                    <li><strong>Tourism/Vacation</strong> - Sightseeing, leisure travel</li>
                                    <li><strong>Visit family/friends</strong> - Social visits</li>
                                    <li><strong>Medical treatment</strong> - Receive healthcare</li>
                                    <li><strong>Short recreational courses</strong> - Hobby classes</li>
                                    <li><strong>Attend social events</strong> - Weddings, celebrations</li>
                                    <li><strong>No work or study</strong> - Pleasure only</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5 class="mb-3">❌ DON'T Use B-2 If You Want To:</h5>
                                <ul>
                                    <li><strong>Work in U.S.</strong> - Get H-1B or other work visa</li>
                                    <li><strong>Study full-time</strong> - Get F-1 student visa</li>
                                    <li><strong>Business activities</strong> - Get B-1 or B-1/B-2</li>
                                    <li><strong>Live permanently</strong> - Apply for immigrant visa</li>
                                    <li><strong>Marry for green card</strong> - Get K-1 or CR-1</li>
                                    <li><strong>Operate business</strong> - Get E-2 investor visa</li>
                                </ul>
                            </div>
                        </div>
                        <div class="alert alert-light mt-4 mb-0">
                            <p class="mb-0 text-dark text-center"><i class="bi bi-lightbulb-fill text-warning me-2"></i><strong>Important:</strong> Using wrong visa type (like B-2 when you need work/study visa) results in denial or deportation. Always choose the correct visa for your true purpose!</p>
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
