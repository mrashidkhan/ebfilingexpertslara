@extends('layouts.app')

@section('title', 'Contact Us - EB Filing Experts')
@section('keywords', 'contact EB Filing Experts, Dallas immigration attorney, EB visa consultation, green card help')
@section('description', 'Contact EB Filing Experts for professional EB visa consultation. Dallas-based immigration specialists for EB-1A, EB-2 NIW, and employment-based green cards.')

@section('content')

@include('partials.breadcrumb', ['title' => 'Contact Us'])

<!-- Success/Error Messages Section - After Breadcrumb -->
@if(session('success') || session('error') || $errors->any())
<div class="container py-4">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle fa-2x me-3"></i>
                        <div class="flex-grow-1">
                            <h5 class="alert-heading mb-1">Success!</h5>
                            <p class="mb-0">{{ session('success') }}</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-circle fa-2x me-3"></i>
                        <div class="flex-grow-1">
                            <h5 class="alert-heading mb-1">Error!</h5>
                            <p class="mb-0">{{ session('error') }}</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-exclamation-triangle fa-2x me-3 mt-1"></i>
                        <div class="flex-grow-1">
                            <h5 class="alert-heading mb-2">Please fix the following errors:</h5>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
    </div>
</div>
@endif

<!-- Contact Start -->
<div class="container-fluid contact overflow-hidden py-5">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="sub-style">
                    <h5 class="sub-title text-primary pe-3">Get In Touch</h5>
                </div>
                <h1 class="display-5 mb-4">Ready to Start Your Immigration Journey?</h1>
                <p class="mb-5">EB Filing Experts specializes in Employment-Based green cards and work visas. Our Dallas-based team provides strategic guidance for EB-1A, EB-2 NIW, O-1A, and other visa categories. Schedule a consultation to discuss your immigration goals.</p>

                <!-- Company Info -->
                <div class="d-flex border-bottom mb-4 pb-4">
                    <i class="fas fa-building fa-4x text-primary bg-light p-3 rounded"></i>
                    <div class="ps-3">
                        <h5>EB Filing Experts</h5>
                        <p class="mb-0">Dallas-based immigration consulting firm specializing in Employment-Based green cards, EB-1A, EB-2 NIW, EB-5, O-1A, and H-1B visas for professionals seeking U.S. permanent residency.</p>
                    </div>
                </div>

                <div class="row g-3">
                    <!-- Contact Information -->
                    <div class="col-xl-6">
                        <div class="d-flex">
                            <i class="fas fa-phone-alt fa-3x text-primary"></i>
                            <div class="ps-3">
                                <h5 class="mb-3">Contact Details</h5>
                                <div class="mb-3">
                                    <h6 class="mb-0">Phone:</h6>
                                    <a href="tel:+12146796818" class="fs-5 text-primary">+1 (214) 679-6818</a>
                                </div>
                                <div class="mb-3">
                                    <h6 class="mb-0">Email:</h6>
                                    <a href="mailto:info@ebfilingexperts.com" class="fs-5 text-primary">info@ebfilingexperts.com</a>
                                </div>
                                <div class="mb-3">
                                    <h6 class="mb-0">Location:</h6>
                                    <span class="text-muted">Dallas, TX 75234</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Opening Hours -->
                    <div class="col-xl-6">
                        <div class="d-flex">
                            <i class="fas fa-clock fa-3x text-primary"></i>
                            <div class="ps-3">
                                <h5 class="mb-3">Office Hours</h5>
                                <div class="mb-3">
                                    <h6 class="mb-0">Monday - Friday:</h6>
                                    <span class="text-primary">09:00 AM - 06:00 PM CST</span>
                                </div>
                                <div class="mb-3">
                                    <h6 class="mb-0">Saturday:</h6>
                                    <span class="text-primary">By Appointment Only</span>
                                </div>
                                <div class="mb-3">
                                    <h6 class="mb-0">Sunday:</h6>
                                    <span class="text-muted">Closed</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div class="d-flex align-items-center pt-4">
                    <div class="me-4">
                        <div class="bg-light d-flex align-items-center justify-content-center" style="width: 90px; height: 90px; border-radius: 10px;">
                            <i class="fas fa-share fa-3x text-primary"></i>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap">
                        <a class="btn btn-secondary border-secondary me-2 mb-2 p-0 px-3 py-2" href="https://www.facebook.com/ebfilingexperts" target="_blank">
                            <i class="fab fa-facebook-f me-2"></i>Facebook
                        </a>
                        <a class="btn btn-secondary border-secondary mx-2 mb-2 p-0 px-3 py-2" href="https://twitter.com/ebfilingexperts" target="_blank">
                            <i class="fab fa-twitter me-2"></i>Twitter
                        </a>
                        <a class="btn btn-secondary border-secondary mx-2 mb-2 p-0 px-3 py-2" href="https://www.linkedin.com/company/ebfilingexperts" target="_blank">
                            <i class="fab fa-linkedin-in me-2"></i>LinkedIn
                        </a>
                        <a class="btn btn-secondary border-secondary mx-2 mb-2 p-0 px-3 py-2" href="https://www.instagram.com/ebfilingexperts" target="_blank">
                            <i class="fab fa-instagram me-2"></i>Instagram
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                <div class="sub-style">
                    <h5 class="sub-title text-primary pe-3">Schedule Consultation</h5>
                </div>
                <h1 class="display-5 mb-4">Send Us a Message</h1>
                <p class="mb-4">Fill out the form below and our immigration specialists will get back to you within 24 hours.</p>

                <form action="{{ route('contactus.submit') }}" method="POST">
                    @csrf
                    <div class="row g-4">
                        <div class="col-lg-12 col-xl-6">
                            <div class="form-floating">
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Your Name" value="{{ old('name') }}" required>
                                <label for="name">Your Name *</label>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-12 col-xl-6">
                            <div class="form-floating">
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Your Email" value="{{ old('email') }}" required>
                                <label for="email">Your Email *</label>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-12 col-xl-6">
                            <div class="form-floating">
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" placeholder="Phone" value="{{ old('phone') }}">
                                <label for="phone">Your Phone</label>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-12 col-xl-6">
                            <div class="form-floating">
                                <select class="form-select @error('visa_type') is-invalid @enderror" id="visa_type" name="visa_type">
                                    <option value="">Select Visa Type</option>
                                    <option value="EB-1A" {{ old('visa_type') == 'EB-1A' ? 'selected' : '' }}>EB-1A Extraordinary Ability</option>
                                    <option value="EB-2 NIW" {{ old('visa_type') == 'EB-2 NIW' ? 'selected' : '' }}>EB-2 NIW (National Interest)</option>
                                    <option value="EB-5" {{ old('visa_type') == 'EB-5' ? 'selected' : '' }}>EB-5 Investor</option>
                                    <option value="O-1A" {{ old('visa_type') == 'O-1A' ? 'selected' : '' }}>O-1A Work Visa</option>
                                    <option value="H-1B" {{ old('visa_type') == 'H-1B' ? 'selected' : '' }}>H-1B Specialty Occupation</option>
                                    <option value="L-1" {{ old('visa_type') == 'L-1' ? 'selected' : '' }}>L-1 Intracompany Transfer</option>
                                    <option value="Other" {{ old('visa_type') == 'Other' ? 'selected' : '' }}>Other / Not Sure</option>
                                </select>
                                <label for="visa_type">Visa Type of Interest</label>
                                @error('visa_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" placeholder="Subject" value="{{ old('subject') }}" required>
                                <label for="subject">Subject *</label>
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control @error('message') is-invalid @enderror" placeholder="Tell us about your immigration goals" id="message" name="message" style="height: 160px" required>{{ old('message') }}</textarea>
                                <label for="message">Your Message *</label>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary w-100 py-3" type="submit">
                                <i class="fas fa-paper-plane me-2"></i>Send Message
                            </button>
                        </div>
                        <div class="col-12">
                            <p class="small text-muted mb-0">* Required fields. We typically respond within 24 hours during business days.</p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->

<!-- Map Section -->
<div class="container-fluid py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-6 mb-3">Visit Our Dallas Office</h2>
            <p class="text-muted">Located in the heart of Dallas, Texas</p>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="ratio ratio-21x9">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3349.8421753087476!2d-96.83826768481494!3d32.92747938092749!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x864c21e5d179d6e9%3A0x7c5e7c5e7c5e7c5e!2s2727%20LBJ%20Fwy%2C%20Dallas%2C%20TX%2075234!5e0!3m2!1sen!2sus!4v1234567890123!5m2!1sen!2sus"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Enhanced Alert Styling */
.alert {
    border-radius: 10px;
    border-left: 5px solid;
}

.alert-success {
    border-left-color: #28a745;
    background-color: #d4edda;
}

.alert-danger {
    border-left-color: #dc3545;
    background-color: #f8d7da;
}

.alert .fa-check-circle,
.alert .fa-exclamation-circle,
.alert .fa-exclamation-triangle {
    opacity: 0.8;
}

/* Auto-hide animation */
@keyframes fadeOut {
    from { opacity: 1; }
    to { opacity: 0; }
}

.alert.auto-hide {
    animation: fadeOut 0.5s ease-in-out 4.5s forwards;
}
</style>

<script>
// Auto-hide success messages after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const successAlert = document.querySelector('.alert-success');
    if (successAlert) {
        successAlert.classList.add('auto-hide');
        setTimeout(function() {
            successAlert.style.display = 'none';
        }, 5000);
    }
});
</script>

@endsection
