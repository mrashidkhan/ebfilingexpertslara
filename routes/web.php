<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\VisaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// About
Route::get('/about', [AboutController::class, 'index'])->name('about');


// Services
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/services/{id}', [ServiceController::class, 'show'])->name('services.show');

// Offices
Route::get('/offices', [OfficeController::class, 'index'])->name('offices');

// Testimonials
Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials');

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Main Services (EB1A, O1A, EB2-NIW)
Route::get('/eb1a-visa', [VisaController::class, 'eb1aVisa'])->name('eb1a-visa');
Route::get('/o1a-visa', [VisaController::class, 'o1avisa'])->name('o1a-visa');
Route::get('/eb2-niw', [VisaController::class, 'eb2niw'])->name('eb2niw-visa');

// Work Visas Category
Route::prefix('work-visas')->group(function () {
    Route::get('/', [VisaController::class, 'workVisas'])->name('work-visas');
    Route::get('/h1b', [VisaController::class, 'h1bVisa'])->name('h1b-visa');
    Route::get('/l1', [VisaController::class, 'l1Visa'])->name('l1-visa');
    Route::get('/tn', [VisaController::class, 'tnVisa'])->name('tn-visa');
    Route::get('/h2a', [VisaController::class, 'h2aVisa'])->name('h2a-visa');
    Route::get('/h2b', [VisaController::class, 'h2bVisa'])->name('h2b-visa');
    Route::get('/e3', [VisaController::class, 'e3Visa'])->name('e3-visa');
});

// Student Visas Category
Route::prefix('student-visas')->group(function () {
    Route::get('/', [VisaController::class, 'studentVisas'])->name('student-visas');
    Route::get('/f1', [VisaController::class, 'f1Visa'])->name('f1-visa');
    Route::get('/m1', [VisaController::class, 'm1Visa'])->name('m1-visa');
    Route::get('/j1', [VisaController::class, 'j1Visa'])->name('j1-visa');
});

// Business & Investor Visas Category
Route::prefix('business-investor-visas')->group(function () {
    Route::get('/', [VisaController::class, 'businessInvestorVisas'])->name('business-investor-visas');
    Route::get('/e2', [VisaController::class, 'e2Visa'])->name('e2-visa');
    Route::get('/e1', [VisaController::class, 'e1Visa'])->name('e1-visa');
    Route::get('/eb5', [VisaController::class, 'eb5Visa'])->name('eb5-visa');
});

// Family-Based Visas Category
Route::prefix('family-visas')->group(function () {
    Route::get('/', [VisaController::class, 'familyVisas'])->name('family-visas');
    Route::get('/k1', [VisaController::class, 'k1Visa'])->name('k1-visa');
    Route::get('/k3', [VisaController::class, 'k3Visa'])->name('k3-visa');
    Route::get('/cr1-ir1', [VisaController::class, 'cr1Ir1Visa'])->name('cr1-ir1-visa');
    Route::get('/ir5', [VisaController::class, 'ir5Visa'])->name('ir5-visa');
});

// Tourist & Visitor Visas Category
Route::prefix('tourist-visitor-visas')->group(function () {
    Route::get('/', [VisaController::class, 'touristVisitorVisas'])->name('tourist-visitor-visas');
    Route::get('/b1-b2', [VisaController::class, 'b1B2Visa'])->name('b1-b2-visa');
    Route::get('/b1', [VisaController::class, 'b1Visa'])->name('b1-visa');
    Route::get('/b2', [VisaController::class, 'b2Visa'])->name('b2-visa');
});

// Special Category Visas
Route::prefix('special-visas')->group(function () {
    Route::get('/', [VisaController::class, 'specialVisas'])->name('special-visas');
    Route::get('/p1', [VisaController::class, 'p1Visa'])->name('p1-visa');
    Route::get('/r1', [VisaController::class, 'r1Visa'])->name('r1-visa');
    Route::get('/i', [VisaController::class, 'iVisa'])->name('i-visa');
    Route::get('/u', [VisaController::class, 'uVisa'])->name('u-visa');
});

// About Us Pages
Route::get('/our-story', [HomeController::class, 'ourStory'])->name('our-story');
Route::get('/why-choose-us', [HomeController::class, 'whyChooseUs'])->name('why-choose-us');
Route::get('/leadership-team', [HomeController::class, 'leadershipTeam'])->name('leadership-team');

// Resources
Route::get('/blog', [HomeController::class, 'blog'])->name('blog');
Route::get('/faqs', [HomeController::class, 'faqs'])->name('faqs');

// Testimonials
Route::get('/reviews', [HomeController::class, 'reviews'])->name('reviews');

// Contact Us
Route::get('/contact-us', [HomeController::class, 'contactUs'])->name('contactus');
Route::post('/contact-us', [HomeController::class, 'contactSubmit'])->name('contactus.submit');


