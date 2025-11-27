@extends('layouts.app')

@section('title', 'H2A Visa - Temporary Agricultural Worker | EB Filing Experts')
@section('keywords', 'H2A visa, agricultural worker visa, farm worker visa, seasonal agricultural visa')
@section('description', 'Expert guidance for H2A visa applications. Hire foreign nationals for temporary agricultural jobs with no annual cap and streamlined processing.')

@section('content')

<!-- Hero Section -->
<div class="container-fluid bg-breadcrumb py-5" style="background: linear-gradient(rgba(0, 58, 102, 0.9), rgba(0, 58, 102, 0.8)), url({{ asset('img/breadcrumb.png') }}); background-position: center center; background-repeat: no-repeat; background-size: cover;">
    <div class="container text-center py-5">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <h1 class="display-2 text-white mb-4 wow fadeInDown" data-wow-delay="0.1s">H-2A Visa - Temporary Agricultural Worker</h1>
                <p class="text-white fs-5 mb-4 wow fadeInUp" data-wow-delay="0.3s">The H-2A visa allows U.S. agricultural employers to hire foreign nationals for temporary or seasonal agricultural work when American workers are unavailable</p>
                <div class="wow fadeInUp" data-wow-delay="0.5s">
                    <a href="{{ route('contactus') }}" class="btn btn-primary border-secondary rounded-pill text-white py-3 px-5 me-3 mb-3">
                        Schedule Employer Consultation <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                    <a href="#h2a-requirements" class="btn btn-light border-secondary rounded-pill py-3 px-5 mb-3">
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
                    <div class="d-flex align-items-center justify-content-center bg-success rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-infinity fa-2x text-white"></i>
                    </div>
                    <h3 class="text-success mb-2">No Cap</h3>
                    <p class="mb-0">Unlimited Annual<br>Visa Numbers</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                <div class="bg-white rounded p-4 h-100">
                    <div class="d-flex align-items-center justify-content-center bg-primary rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-clock fa-2x text-white"></i>
                    </div>
                    <h3 class="text-primary mb-2">1 Year</h3>
                    <p class="mb-0">Maximum Initial<br>Period</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="bg-white rounded p-4 h-100">
                    <div class="d-flex align-items-center justify-content-center bg-secondary rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-sync-alt fa-2x text-white"></i>
                    </div>
                    <h3 class="text-secondary mb-2">3 Years</h3>
                    <p class="mb-0">Maximum Total<br>with Extensions</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
                <div class="bg-white rounded p-4 h-100">
                    <div class="d-flex align-items-center justify-content-center bg-info rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-seedling fa-2x text-white"></i>
                    </div>
                    <h3 class="text-info mb-2">Agriculture</h3>
                    <p class="mb-0">Seasonal or<br>Temporary Work</p>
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
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">H-2A Visa Overview</h2>
                <p class="lead wow fadeInUp" data-wow-delay="0.3s">
                    The H-2A program enables U.S. agricultural employers to bring foreign nationals to the United States to perform <strong>temporary agricultural labor or services</strong> when there are not enough U.S. workers available and willing to do the work.
                </p>
            </div>
        </div>

        <div class="row g-5 align-items-center">
            <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="position-relative">
                    <img src="{{ asset('img/h2a-overview.jpg') }}" class="img-fluid rounded" alt="H2A Agricultural Workers">
                    <div class="position-absolute top-0 start-0 bg-success text-white p-4 rounded m-3">
                        <h4 class="mb-0 text-white">No Annual Cap</h4>
                        <p class="mb-0 small">Unlimited visas available</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                <h3 class="mb-4">Key Program Features</h3>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-success rounded-circle p-3">
                            <i class="fas fa-infinity text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5 class="mb-2">No Annual Cap</h5>
                        <p class="mb-0">Unlike H-2B, there's no limit on the number of H-2A visas issued annually</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-success rounded-circle p-3">
                            <i class="fas fa-tractor text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5 class="mb-2">Agricultural Work Only</h5>
                        <p class="mb-0">Specifically for temporary or seasonal agricultural labor and services</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-success rounded-circle p-3">
                            <i class="fas fa-home text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5 class="mb-2">Housing Provided</h5>
                        <p class="mb-0">Employers must provide free housing to H-2A workers</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-success rounded-circle p-3">
                            <i class="fas fa-bus text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5 class="mb-2">Transportation Covered</h5>
                        <p class="mb-0">Employer pays for inbound and outbound transportation costs</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- H2A vs H2B Comparison -->
<div class="container-fluid py-5 bg-light">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">H-2A vs H-2B: Key Differences</h2>
                <p class="lead wow fadeInUp" data-wow-delay="0.3s">
                    Understanding the distinction between agricultural and non-agricultural temporary work visas
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-10 mx-auto wow fadeInUp" data-wow-delay="0.3s">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover bg-white">
                        <thead class="table-success">
                            <tr>
                                <th>Feature</th>
                                <th class="text-center">H-2A (Agricultural)</th>
                                <th class="text-center">H-2B (Non-Agricultural)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Annual Cap</strong></td>
                                <td class="text-center"><span class="badge bg-success">No Cap</span></td>
                                <td class="text-center"><span class="badge bg-warning">66,000 Cap</span></td>
                            </tr>
                            <tr>
                                <td><strong>Work Type</strong></td>
                                <td class="text-center">Agricultural labor only</td>
                                <td class="text-center">Non-agricultural labor</td>
                            </tr>
                            <tr>
                                <td><strong>Housing</strong></td>
                                <td class="text-center"><span class="badge bg-success">Provided Free</span></td>
                                <td class="text-center"><span class="badge bg-secondary">Not Required</span></td>
                            </tr>
                            <tr>
                                <td><strong>Transportation</strong></td>
                                <td class="text-center"><span class="badge bg-success">Employer Pays</span></td>
                                <td class="text-center"><span class="badge bg-secondary">Not Required</span></td>
                            </tr>
                            <tr>
                                <td><strong>Meals</strong></td>
                                <td class="text-center">Provided or cooking facilities</td>
                                <td class="text-center">Not required</td>
                            </tr>
                            <tr>
                                <td><strong>Worker Protections</strong></td>
                                <td class="text-center">Enhanced protections</td>
                                <td class="text-center">Standard protections</td>
                            </tr>
                            <tr>
                                <td><strong>Three-Quarter Guarantee</strong></td>
                                <td class="text-center"><span class="badge bg-success">Required</span></td>
                                <td class="text-center"><span class="badge bg-secondary">Not Required</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Requirements Section -->
<div class="container-fluid py-5" id="h2a-requirements">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">H-2A Eligibility Requirements</h2>
            </div>
        </div>

        <div class="row g-5">
            <!-- Employer Requirements -->
            <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="bg-light rounded p-5 h-100">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-building fa-2x text-white"></i>
                        </div>
                        <h3 class="ms-3 mb-0">Employer Requirements</h3>
                    </div>

                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Job must be <strong>agricultural in nature</strong> (field work, farm labor, etc.)
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Need must be <strong>temporary or seasonal</strong> (less than one year)
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Prove <strong>no available U.S. workers</strong> willing and able to do the work
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Pay at least the <strong>Adverse Effect Wage Rate (AEWR)</strong> or prevailing wage
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Provide <strong>free housing</strong> meeting DOL standards
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Cover <strong>inbound and outbound transportation</strong> costs
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Provide <strong>three-quarter guarantee</strong> of work hours
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Supply <strong>tools and equipment</strong> at no cost to workers
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Worker Requirements -->
            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                <div class="bg-light rounded p-5 h-100">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-user-tie fa-2x text-white"></i>
                        </div>
                        <h3 class="ms-3 mb-0">Worker Requirements</h3>
                    </div>

                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-primary me-2"></i>
                            Must be a national of an <strong>eligible country</strong> (most countries qualify)
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-primary me-2"></i>
                            Have a job offer from a U.S. agricultural employer
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-primary me-2"></i>
                            Able to perform the <strong>agricultural labor or services</strong>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-primary me-2"></i>
                            Intent to <strong>return to home country</strong> after temporary work
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-primary me-2"></i>
                            Valid passport and clean background check
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-primary me-2"></i>
                            No immigration violations or overstays
                        </li>
                    </ul>

                    <div class="bg-white rounded p-3 mt-4">
                        <h6 class="mb-2"><i class="fas fa-info-circle text-primary me-2"></i>Worker Protections:</h6>
                        <ul class="mb-0 small">
                            <li>Workers' compensation coverage</li>
                            <li>Guarantee of 75% of work hours</li>
                            <li>Free housing and meals/cooking facilities</li>
                            <li>Free transportation to/from worksite</li>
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
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">H-2A Application Process</h2>
                <p class="lead wow fadeInUp" data-wow-delay="0.3s">
                    A streamlined process for agricultural employers
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-10 mx-auto">
                <!-- Step 1 -->
                <div class="row mb-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="col-md-2 text-center">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <h3 class="mb-0">1</h3>
                        </div>
                    </div>
                    <div class="col-md-10">
                        <div class="bg-white rounded p-4">
                            <h4 class="mb-3">Temporary Labor Certification (DOL)</h4>
                            <p class="mb-2">File <strong>Form ETA-9142A</strong> with the Department of Labor at least <strong>75 days before</strong> workers are needed:</p>
                            <ul class="mb-0">
                                <li>Submit application to State Workforce Agency (SWA)</li>
                                <li>Conduct U.S. worker recruitment</li>
                                <li>Post job order for minimum recruitment period</li>
                                <li>DOL reviews and certifies the application</li>
                            </ul>
                            <div class="mt-3">
                                <span class="badge bg-secondary">Timeline: File 75+ days before need date</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="row mb-4 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="col-md-2 text-center">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <h3 class="mb-0">2</h3>
                        </div>
                    </div>
                    <div class="col-md-10">
                        <div class="bg-white rounded p-4">
                            <h4 class="mb-3">USCIS Petition (Form I-129)</h4>
                            <p class="mb-2">Once Labor Certification is approved, file <strong>Form I-129</strong> with USCIS:</p>
                            <ul class="mb-0">
                                <li>Include approved Labor Certification</li>
                                <li>Submit within validity period of certification</li>
                                <li>Can request premium processing for faster decision</li>
                                <li>Pay required filing fees</li>
                            </ul>
                            <div class="mt-3">
                                <span class="badge bg-warning">Regular Processing: 2-4 months</span>
                                <span class="badge bg-success ms-2">Premium: 15 days</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="row mb-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="col-md-2 text-center">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <h3 class="mb-0">3</h3>
                        </div>
                    </div>
                    <div class="col-md-10">
                        <div class="bg-white rounded p-4">
                            <h4 class="mb-3">Consular Processing</h4>
                            <p class="mb-2">After petition approval, workers apply for H-2A visa:</p>
                            <ul class="mb-0">
                                <li>Complete Form DS-160 online</li>
                                <li>Schedule visa interview at U.S. Embassy/Consulate</li>
                                <li>Attend interview with required documents</li>
                                <li>Receive H-2A visa stamp in passport</li>
                                <li>Travel to U.S. to begin agricultural work</li>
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
                            <h4 class="mb-3">Arrival and Work Authorization</h4>
                            <p class="mb-0">Workers enter the U.S. with H-2A visa and can begin work immediately for the petitioning employer. H-2A status is valid for the period specified in the petition, up to 1 year initially, with possible extensions up to 3 years total.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Important Note -->
        <div class="row mt-5">
            <div class="col-lg-10 mx-auto wow fadeInUp" data-wow-delay="0.5s">
                <div class="alert alert-success">
                    <h5 class="mb-3"><i class="fas fa-check-circle me-2"></i>Advantage: No Annual Cap!</h5>
                    <p class="mb-0">Unlike the H-2B program, H-2A has <strong>no annual numerical cap</strong>. Employers can petition for as many workers as needed, provided they meet all program requirements and obtain DOL certification.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Common Agricultural Jobs Section -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">Common H-2A Agricultural Occupations</h2>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="bg-light rounded p-4 text-center h-100">
                    <i class="fas fa-apple-alt fa-3x text-success mb-3"></i>
                    <h5 class="mb-3">Fruit & Vegetable</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Fruit pickers</li>
                        <li>• Vegetable harvesters</li>
                        <li>• Pruning workers</li>
                        <li>• Sorting/packing staff</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                <div class="bg-light rounded p-4 text-center h-100">
                    <i class="fas fa-tractor fa-3x text-success mb-3"></i>
                    <h5 class="mb-3">Farm Operations</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Tractor operators</li>
                        <li>• Equipment operators</li>
                        <li>• Farm laborers</li>
                        <li>• General farmhands</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="bg-light rounded p-4 text-center h-100">
                    <i class="fas fa-horse fa-3x text-success mb-3"></i>
                    <h5 class="mb-3">Livestock</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Dairy farm workers</li>
                        <li>• Ranch hands</li>
                        <li>• Poultry workers</li>
                        <li>• Animal caretakers</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
                <div class="bg-light rounded p-4 text-center h-100">
                    <i class="fas fa-cut fa-3x text-success mb-3"></i>
                    <h5 class="mb-3">Specialized Tasks</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Irrigation workers</li>
                        <li>• Greenhouse workers</li>
                        <li>• Nursery workers</li>
                        <li>• Forestry workers</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="bg-light rounded p-4 text-center h-100">
                    <i class="fas fa-wine-bottle fa-3x text-success mb-3"></i>
                    <h5 class="mb-3">Specialty Crops</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Vineyard workers</li>
                        <li>• Tobacco workers</li>
                        <li>• Christmas tree cutters</li>
                        <li>• Specialty harvesters</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.6s">
                <div class="bg-light rounded p-4 text-center h-100">
                    <i class="fas fa-seedling fa-3x text-success mb-3"></i>
                    <h5 class="mb-3">Planting & Growing</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Planters</li>
                        <li>• Cultivators</li>
                        <li>• Weeders</li>
                        <li>• Field preparation</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                <div class="bg-light rounded p-4 text-center h-100">
                    <i class="fas fa-box fa-3x text-success mb-3"></i>
                    <h5 class="mb-3">Post-Harvest</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Packing house workers</li>
                        <li>• Sorting staff</li>
                        <li>• Grading workers</li>
                        <li>• Loading/unloading</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.8s">
                <div class="bg-light rounded p-4 text-center h-100">
                    <i class="fas fa-warehouse fa-3x text-success mb-3"></i>
                    <h5 class="mb-3">Support Operations</h5>
                    <ul class="list-unstyled text-start small">
                        <li>• Storage workers</li>
                        <li>• Equipment maintenance</li>
                        <li>• Supply handlers</li>
                        <li>• Field supervisors</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Employer Obligations Section -->
<div class="container-fluid py-5 bg-light">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h2 class="display-5 mb-4 wow fadeInUp" data-wow-delay="0.1s">Employer Obligations Under H-2A</h2>
                <p class="lead wow fadeInUp" data-wow-delay="0.3s">
                    The H-2A program requires employers to meet specific obligations to protect both U.S. and foreign workers
                </p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Housing -->
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                <div class="bg-white rounded p-4 h-100">
                    <div class="text-center mb-3">
                        <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <i class="fas fa-home fa-2x text-white"></i>
                        </div>
                    </div>
                    <h5 class="text-center mb-3">Housing Requirements</h5>
                    <ul class="small mb-0">
                        <li>Provide free housing meeting DOL/OSHA standards</li>
                        <li>Housing must pass inspections</li>
                        <li>Include cooking facilities or meals</li>
                        <li>Adequate beds and bedding</li>
                        <li>Proper sanitation facilities</li>
                    </ul>
                </div>
            </div>

            <!-- Transportation -->
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.2s">
                <div class="bg-white rounded p-4 h-100">
                    <div class="text-center mb-3">
                        <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <i class="fas fa-bus fa-2x text-white"></i>
                        </div>
                    </div>
                    <h5 class="text-center mb-3">Transportation</h5>
                    <ul class="small mb-0">
                        <li>Pay for inbound transportation to U.S.</li>
                        <li>Pay for outbound transportation home</li>
                        <li>Daily transportation to worksite</li>
                        <li>Transportation costs reimbursed</li>
                        <li>Or provide housing at worksite</li>
                    </ul>
                </div>
            </div>

            <!-- Wages & Benefits -->
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                <div class="bg-white rounded p-4 h-100">
                    <div class="text-center mb-3">
                        <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <i class="fas fa-dollar-sign fa-2x text-white"></i>
                        </div>
                    </div>
                    <h5 class="text-center mb-3">Wages & Benefits</h5>
                    <ul class="small mb-0">
                        <li>Pay AEWR or prevailing wage (higher)</li>
                        <li>Guarantee 75% of work hours</li>
                        <li>Pay for tools and equipment</li>
                        <li>Workers' compensation insurance</li>
                        <li>Accurate time and payroll records</li>
                    </ul>
                </div>
            </div>

            <!-- U.S. Worker Protection -->
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.4s">
                <div class="bg-white rounded p-4 h-100">
                    <div class="text-center mb-3">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <i class="fas fa-shield-alt fa-2x text-white"></i>
                        </div>
                    </div>
                    <h5 class="text-center mb-3">U.S. Worker Protections</h5>
                    <ul class="small mb-0">
                        <li>Cannot displace U.S. workers</li>
                        <li>Offer same terms to U.S. workers</li>
                        <li>Conduct positive recruitment</li>
                        <li>Cannot prefer H-2A over U.S. workers</li>
                        <li>Must hire qualified U.S. applicants</li>
                    </ul>
                </div>
            </div>

            <!-- Recordkeeping -->
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                <div class="bg-white rounded p-4 h-100">
                    <div class="text-center mb-3">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <i class="fas fa-file-alt fa-2x text-white"></i>
                        </div>
                    </div>
                    <h5 class="text-center mb-3">Recordkeeping</h5>
                    <ul class="small mb-0">
                        <li>Maintain accurate payroll records</li>
                        <li>Keep recruitment documentation</li>
                        <li>Retain housing inspection records</li>
                        <li>Document worker hours</li>
                        <li>Available for DOL inspection</li>
                    </ul>
                </div>
            </div>

            <!-- Contract Terms -->
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.6s">
                <div class="bg-white rounded p-4 h-100">
                    <div class="text-center mb-3">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                            <i class="fas fa-handshake fa-2x text-white"></i>
                        </div>
                    </div>
                    <h5 class="text-center mb-3">Contract Terms</h5>
                    <ul class="small mb-0">
                        <li>Provide copy of work contract</li>
                        <li>Contract must be in English</li>
                        <li>Also in language worker understands</li>
                        <li>Specify all terms and conditions</li>
                        <li>Cannot charge recruitment fees</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="container-fluid py-5 bg-success">
    <div class="container py-5">
        <div class="row text-center">
            <div class="col-lg-10 mx-auto">
                <h2 class="display-5 text-white mb-4 wow fadeInUp" data-wow-delay="0.1s">Ready to Secure Agricultural Workers for Your Farm?</h2>
                <p class="text-white fs-5 mb-4 wow fadeInUp" data-wow-delay="0.3s">
                    The H-2A program offers <strong>unlimited visa numbers</strong> for qualified agricultural employers. Start planning your seasonal workforce today with expert guidance through every step of the process.
                </p>
                <div class="wow fadeInUp" data-wow-delay="0.5s">
                    <a href="{{ route('contactus') }}" class="btn btn-light btn-lg border-secondary rounded-pill py-3 px-5">
                        Schedule Your H-2A Consultation <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>

                <div class="row mt-5 g-4">
                    <div class="col-md-4">
                        <div class="bg-white bg-opacity-25 rounded p-3">
                            <i class="fas fa-check-circle fa-2x mb-2"></i>
                            <p class="text-white mb-0"><strong>No Annual Cap</strong></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="bg-white bg-opacity-25 rounded p-3">
                            <i class="fas fa-clock fa-2x mb-2"></i>
                            <p class="text-white mb-0"><strong>Streamlined Process</strong></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="bg-white bg-opacity-25 rounded p-3">
                            <i class="fas fa-users fa-2x mb-2"></i>
                            <p class="text-white mb-0"><strong>Reliable Workforce</strong></p>
                        </div>
                    </div>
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
                        <h4 class="mb-3">H-2B Visa</h4>
                        <p class="mb-4">For temporary non-agricultural workers in hospitality, construction, and more</p>
                        <a href="{{ route('h2b-visa') }}" class="btn btn-primary rounded-pill">Learn More <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                <div class="service-item h-100">
                    <div class="service-content p-4">
                        <h4 class="mb-3">H-1B Visa</h4>
                        <p class="mb-4">For specialty occupation workers requiring a bachelor's degree</p>
                        <a href="{{ route('h1b-visa') }}" class="btn btn-primary rounded-pill">Learn More <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                <div class="service-item h-100">
                    <div class="service-content p-4">
                        <h4 class="mb-3">L-1 Visa</h4>
                        <p class="mb-4">For intracompany transfers of executives and specialized knowledge workers</p>
                        <a href="{{ route('l1-visa') }}" class="btn btn-primary rounded-pill">Learn More <i class="fas fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection
