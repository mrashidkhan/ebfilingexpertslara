@extends('layouts.app')

@section('title', 'H2B Visa - Temporary Non-Agricultural Worker | EB Filing Experts')
@section('keywords', 'H2B visa, temporary worker visa, seasonal worker visa, non-agricultural visa')
@section('description', 'Expert guidance for H2B visa applications. Hire foreign nationals for temporary, non-agricultural jobs when qualified U.S. workers are unavailable.')

@section('content')

<!-- Hero Section -->
<div class="container-fluid bg-breadcrumb py-5" style="background: linear-gradient(rgba(0, 58, 102, 0.9), rgba(0, 58, 102, 0.8)), url({{ asset('img/breadcrumb.png') }}); background-position: center center; background-repeat: no-repeat; background-size: cover;">
    <div class="container text-center py-5">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <h1 class="display-2 text-white mb-4 wow fadeInDown" data-wow-delay="0.1s">H-2B Visa - Temporary Non-Agricultural Worker</h1>
                <p class="text-white fs-5 mb-4 wow fadeInUp" data-wow-delay="0.3s">The H-2B visa allows U.S. employers to hire foreign nationals to fill temporary, non-agricultural jobs where insufficient qualified U.S. workers exist</p>
                <div class="wow fadeInUp" data-wow-delay="0.5s">
                    <a href="{{ route('contactus') }}" class="btn btn-primary border-secondary rounded-pill text-white py-3 px-5 me-3 mb-3">
                        Schedule Employer Consultation <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                    <a href="#h2b-requirements" class="btn btn-light border-secondary rounded-pill py-3 px-5 mb-3">
                        View Requirements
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
                    <h3 class="text-primary mb-2">66,000</h3>
                    <p class="mb-0">Statutory Annual Cap<br>(Often Supplemented)</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                <div class="bg-white rounded p-4 h-100">
                    <div class="d-flex align-items-center justify-content-center bg-secondary rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-clock fa-2x text-white"></i>
                    </div>
                    <h3 class="text-secondary mb-2">1 Year</h3>
                    <p class="mb-0">Initial Maximum<br>Period of Stay</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="bg-white rounded p-4 h-100">
                    <div class="d-flex align-items-center justify-content-center bg-success rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-calendar-check fa-2x text-white"></i>
                    </div>
                    <h3 class="text-success mb-2">3 Years</h3>
                    <p class="mb-0">Maximum Total Stay<br>(with Extensions)</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
                <div class="bg-white rounded p-4 h-100">
                    <div class="d-flex align-items-center justify-content-center bg-info rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-file-alt fa-2x text-white"></i>
                    </div>
                    <h3 class="text-info mb-2">I-129</h3>
                    <p class="mb-0">Required Employer<br>Petition</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Overview Section -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">H-2B Visa Overview</h2>
                <p class="lead wow fadeInUp" data-wow-delay="0.3s">
                    The H-2B program is employer-driven and strictly for <strong>non-agricultural work</strong> that is <strong>temporary in nature</strong>. This visa category enables U.S. businesses to meet their temporary labor needs when qualified American workers are unavailable.
                </p>
            </div>
        </div>

        <div class="row g-5 align-items-center">
            <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="position-relative">
                    <img src="{{ asset('img/h2b-overview.jpg') }}" class="img-fluid rounded" alt="H2B Temporary Workers">
                    <div class="position-absolute bottom-0 start-0 bg-primary text-white p-4 rounded m-3">
                        <h4 class="mb-0 text-white">Plan Ahead</h4>
                        <p class="mb-0 small">Cap fills quickly each year</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                <h3 class="mb-4">Key Program Features</h3>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-primary rounded-circle p-3">
                            <i class="fas fa-briefcase text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5 class="mb-2">Temporary Non-Agricultural Work</h5>
                        <p class="mb-0">For seasonal, peak load, intermittent, or one-time occurrence positions</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-primary rounded-circle p-3">
                            <i class="fas fa-building text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5 class="mb-2">Employer Sponsored</h5>
                        <p class="mb-0">U.S. employer must petition on behalf of the foreign worker</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-primary rounded-circle p-3">
                            <i class="fas fa-search text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5 class="mb-2">Labor Market Test Required</h5>
                        <p class="mb-0">Employer must prove no qualified U.S. workers are available</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-primary rounded-circle p-3">
                            <i class="fas fa-dollar-sign text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5 class="mb-2">Prevailing Wage Protection</h5>
                        <p class="mb-0">Must pay the prevailing wage to protect U.S. workers' wages</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Requirements Section -->
<div class="container-fluid py-5 bg-light" id="h2b-requirements">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">H-2B Eligibility Requirements</h2>
            </div>
        </div>

        <div class="row g-5">
            <!-- Employer Requirements -->
            <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="bg-white rounded p-5 h-100">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-building fa-2x text-white"></i>
                        </div>
                        <h3 class="ms-3 mb-0">Employer Requirements</h3>
                    </div>

                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-primary me-2"></i>
                            Demonstrate the job is <strong>Temporary</strong> (lasting no more than one year)
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-primary me-2"></i>
                            Prove that <strong>no qualified U.S. workers</strong> are able, willing, or available to fill the position
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-primary me-2"></i>
                            Offer a wage that meets or exceeds the <strong>prevailing wage</strong>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-primary me-2"></i>
                            Job must be in a <strong>non-agricultural sector</strong> (e.g., hospitality, construction, landscaping)
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-primary me-2"></i>
                            Obtain approved <strong>Temporary Labor Certification</strong> from Department of Labor
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Worker Requirements -->
            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                <div class="bg-white rounded p-5 h-100">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-user-tie fa-2x text-white"></i>
                        </div>
                        <h3 class="ms-3 mb-0">Worker Requirements</h3>
                    </div>

                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-secondary me-2"></i>
                            Must be a <strong>national of a designated country</strong> (most countries qualify)
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-secondary me-2"></i>
                            Have a job offer from a U.S. employer for <strong>temporary work</strong>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-secondary me-2"></i>
                            Meet the qualifications and requirements for the specific position
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-secondary me-2"></i>
                            Intend to return to home country after temporary work period
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-secondary me-2"></i>
                            Valid passport and ability to obtain H-2B visa stamp
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Four Types of Temporary Need -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">Four Types of Temporary Need</h2>
                <p class="lead wow fadeInUp" data-wow-delay="0.3s">
                    The H-2B program recognizes four categories of temporary labor needs
                </p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Seasonal Need -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="bg-light rounded p-5 h-100">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-sun fa-2x text-white"></i>
                        </div>
                        <h4 class="ms-3 mb-0">Seasonal Need</h4>
                    </div>
                    <p class="mb-3">Work tied to a season of the year by an event or pattern, and recurring annually</p>
                    <div class="bg-white rounded p-3">
                        <h6 class="mb-2">Examples:</h6>
                        <ul class="mb-0 small">
                            <li>Summer resort staff</li>
                            <li>Winter ski resort workers</li>
                            <li>Holiday season retail workers</li>
                            <li>Summer landscaping crews</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Peak Load Need -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.2s">
                <div class="bg-light rounded p-5 h-100">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-chart-line fa-2x text-white"></i>
                        </div>
                        <h4 class="ms-3 mb-0">Peak Load Need</h4>
                    </div>
                    <p class="mb-3">Temporary need to supplement permanent staff due to short-term, seasonal demand</p>
                    <div class="bg-white rounded p-3">
                        <h6 class="mb-2">Examples:</h6>
                        <ul class="mb-0 small">
                            <li>Tourism industry peak seasons</li>
                            <li>Hospitality during conventions</li>
                            <li>Construction project overload</li>
                            <li>Tax season accounting support</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Intermittent Need -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="bg-light rounded p-5 h-100">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-random fa-2x text-white"></i>
                        </div>
                        <h4 class="ms-3 mb-0">Intermittent Need</h4>
                    </div>
                    <p class="mb-3">Employer has not employed permanent workers and needs occasional workers for short periods</p>
                    <div class="bg-white rounded p-3">
                        <h6 class="mb-2">Examples:</h6>
                        <ul class="mb-0 small">
                            <li>Inventory auditors</li>
                            <li>Equipment maintenance specialists</li>
                            <li>Seasonal festival workers</li>
                            <li>Temporary event staff</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- One-Time Occurrence -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.4s">
                <div class="bg-light rounded p-5 h-100">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-info rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-star fa-2x text-white"></i>
                        </div>
                        <h4 class="ms-3 mb-0">One-Time Occurrence</h4>
                    </div>
                    <p class="mb-3">A temporary event of short duration creates a need for temporary workers</p>
                    <div class="bg-white rounded p-3">
                        <h6 class="mb-2">Examples:</h6>
                        <ul class="mb-0 small">
                            <li>One-off construction projects</li>
                            <li>Special event setup/breakdown</li>
                            <li>Corporate reorganization</li>
                            <li>Emergency disaster recovery</li>
                        </ul>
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
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">H-2B Application Process</h2>
                <p class="lead wow fadeInUp" data-wow-delay="0.3s">
                    A multi-step process requiring coordination between employer and worker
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
                            <h4 class="mb-3">Temporary Labor Certification (DOL)</h4>
                            <p class="mb-2">The U.S. employer files <strong>Form ETA-9142B</strong> with the Department of Labor (DOL) to:</p>
                            <ul class="mb-0">
                                <li>Confirm the temporary nature of the need</li>
                                <li>Demonstrate recruitment efforts for U.S. workers</li>
                                <li>Establish prevailing wage determination</li>
                            </ul>
                            <div class="mt-3">
                                <span class="badge bg-secondary">Timeline: 60-75 days before needed</span>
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
                            <h4 class="mb-3">USCIS Petition (Form I-129)</h4>
                            <p class="mb-2">Once Labor Certification is approved, employer files <strong>Form I-129, Petition for a Nonimmigrant Worker</strong> with USCIS:</p>
                            <ul class="mb-0">
                                <li>Include approved Labor Certification</li>
                                <li>Submit supporting documentation</li>
                                <li>Pay filing fees</li>
                                <li>Premium processing may be available</li>
                            </ul>
                            <div class="mt-3">
                                <span class="badge bg-warning">Processing: 2-4 months (regular)</span>
                                <span class="badge bg-success ms-2">Premium: 15 days</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="row wow fadeInUp" data-wow-delay="0.3s">
                    <div class="col-md-2 text-center">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <h3 class="mb-0">3</h3>
                        </div>
                    </div>
                    <div class="col-md-10">
                        <div class="bg-white rounded p-4">
                            <h4 class="mb-3">Consular Processing (DS-160)</h4>
                            <p class="mb-2">After I-129 petition approval (Form I-797), the foreign worker:</p>
                            <ul class="mb-0">
                                <li>Completes online <strong>Form DS-160</strong></li>
                                <li>Schedules visa interview at U.S. Embassy/Consulate</li>
                                <li>Attends interview with required documentation</li>
                                <li>Receives H-2B visa stamp in passport</li>
                                <li>Can then enter the U.S. to begin work</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Important Timing Note -->
        <div class="row mt-5">
            <div class="col-lg-10 mx-auto wow fadeInUp" data-wow-delay="0.4s">
                <div class="alert alert-danger">
                    <h5 class="mb-3"><i class="fas fa-exclamation-triangle me-2"></i>Critical: Plan Ahead for Cap Limitations</h5>
                    <p class="mb-0">The statutory annual cap of <strong>66,000 visas</strong> is consistently met on the very first day (split between two filing periods). Employers must plan months in advance and file as early as possible. Congress occasionally authorizes returning worker exemptions and supplemental cap increases.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Common Industries Section -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">Common H-2B Industries</h2>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="bg-light rounded p-4 text-center h-100">
                    <i class="fas fa-hotel fa-3x text-primary mb-3"></i>
                    <h5 class="mb-3">Hospitality & Tourism</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Hotel staff</li>
                        <li>• Resort workers</li>
                        <li>• Restaurant servers</li>
                        <li>• Housekeeping</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                <div class="bg-light rounded p-4 text-center h-100">
                    <i class="fas fa-tree fa-3x text-primary mb-3"></i>
                    <h5 class="mb-3">Landscaping</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Groundskeepers</li>
                        <li>• Tree trimmers</li>
                        <li>• Garden maintenance</li>
                        <li>• Lawn care</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="bg-light rounded p-4 text-center h-100">
                    <i class="fas fa-hard-hat fa-3x text-primary mb-3"></i>
                    <h5 class="mb-3">Construction</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Carpenters</li>
                        <li>• Laborers</li>
                        <li>• Equipment operators</li>
                        <li>• Concrete workers</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
                <div class="bg-light rounded p-4 text-center h-100">
                    <i class="fas fa-fish fa-3x text-primary mb-3"></i>
                    <h5 class="mb-3">Seafood Processing</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Crab pickers</li>
                        <li>• Fish processors</li>
                        <li>• Oyster shuckers</li>
                        <li>• Plant workers</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="bg-light rounded p-4 text-center h-100">
                    <i class="fas fa-skiing fa-3x text-primary mb-3"></i>
                    <h5 class="mb-3">Recreation</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Ski instructors</li>
                        <li>• Lifeguards</li>
                        <li>• Amusement park staff</li>
                        <li>• Camp counselors</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.6s">
                <div class="bg-light rounded p-4 text-center h-100">
                    <i class="fas fa-truck fa-3x text-primary mb-3"></i>
                    <h5 class="mb-3">Transportation</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Bus drivers</li>
                        <li>• Delivery drivers</li>
                        <li>• Warehouse workers</li>
                        <li>• Moving staff</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                <div class="bg-light rounded p-4 text-center h-100">
                    <i class="fas fa-utensils fa-3x text-primary mb-3"></i>
                    <h5 class="mb-3">Food Service</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Cooks</li>
                        <li>• Kitchen staff</li>
                        <li>• Catering workers</li>
                        <li>• Food prep</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.8s">
                <div class="bg-light rounded p-4 text-center h-100">
                    <i class="fas fa-cogs fa-3x text-primary mb-3"></i>
                    <h5 class="mb-3">Manufacturing</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Assembly line workers</li>
                        <li>• Machine operators</li>
                        <li>• Quality control</li>
                        <li>• Packaging staff</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- H-4 Dependents & Prohibited Activities Section -->
<div class="container-fluid py-5 bg-light">
    <div class="container py-5">
        <div class="row g-5">
            <!-- H-4 Dependents -->
            <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="bg-white rounded p-5 h-100">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-users fa-2x text-white"></i>
                        </div>
                        <h3 class="ms-3 mb-0">Family and Dependents</h3>
                    </div>

                    <p class="mb-4">Spouses and unmarried children under 21 years of age may accompany the principal H-2B worker by applying for an <strong>H-4 nonimmigrant visa</strong>.</p>

                    <div class="bg-light rounded p-3 mb-3">
                        <h6 class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>H-4 Benefits:</h6>
                        <ul class="mb-0">
                            <li>Live in the U.S. with H-2B worker</li>
                            <li>Attend school (K-12 and college)</li>
                            <li>Same period of stay as H-2B principal</li>
                        </ul>
                    </div>

                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Important:</strong> H-4 dependents are generally <strong>not authorized to work</strong> in the United States under this status.
                    </div>
                </div>
            </div>

            <!-- Prohibited Activities -->
            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                <div class="bg-white rounded p-5 h-100">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-danger rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-exclamation-triangle fa-2x text-white"></i>
                        </div>
                        <h3 class="ms-3 mb-0">Prohibited Activities</h3>
                    </div>

                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-times-circle text-danger me-2"></i>
                            <strong>Working for a different employer</strong> than the one named on the approved I-129 petition
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-times-circle text-danger me-2"></i>
                            <strong>Engaging in work that is permanent or long-term</strong> in nature
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-times-circle text-danger me-2"></i>
                            <strong>Remaining in the U.S. beyond authorized period</strong> (maximum of 3 years total)
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-times-circle text-danger me-2"></i>
                            <strong>Using the visa to seek Permanent Residency</strong>, as the H-2B is a nonimmigrant visa
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-times-circle text-danger me-2"></i>
                            <strong>Changing jobs without new petition</strong> approval from USCIS
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="container-fluid py-5 bg-primary">
    <div class="container py-5">
        <div class="row text-center">
            <div class="col-lg-10 mx-auto">
                <h2 class="display-5 text-white mb-4 wow fadeInUp" data-wow-delay="0.1s">Don't Miss the H-2B Filing Window</h2>
                <p class="text-white fs-5 mb-4 wow fadeInUp" data-wow-delay="0.3s">
                    The statutory annual cap of <strong>66,000 visas</strong> is consistently met on the very first day. <strong>Failure to plan months in advance</strong> means losing out on essential temporary labor for your business.
                </p>
                <div class="wow fadeInUp" data-wow-delay="0.5s">
                    <a href="{{ route('contactus') }}" class="btn btn-light btn-lg border-secondary rounded-pill py-3 px-5">
                        Secure Your Consultation to Start Planning <i class="fas fa-arrow-right ms-2"></i>
                    </a>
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
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">Explore Related Work Visa Options</h2>
            </div>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="service-item h-100">
                    <div class="service-content p-4">
                        <h4 class="mb-3">H-2A Visa</h4>
                        <p class="mb-4">For temporary or seasonal agricultural work</p>
                        <a href="{{ route('h2a-visa') }}" class="btn btn-primary rounded-pill">Learn More <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item h-100">
                    <div class="service-content p-4">
                        <h4 class="mb-3">H-1B Visa</h4>
                        <p class="mb-4">For specialized occupation workers requiring a bachelor's degree</p>
                        <a href="{{ route('h1b-visa') }}" class="btn btn-primary rounded-pill">Learn More <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="service-item h-100">
                    <div class="service-content p-4">
                        <h4 class="mb-3">L-1 Visa</h4>
                        <p class="mb-4">For intracompany transfers of executives and managers</p>
                        <a href="{{ route('l1-visa') }}" class="btn btn-primary rounded-pill">Learn More <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- @include('partials.testimonials') --}}

@endsection
