@extends('layouts.app')

@section('title', 'E3 Visa - Australian Specialty Occupation | EB Filing Experts')
@section('keywords', 'E3 visa, Australian work visa, E3D visa, specialty occupation Australia')
@section('description', 'Expert guidance for E3 visa applications. Exclusive work visa for Australian nationals with no lottery, indefinite renewals, and spouse work authorization.')

@section('content')

<!-- Hero Section -->
<div class="container-fluid bg-breadcrumb py-5" style="background: linear-gradient(rgba(0, 58, 102, 0.9), rgba(0, 58, 102, 0.8)), url({{ asset('img/breadcrumb.png') }}); background-position: center center; background-repeat: no-repeat; background-size: cover;">
    <div class="container text-center py-5">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <h1 class="display-2 text-white mb-4 wow fadeInDown" data-wow-delay="0.1s">E-3 Visa - Australian Specialty Occupation Workers</h1>
                <p class="text-white fs-5 mb-4 wow fadeInUp" data-wow-delay="0.3s">Exclusively for Australian nationals seeking temporary employment in specialty occupations with indefinitely renewable two-year stays</p>
                <div class="wow fadeInUp" data-wow-delay="0.5s">
                    <a href="{{ route('contactus') }}" class="btn btn-primary border-secondary rounded-pill text-white py-3 px-5 me-3 mb-3">
                        Schedule Free Consultation <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                    <a href="#e3-overview" class="btn btn-light border-secondary rounded-pill py-3 px-5 mb-3">
                        Learn More
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="container-fluid py-5 bg-light">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="bg-white rounded p-4 h-100">
                    <div class="d-flex align-items-center justify-content-center bg-primary rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-users fa-2x text-white"></i>
                    </div>
                    <h3 class="text-primary mb-2">10,500</h3>
                    <p class="mb-0">Annual E-3 Cap<br>(Rarely Reached)</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                <div class="bg-white rounded p-4 h-100">
                    <div class="d-flex align-items-center justify-content-center bg-success rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-infinity fa-2x text-white"></i>
                    </div>
                    <h3 class="text-success mb-2">Indefinite</h3>
                    <p class="mb-0">Total Maximum<br>Duration</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="bg-white rounded p-4 h-100">
                    <div class="d-flex align-items-center justify-content-center bg-info rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-flag fa-2x text-white"></i>
                    </div>
                    <h3 class="text-info mb-2">Australia</h3>
                    <p class="mb-0">Only Eligible<br>Country</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
                <div class="bg-white rounded p-4 h-100">
                    <div class="d-flex align-items-center justify-content-center bg-secondary rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-briefcase fa-2x text-white"></i>
                    </div>
                    <h3 class="text-secondary mb-2">Work Authorized</h3>
                    <p class="mb-0">Spouse Can<br>Work (E-3D)</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Overview Section -->
<div class="container-fluid py-5" id="e3-overview">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">E-3 Visa Overview</h2>
                <p class="lead wow fadeInUp" data-wow-delay="0.3s">
                    The E-3 visa is a non-immigrant classification created specifically for <strong>Australian citizens</strong> to work in the U.S. in specialty occupations. Unlike the H-1B, this visa is not subject to the annual lottery and is reliably available year-round.
                </p>
            </div>
        </div>

        <div class="row g-5 align-items-center">
            <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="position-relative">
                    <img src="{{ asset('img/e3-overview.jpg') }}" class="img-fluid rounded" alt="E3 Visa Australian Professionals">
                    <div class="position-absolute top-0 start-0 bg-primary text-white p-4 rounded m-3">
                        <h4 class="mb-0 text-white">No Lottery</h4>
                        <p class="mb-0 small">Cap rarely reached</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                <h3 class="mb-4">Key Advantages of the E-3 Visa</h3>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-primary rounded-circle p-3">
                            <i class="fas fa-check text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5 class="mb-2">No Lottery System</h5>
                        <p class="mb-0">Unlike H-1B, E-3 visas are available year-round without lottery uncertainty</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-primary rounded-circle p-3">
                            <i class="fas fa-sync-alt text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5 class="mb-2">Indefinite Renewals</h5>
                        <p class="mb-0">Can be extended indefinitely in two-year increments</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-primary rounded-circle p-3">
                            <i class="fas fa-briefcase text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5 class="mb-2">Spouse Work Authorization</h5>
                        <p class="mb-0">E-3D spouses automatically authorized to work without separate EAD</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-primary rounded-circle p-3">
                            <i class="fas fa-fast-forward text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5 class="mb-2">Faster Processing</h5>
                        <p class="mb-0">Direct consular processing without USCIS petition for initial applications</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- E-3 vs H-1B Comparison -->
<div class="container-fluid py-5 bg-light">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">E-3 vs H-1B: Why E-3 is Better for Australians</h2>
                <p class="lead wow fadeInUp" data-wow-delay="0.3s">
                    Australian nationals have a significant advantage with the E-3 visa
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-10 mx-auto wow fadeInUp" data-wow-delay="0.3s">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover bg-white">
                        <thead class="table-primary">
                            <tr>
                                <th>Feature</th>
                                <th class="text-center">E-3 (Australians Only)</th>
                                <th class="text-center">H-1B (All Countries)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Annual Cap</strong></td>
                                <td class="text-center"><span class="badge bg-success">10,500 (Rarely Reached)</span></td>
                                <td class="text-center"><span class="badge bg-warning">85,000 (Always Exceeded)</span></td>
                            </tr>
                            <tr>
                                <td><strong>Lottery Required</strong></td>
                                <td class="text-center"><span class="badge bg-success">No Lottery</span></td>
                                <td class="text-center"><span class="badge bg-danger">Yes, Competitive</span></td>
                            </tr>
                            <tr>
                                <td><strong>Initial Processing</strong></td>
                                <td class="text-center">Direct consular application</td>
                                <td class="text-center">USCIS petition required first</td>
                            </tr>
                            <tr>
                                <td><strong>Spouse Work Authorization</strong></td>
                                <td class="text-center"><span class="badge bg-success">Automatic (E-3D)</span></td>
                                <td class="text-center"><span class="badge bg-warning">Limited (H-4 EAD)</span></td>
                            </tr>
                            <tr>
                                <td><strong>Duration</strong></td>
                                <td class="text-center">2 years (renewable indefinitely)</td>
                                <td class="text-center">3 years (max 6 years total)</td>
                            </tr>
                            <tr>
                                <td><strong>Extensions</strong></td>
                                <td class="text-center"><span class="badge bg-success">Unlimited</span></td>
                                <td class="text-center"><span class="badge bg-warning">Up to 6 Years</span></td>
                            </tr>
                            <tr>
                                <td><strong>Availability</strong></td>
                                <td class="text-center">Year-round</td>
                                <td class="text-center">Once per year (April)</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Requirements Section -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">E-3 Visa Requirements</h2>
            </div>
        </div>

        <div class="row g-5">
            <!-- Applicant Requirements -->
            <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="bg-light rounded p-5 h-100">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-user-tie fa-2x text-white"></i>
                        </div>
                        <h3 class="ms-3 mb-0">Applicant Requirements</h3>
                    </div>

                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-primary me-2"></i>
                            Must be a <strong>national of Australia</strong> (citizenship required)
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-primary me-2"></i>
                            Position must qualify as a <strong>specialty occupation</strong>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-primary me-2"></i>
                            Possess necessary <strong>bachelor's degree or higher</strong> in specific specialty
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-primary me-2"></i>
                            Have a <strong>legitimate job offer</strong> from U.S. employer
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-primary me-2"></i>
                            Demonstrate <strong>nonimmigrant intent</strong> to depart U.S. after temporary stay
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-primary me-2"></i>
                            Meet all educational/credential requirements for the position
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Employer Requirements -->
            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                <div class="bg-light rounded p-5 h-100">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-building fa-2x text-white"></i>
                        </div>
                        <h3 class="ms-3 mb-0">Employer Requirements</h3>
                    </div>

                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-secondary me-2"></i>
                            Obtain approved <strong>Labor Condition Application (LCA)</strong> from DOL
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-secondary me-2"></i>
                            Pay at least the <strong>prevailing wage</strong> for the position
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-secondary me-2"></i>
                            Provide detailed <strong>job description</strong> showing specialty occupation
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-secondary me-2"></i>
                            Maintain <strong>working conditions</strong> that won't adversely affect U.S. workers
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-secondary me-2"></i>
                            Provide <strong>employment letter</strong> with job details and duration
                        </li>
                    </ul>

                    <div class="bg-white rounded p-3 mt-4">
                        <h6 class="mb-2"><i class="fas fa-info-circle text-secondary me-2"></i>Specialty Occupation Definition:</h6>
                        <p class="mb-0 small">Position requiring theoretical and practical application of highly specialized knowledge and bachelor's degree or higher in the specific specialty (or equivalent).</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Application Process Section -->
<div class="container-fluid py-5 bg-light">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">E-3 Application Process</h2>
                <p class="lead wow fadeInUp" data-wow-delay="0.3s">
                    A streamlined process compared to H-1B
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-10 mx-auto">
                <!-- Step 1 -->
                <div class="row mb-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="col-md-2 text-center">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <h3 class="mb-0">1</h3>
                        </div>
                    </div>
                    <div class="col-md-10">
                        <div class="bg-white rounded p-4">
                            <h4 class="mb-3">Labor Condition Application (LCA)</h4>
                            <p class="mb-2">U.S. employer files <strong>Form ETA-9035</strong> with Department of Labor:</p>
                            <ul class="mb-0">
                                <li>Certifies intent to pay prevailing wage</li>
                                <li>Confirms working conditions won't adversely affect U.S. workers</li>
                                <li>Typically approved within 7 days</li>
                            </ul>
                            <div class="mt-3">
                                <span class="badge bg-success">Timeline: 7 days</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="row mb-4 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="col-md-2 text-center">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <h3 class="mb-0">2</h3>
                        </div>
                    </div>
                    <div class="col-md-10">
                        <div class="bg-white rounded p-4">
                            <h4 class="mb-3">Visa Application (DS-160)</h4>
                            <p class="mb-2">Australian applicant completes online application:</p>
                            <ul class="mb-0">
                                <li>Complete Form DS-160 online</li>
                                <li>Pay visa application fee ($315)</li>
                                <li>Schedule interview at U.S. Embassy/Consulate</li>
                                <li>Gather required documentation</li>
                            </ul>
                            <div class="mt-3">
                                <span class="badge bg-info">No USCIS petition required!</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="row mb-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="col-md-2 text-center">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <h3 class="mb-0">3</h3>
                        </div>
                    </div>
                    <div class="col-md-10">
                        <div class="bg-white rounded p-4">
                            <h4 class="mb-3">Consular Interview</h4>
                            <p class="mb-2">Attend interview with required documents:</p>
                            <ul class="mb-0">
                                <li>Valid Australian passport</li>
                                <li>Approved LCA from employer</li>
                                <li>Employment letter with job details</li>
                                <li>Educational credentials and diplomas</li>
                                <li>Resume/CV</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="row wow fadeInUp" data-wow-delay="0.4s">
                    <div class="col-md-2 text-center">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <h3 class="mb-0">4</h3>
                        </div>
                    </div>
                    <div class="col-md-10">
                        <div class="bg-white rounded p-4">
                            <h4 class="mb-3">Visa Approval & Entry</h4>
                            <p class="mb-0">Receive E-3 visa stamp in passport and travel to U.S. E-3 status granted for up to 2 years initially, renewable indefinitely. Can begin work immediately upon entry.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- E-3D Dependents Section -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-8 wow fadeInLeft" data-wow-delay="0.1s">
                <h2 class="display-5 mb-4">Family & Dependents (E-3D Status)</h2>
                <p class="lead mb-4">
                    The spouse and unmarried children under 21 of the E-3 visa holder are eligible for <strong>E-3D dependent status</strong>. Dependents do <strong>not</strong> need to be Australian citizens.
                </p>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="bg-success rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                    <i class="fas fa-briefcase fa-2x text-white"></i>
                                </div>
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-2">Spouse Employment</h5>
                                <p class="mb-0">Spouses are <strong>automatically employment authorized</strong> incident to status and can work anywhere in the U.S. without separate EAD application</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                    <i class="fas fa-school fa-2x text-white"></i>
                                </div>
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-2">Children's Education</h5>
                                <p class="mb-0">Children may attend school in the U.S. but are <strong>not authorized to work</strong> under E-3D status</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="bg-info rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                    <i class="fas fa-clock fa-2x text-white"></i>
                                </div>
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-2">Same Duration</h5>
                                <p class="mb-0">E-3D status granted for same period as principal E-3 holder</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                    <i class="fas fa-passport fa-2x text-white"></i>
                                </div>
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-2">Any Nationality</h5>
                                <p class="mb-0">Dependents don't need to be Australian citizens</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 p-4 bg-light rounded">
                    <h6 class="mb-3"><i class="fas fa-star text-warning me-2"></i>Major Advantage Over H-1B:</h6>
                    <p class="mb-0">Unlike H-4 dependents who need separate EAD applications with lengthy processing times, E-3D spouses can work immediately upon entry without additional paperwork!</p>
                </div>
            </div>

            <div class="col-lg-4 text-center wow fadeInRight" data-wow-delay="0.3s">
                <div class="bg-light rounded p-5">
                    <i class="fas fa-users fa-4x text-primary mb-4"></i>
                    <h4 class="mb-4">Bring Your Family</h4>
                    <p class="mb-4">E-3D status ensures your family can join you with excellent benefits</p>
                    <a href="{{ route('contactus') }}" class="btn btn-primary rounded-pill py-3 px-5">
                        Get Started Today
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Duration & Extensions Section -->
<div class="container-fluid py-5 bg-light">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">Duration and Renewals</h2>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="bg-white rounded p-4 text-center h-100">
                    <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-calendar-check fa-2x text-white"></i>
                    </div>
                    <h5 class="mb-3">Initial Period</h5>
                    <p class="mb-0">E-3 status is granted for an initial period of up to <strong>2 years</strong></p>
                </div>
            </div>

            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.2s">
                <div class="bg-white rounded p-4 text-center h-100">
                    <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-sync-alt fa-2x text-white"></i>
                    </div>
                    <h5 class="mb-3">Extensions</h5>
                    <p class="mb-0">Can be extended <strong>indefinitely</strong> in 2-year increments with no maximum limit</p>
                </div>
            </div>

            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="bg-white rounded p-4 text-center h-100">
                    <div class="bg-info rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-redo fa-2x text-white"></i>
                    </div>
                    <h5 class="mb-3">Renewal Process</h5>
                    <p class="mb-0">Can renew at consulate or through USCIS Form I-129 petition</p>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-lg-10 mx-auto wow fadeInUp" data-wow-delay="0.4s">
                <div class="alert alert-success">
                    <h5 class="mb-3"><i class="fas fa-check-circle me-2"></i>No Maximum Duration!</h5>
                    <p class="mb-0">Unlike H-1B which has a 6-year maximum (unless green card is in process), E-3 status can be maintained indefinitely as long as you continue to meet all requirements and maintain nonimmigrant intent.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="container-fluid py-5 bg-primary">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-7 wow fadeInLeft" data-wow-delay="0.1s">
                <h2 class="display-5 text-white mb-4">Ready to Start Your E-3 Visa Application?</h2>
                <p class="text-white fs-5 mb-4">
                    As an Australian citizen, you have access to one of the best work visas available for the United States. Our expert team can guide you through the LCA process and consular application to secure your E-3 visa quickly and efficiently.
                </p>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="fas fa-check text-primary fa-2x"></i>
                                </div>
                            </div>
                            <div class="ms-3">
                                <h5 class="text-white mb-2">No Lottery Uncertainty</h5>
                                <p class="text-white mb-0">Available year-round</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="fas fa-check text-primary fa-2x"></i>
                                </div>
                            </div>
                            <div class="ms-3">
                                <h5 class="text-white mb-2">Spouse Can Work</h5>
                                <p class="text-white mb-0">Automatic E-3D authorization</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="fas fa-check text-primary fa-2x"></i>
                                </div>
                            </div>
                            <div class="ms-3">
                                <h5 class="text-white mb-2">Indefinite Renewals</h5>
                                <p class="text-white mb-0">No maximum time limit</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="fas fa-check text-primary fa-2x"></i>
                                </div>
                            </div>
                            <div class="ms-3">
                                <h5 class="text-white mb-2">Fast Processing</h5>
                                <p class="text-white mb-0">Direct consular application</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 wow fadeInRight" data-wow-delay="0.3s">
                <div class="bg-white rounded p-5">
                    <h3 class="mb-4 text-center">Get Your Free E-3 Assessment</h3>
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3" style="width: 100px; height: 100px;">
                            <i class="fas fa-flag fa-3x text-primary"></i>
                        </div>
                    </div>
                    <ul class="list-unstyled mb-4">
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Verify Australian citizenship eligibility</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Assess specialty occupation qualification</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Review educational credentials</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Plan LCA and application strategy</li>
                    </ul>
                    <a href="{{ route('contactus') }}" class="btn btn-primary btn-lg border-secondary rounded-pill py-3 px-5 w-100 mb-3">
                        Schedule Free Consultation <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                    <p class="text-center text-muted mb-0 small">For Australian nationals only • No lottery • Fast processing</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Related Visas Section -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">Explore Other Visa Options</h2>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="service-item h-100">
                    <div class="service-content p-4">
                        <h4 class="mb-3">H1B Visa</h4>
                        <p class="mb-4">For specialty occupation workers in various fields (all nationalities)</p>
                        <a href="{{ route('h1b-visa') }}" class="btn btn-primary rounded-pill">Learn More <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item h-100">
                    <div class="service-content p-4">
                        <h4 class="mb-3">O1A Visa</h4>
                        <p class="mb-4">For individuals with extraordinary ability in their field</p>
                        <a href="{{ route('o1avisa') }}" class="btn btn-primary rounded-pill">Learn More <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="service-item h-100">
                    <div class="service-content p-4">
                        <h4 class="mb-3">EB2-NIW</h4>
                        <p class="mb-4">Green card for professionals in national interest (no employer needed)</p>
                        <a href="{{ route('eb2-niw') }}" class="btn btn-primary rounded-pill">Learn More <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- @include('partials.testimonials') --}}

@endsection
