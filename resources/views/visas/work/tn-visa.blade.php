@extends('layouts.app')

@section('title', 'TN Visa - USMCA Professional | EB Filing Experts')
@section('keywords', 'TN visa, USMCA visa, NAFTA visa, Canadian work visa, Mexican work visa')
@section('description', 'Expert guidance for TN visa applications. Fast-track work authorization for Canadian and Mexican professionals under USMCA with no annual cap.')

@section('content')

<!-- Hero Section -->
<div class="container-fluid bg-breadcrumb py-5" style="background: linear-gradient(rgba(0, 58, 102, 0.9), rgba(0, 58, 102, 0.8)), url({{ asset('img/breadcrumb.png') }}); background-position: center center; background-repeat: no-repeat; background-size: cover;">
    <div class="container text-center py-5">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <h1 class="display-2 text-white mb-4 wow fadeInDown" data-wow-delay="0.1s">TN Visa - USMCA Professional</h1>
                <p class="text-white fs-5 mb-4 wow fadeInUp" data-wow-delay="0.3s">Fast-track work authorization for qualified Canadian and Mexican professionals under the USMCA trade agreement</p>
                <div class="wow fadeInUp" data-wow-delay="0.5s">
                    <a href="{{ route('contactus') }}" class="btn btn-primary border-secondary rounded-pill text-white py-3 px-5 me-3 mb-3">
                        Schedule Free Consultation <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                    <a href="#tn-overview" class="btn btn-light border-secondary rounded-pill py-3 px-5 mb-3">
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
                        <i class="fas fa-clock fa-2x text-white"></i>
                    </div>
                    <h3 class="text-primary mb-2">3 Years</h3>
                    <p class="mb-0">Initial Maximum<br>Duration</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                <div class="bg-white rounded p-4 h-100">
                    <div class="d-flex align-items-center justify-content-center bg-success rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-infinity fa-2x text-white"></i>
                    </div>
                    <h3 class="text-success mb-2">Indefinite</h3>
                    <p class="mb-0">Renewable<br>Extensions</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="bg-white rounded p-4 h-100">
                    <div class="d-flex align-items-center justify-content-center bg-info rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-flag fa-2x text-white"></i>
                    </div>
                    <h3 class="text-info mb-2">Canada & Mexico</h3>
                    <p class="mb-0">Eligible Citizens<br>Only</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
                <div class="bg-white rounded p-4 h-100">
                    <div class="d-flex align-items-center justify-content-center bg-secondary rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-users fa-2x text-white"></i>
                    </div>
                    <h3 class="text-secondary mb-2">60+</h3>
                    <p class="mb-0">Designated<br>Professions</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Overview Section -->
<div class="container-fluid py-5" id="tn-overview">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">TN Visa Overview</h2>
                <p class="lead wow fadeInUp" data-wow-delay="0.3s">
                    The TN classification stems from the North American Free Trade Agreement (NAFTA), which has been updated and replaced by the <strong>United States-Mexico-Canada Agreement (USMCA)</strong>. This status provides a simplified pathway for Canadian and Mexican citizens to work in the U.S. in a professional capacity.
                </p>
            </div>
        </div>

        <div class="row g-5 align-items-center">
            <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="position-relative">
                    <img src="{{ asset('img/tn-overview.jpg') }}" class="img-fluid rounded" alt="TN Visa USMCA Professional">
                    <div class="position-absolute top-0 start-0 bg-primary text-white p-4 rounded m-3">
                        <h4 class="mb-0 text-white">No Annual Cap</h4>
                        <p class="mb-0 small">No Lottery System</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                <h3 class="mb-4">Key Features and Benefits</h3>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-primary rounded-circle p-3">
                            <i class="fas fa-infinity text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5 class="mb-2">No Annual Cap</h5>
                        <p class="mb-0">Unlike the H-1B visa, the TN visa is not subject to a numerical lottery</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-primary rounded-circle p-3">
                            <i class="fas fa-fast-forward text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5 class="mb-2">Fast Processing</h5>
                        <p class="mb-0">Canadian citizens can apply directly at a U.S. Port of Entry and receive an instant decision</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-primary rounded-circle p-3">
                            <i class="fas fa-sync-alt text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5 class="mb-2">Unlimited Extensions</h5>
                        <p class="mb-0">TN status can be renewed indefinitely in 3-year increments</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-primary rounded-circle p-3">
                            <i class="fas fa-briefcase text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5 class="mb-2">60+ Professions</h5>
                        <p class="mb-0">Wide range of eligible professional occupations under USMCA</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Important Limitation -->
        <div class="row mt-5">
            <div class="col-lg-10 mx-auto wow fadeInUp" data-wow-delay="0.5s">
                <div class="alert alert-warning">
                    <h5 class="mb-3"><i class="fas fa-exclamation-triangle me-2"></i>Important: Nonimmigrant Intent Required</h5>
                    <p class="mb-0">The TN visa is a <strong>nonimmigrant visa</strong>, meaning you must prove that you do not intend to stay in the U.S. permanently. Pursuing U.S. permanent residency through certain applications may complicate your TN status. However, you can pursue <a href="{{ route('eb1a-visa') }}" class="alert-link">EB1A</a> or <a href="{{ route('eb2-niw') }}" class="alert-link">EB2-NIW</a> while maintaining TN status with proper planning.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Eligibility Requirements Section -->
<div class="container-fluid py-5 bg-light">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">TN Visa Eligibility Requirements</h2>
            </div>
        </div>

        <div class="row g-4">
            <!-- Requirement 1: Citizenship -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="bg-white rounded p-5 h-100">
                    <div class="text-center mb-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-globe-americas fa-2x text-white"></i>
                        </div>
                    </div>
                    <h4 class="text-center mb-3">Citizenship</h4>
                    <p class="text-center mb-0">You must be a citizen of <strong>Canada</strong> or <strong>Mexico</strong>. Permanent residents of either country are not eligible for TN status.</p>
                </div>
            </div>

            <!-- Requirement 2: Prearranged Employment -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.2s">
                <div class="bg-white rounded p-5 h-100">
                    <div class="text-center mb-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-briefcase fa-2x text-white"></i>
                        </div>
                    </div>
                    <h4 class="text-center mb-3">Prearranged Employment</h4>
                    <p class="text-center mb-0">You must have a full-time or part-time job offer from a U.S. employer to perform services at a professional level.</p>
                </div>
            </div>

            <!-- Requirement 3: Qualifying Profession -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="bg-white rounded p-5 h-100">
                    <div class="text-center mb-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-list-alt fa-2x text-white"></i>
                        </div>
                    </div>
                    <h4 class="text-center mb-3">Qualifying Profession</h4>
                    <p class="mb-3">Your job must fall within one of the 60+ designated professions listed in the USMCA, such as:</p>
                    <ul class="mb-0">
                        <li>Accountant</li>
                        <li>Engineer (various specialties)</li>
                        <li>Computer Systems Analyst</li>
                        <li>Management Consultant</li>
                        <li>Teacher (College/University)</li>
                        <li>Registered Nurse</li>
                        <li>Lawyer</li>
                        <li>Pharmacist</li>
                    </ul>
                </div>
            </div>

            <!-- Requirement 4: Education/Credentials -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.4s">
                <div class="bg-white rounded p-5 h-100">
                    <div class="text-center mb-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-graduation-cap fa-2x text-white"></i>
                        </div>
                    </div>
                    <h4 class="text-center mb-3">Education/Credentials</h4>
                    <p class="text-center mb-0">You must possess the qualifications for your profession, typically a <strong>Baccalaureate or Licenciatura Degree</strong>, or a professional license where specified.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Application Process Section -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">Application and Extension Process</h2>
                <p class="lead wow fadeInUp" data-wow-delay="0.3s">
                    The process differs for Canadian and Mexican citizens
                </p>
            </div>
        </div>

        <div class="row g-5">
            <!-- Canadian Citizens -->
            <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="bg-light rounded p-5 h-100">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-flag fa-2x text-white"></i>
                        </div>
                        <h3 class="ms-3 mb-0">Canadian Citizens</h3>
                    </div>

                    <h5 class="mb-3">Streamlined Port of Entry Process</h5>
                    <p class="mb-4">Canadians enjoy a simplified application process that doesn't require pre-approval:</p>

                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Apply directly at U.S. Port of Entry (land border or airport)
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Present required documentation (employment letter, credentials, etc.)
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Receive <strong>immediate decision</strong> from CBP officer
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            No visa stamp required in passport
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Receive I-94 form with TN status annotation
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Mexican Citizens -->
            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                <div class="bg-light rounded p-5 h-100">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-flag fa-2x text-white"></i>
                        </div>
                        <h3 class="ms-3 mb-0">Mexican Citizens</h3>
                    </div>

                    <h5 class="mb-3">Consular Processing Required</h5>
                    <p class="mb-4">Mexican citizens must obtain a visa stamp before traveling to the U.S.:</p>

                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-secondary me-2"></i>
                            Apply for TN visa at U.S. Embassy/Consulate in Mexico
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-secondary me-2"></i>
                            Submit DS-160 application form
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-secondary me-2"></i>
                            Attend visa interview
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-secondary me-2"></i>
                            Receive TN visa stamp in passport
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-secondary me-2"></i>
                            Enter U.S. with approved visa stamp
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Extension Process -->
        <div class="row mt-5">
            <div class="col-lg-10 mx-auto wow fadeInUp" data-wow-delay="0.5s">
                <div class="bg-primary text-white rounded p-5">
                    <h4 class="text-white mb-4"><i class="fas fa-sync-alt me-2"></i>Extension of TN Status</h4>
                    <p class="mb-3">TN status can be extended for up to three years at a time, indefinitely. Two methods available:</p>
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-white mb-3">Method 1: Port of Entry (Canadians)</h6>
                            <p class="mb-0">Canadian citizens can reapply at a Port of Entry with updated documentation</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-white mb-3">Method 2: USCIS Filing (Both)</h6>
                            <p class="mb-0">U.S. employer files Form I-129 petition with USCIS on behalf of the employee (both Canadian and Mexican)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Designated Professions Section -->
<div class="container-fluid py-5 bg-light">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">Common TN-Eligible Professions</h2>
                <p class="lead wow fadeInUp" data-wow-delay="0.3s">
                    Over 60 professional occupations are designated under USMCA
                </p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="bg-white rounded p-4 text-center h-100">
                    <i class="fas fa-calculator fa-3x text-primary mb-3"></i>
                    <h5 class="mb-3">Accounting & Finance</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Accountant</li>
                        <li>• Economist</li>
                        <li>• Financial Analyst</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                <div class="bg-white rounded p-4 text-center h-100">
                    <i class="fas fa-laptop-code fa-3x text-primary mb-3"></i>
                    <h5 class="mb-3">Technology</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Computer Systems Analyst</li>
                        <li>• Software Engineer</li>
                        <li>• Network Administrator</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="bg-white rounded p-4 text-center h-100">
                    <i class="fas fa-cogs fa-3x text-primary mb-3"></i>
                    <h5 class="mb-3">Engineering</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Civil Engineer</li>
                        <li>• Mechanical Engineer</li>
                        <li>• Electrical Engineer</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
                <div class="bg-white rounded p-4 text-center h-100">
                    <i class="fas fa-user-md fa-3x text-primary mb-3"></i>
                    <h5 class="mb-3">Healthcare</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Registered Nurse</li>
                        <li>• Pharmacist</li>
                        <li>• Dentist</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="bg-white rounded p-4 text-center h-100">
                    <i class="fas fa-flask fa-3x text-primary mb-3"></i>
                    <h5 class="mb-3">Science</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Chemist</li>
                        <li>• Biologist</li>
                        <li>• Physicist</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.6s">
                <div class="bg-white rounded p-4 text-center h-100">
                    <i class="fas fa-briefcase fa-3x text-primary mb-3"></i>
                    <h5 class="mb-3">Business</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Management Consultant</li>
                        <li>• Market Research Analyst</li>
                        <li>• Hotel Manager</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                <div class="bg-white rounded p-4 text-center h-100">
                    <i class="fas fa-balance-scale fa-3x text-primary mb-3"></i>
                    <h5 class="mb-3">Legal</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Lawyer (LL.B., J.D., etc.)</li>
                        <li>• Legal Assistant</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.8s">
                <div class="bg-white rounded p-4 text-center h-100">
                    <i class="fas fa-chalkboard-teacher fa-3x text-primary mb-3"></i>
                    <h5 class="mb-3">Education</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• College/University Teacher</li>
                        <li>• Librarian</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-lg-10 mx-auto text-center wow fadeInUp" data-wow-delay="0.9s">
                <p class="mb-0"><small>Note: Each profession has specific minimum qualification requirements. Consult the complete USMCA professional list for detailed requirements.</small></p>
            </div>
        </div>
    </div>
</div>

<!-- TD Dependents Section -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-8 wow fadeInLeft" data-wow-delay="0.1s">
                <h2 class="display-5 mb-4">Dependents (TD Status)</h2>
                <p class="lead mb-4">
                    The spouse and unmarried children under 21 of a principal TN worker are eligible for <strong>Trade Dependent (TD) status</strong>.
                </p>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                    <i class="fas fa-check fa-2x text-white"></i>
                                </div>
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-2">Study Permitted</h5>
                                <p class="mb-0">TD dependents are <strong>permitted to study</strong> in the U.S. without requiring F-1 student status</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                    <i class="fas fa-times fa-2x text-white"></i>
                                </div>
                            </div>
                            <div class="ms-3">
                                <h5 class="mb-2">No Work Authorization</h5>
                                <p class="mb-0">TD status <strong>does NOT permit employment</strong> in the United States</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="bg-light rounded p-4">
                            <h6 class="mb-3"><i class="fas fa-info-circle text-primary me-2"></i>Work Authorization Options for TD Dependents</h6>
                            <p class="mb-0">TD dependents who wish to work must qualify for a separate work-authorized visa such as:</p>
                            <ul class="mb-0 mt-2">
                                <li><a href="{{ route('h1b-visa') }}">H-1B Visa</a> (if they qualify for a specialty occupation)</li>
                                <li><a href="{{ route('o1avisa') }}">O-1A Visa</a> (if they have extraordinary ability)</li>
                                <li><a href="{{ route('l1-visa') }}">L-1 Visa</a> (if transferring within a company)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 text-center wow fadeInRight" data-wow-delay="0.3s">
                <div class="bg-light rounded p-5">
                    <i class="fas fa-users fa-4x text-primary mb-4"></i>
                    <h4 class="mb-4">Need Help with TD Applications?</h4>
                    <a href="{{ route('contactus') }}" class="btn btn-primary rounded-pill py-3 px-5">
                        Get Expert Guidance
                    </a>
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
                <h2 class="display-5 text-white mb-4">Ready to Start Your TN Visa Application?</h2>
                <p class="text-white fs-5 mb-4">
                    Our experts can help determine your eligibility and guide you through the fast-track TN application process. Whether you're Canadian or Mexican, we provide comprehensive support.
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
                                <h5 class="text-white mb-2">Eligibility Assessment</h5>
                                <p class="text-white mb-0">Verify your profession qualifies</p>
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
                                <h5 class="text-white mb-2">Document Preparation</h5>
                                <p class="text-white mb-0">Ensure all paperwork is complete</p>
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
                                <h5 class="text-white mb-2">Interview Preparation</h5>
                                <p class="text-white mb-0">Practice for Port of Entry/Consular interview</p>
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
                                <h5 class="text-white mb-2">Extension Support</h5>
                                <p class="text-white mb-0">Assistance with renewals</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 wow fadeInRight" data-wow-delay="0.3s">
                <div class="bg-white rounded p-5">
                    <h3 class="mb-4 text-center">Get Your Free TN Assessment</h3>
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3" style="width: 100px; height: 100px;">
                            <i class="fas fa-clipboard-check fa-3x text-primary"></i>
                        </div>
                    </div>
                    <ul class="list-unstyled mb-4">
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Verify profession eligibility</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Review credential requirements</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Discuss application strategy</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> Plan for family members (TD)</li>
                    </ul>
                    <a href="{{ route('contactus') }}" class="btn btn-primary btn-lg border-secondary rounded-pill py-3 px-5 w-100 mb-3">
                        Schedule Free Consultation <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                    <p class="text-center text-muted mb-0 small">Fast processing • No cap • Indefinite renewals</p>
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
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">Explore Other Work Visa Options</h2>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="service-item h-100">
                    <div class="service-content p-4">
                        <h4 class="mb-3">H1B Visa</h4>
                        <p class="mb-4">For specialty occupation workers with a bachelor's degree</p>
                        <a href="{{ route('h1b-visa') }}" class="btn btn-primary rounded-pill">Learn More <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item h-100">
                    <div class="service-content p-4">
                        <h4 class="mb-3">L1 Visa</h4>
                        <p class="mb-4">For intracompany transfers (executives, managers, specialized knowledge)</p>
                        <a href="{{ route('l1-visa') }}" class="btn btn-primary rounded-pill">Learn More <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="service-item h-100">
                    <div class="service-content p-4">
                        <h4 class="mb-3">O1A Visa</h4>
                        <p class="mb-4">For individuals with extraordinary ability in their field</p>
                        <a href="{{ route('o1avisa') }}" class="btn btn-primary rounded-pill">Learn More <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- @include('partials.testimonials') --}}

@endsection
