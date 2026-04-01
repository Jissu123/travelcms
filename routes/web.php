<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

// SITE
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PreferenceController;
use App\Http\Controllers\Site\PackageController;
use App\Http\Controllers\Site\DestinationController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\EnquiryController;

// AUTH
use App\Http\Controllers\Auth\AuthController;

// PORTAL
use App\Http\Controllers\Portal\DashboardController;

// ADMIN
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminNavItemController;
use App\Http\Controllers\Admin\AdminPackageController;
use App\Http\Controllers\Admin\AdminDestinationController;
use App\Http\Controllers\Admin\AdminTestimonialController;
use App\Http\Controllers\Admin\AdminHomeSliderController;
use App\Http\Controllers\Admin\AdminWhyChooseController;
use App\Http\Controllers\Admin\EnquiryController as AdminEnquiryController;
use App\Http\Controllers\Admin\AdminPackageDayController;
use App\Http\Controllers\Admin\AdminPackageDaySectionController;
use App\Http\Controllers\Admin\AdminPackageGalleryImageController;
use App\Http\Controllers\Admin\AdminPackageWorkspaceController;
use App\Http\Middleware\AdminMiddleware;


use App\Http\Controllers\Portal\PortalController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\HomeSectionController;
use App\Http\Controllers\Admin\UploadController;

use App\Http\Controllers\Admin\MediaController;


use App\Http\Controllers\Admin\SettingsController;


Route::get('admin/packages/{id}/workspace/gallery', [PackageController::class, 'workspaceGalleryList']);
Route::get('admin/packages/{id}/workspace/days', [PackageController::class, 'workspaceDaysList']);

Route::prefix('admin/packages')->name('admin.packages.')->middleware('admin')->group(function () {

    Route::get('{id}/workspace/gallery', [App\Http\Controllers\Admin\AdminPackageController::class, 'workspaceGalleryList'])
        ->name('workspace.gallery.list');

    Route::get('{id}/workspace/days', [App\Http\Controllers\Admin\AdminPackageController::class, 'workspaceDaysList'])
        ->name('workspace.days.list');

});

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {

    // 🔧 SETTINGS
    Route::get('/settings/site', [SettingsController::class, 'site'])->name('settings.site');

    Route::get('/settings/seo', [SettingsController::class, 'seo'])->name('settings.seo');

    Route::get('/settings/seo/pages', [SettingsController::class, 'seoPages'])->name('settings.seo.pages');

    Route::get('/settings/robots', [SettingsController::class, 'robots'])->name('settings.robots');

});

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {

    Route::get('/settings/home', [HomeSectionController::class, 'index'])
        ->name('settings.home');

});

// Route::prefix('admin')->name('admin.')->group(function () {
    

// });

Route::post('/set-currency', function (\Illuminate\Http\Request $req) {
    session(['currency' => $req->code]);
    return response()->json(['status' => true]);
});


Route::post('/portal/profile/update', [PortalController::class, 'updateProfile'])
    ->name('portal.profile.update')
    ->middleware('auth');
    // ✅ YE MISSING THA (ERROR KA ROOT CAUSE)
    Route::post('/password/update', [PortalController::class, 'updatePassword'])
        ->name('portal.password.update');


Route::middleware('auth')->prefix('portal')->group(function () {

    Route::get('/dashboard', [PortalController::class, 'dashboard'])->name('portal.dashboard');

    Route::get('/profile', [PortalController::class, 'profile'])->name('portal.profile');
    Route::post('/profile/update', [PortalController::class, 'updateProfile'])->name('portal.profile.update');
    Route::post('/password/update', [PortalController::class, 'updatePassword'])->name('portal.password.update');

    Route::get('/travellers', [PortalController::class, 'travellers'])->name('portal.travellers');
    Route::post('/travellers', [PortalController::class, 'storeTraveller'])->name('portal.travellers.store');
    Route::post('/travellers/update/{id}', [PortalController::class, 'updateTraveller'])->name('portal.travellers.update');
    Route::get('/travellers/delete/{id}', [PortalController::class, 'deleteTraveller'])->name('portal.travellers.delete');
    Route::post('/portal/logout', [PortalController::class, 'logout'])->name('portal.logout');
});
/*
|--------------------------------------------------------------------------
| 🔥 PORTAL AUTH (FINAL CLEAN)
|--------------------------------------------------------------------------
*/

Route::prefix('portal')->group(function () {

    // LOGIN
    Route::get('/login', [AuthController::class, 'showLogin'])->name('portal.login');
    Route::post('/login', [AuthController::class, 'login'])->name('portal.login.post');

    // SIGNUP
    // Route::get('/signup', [AuthController::class, 'signup'])->name('portal.signup');
    // Route::post('/signup', [AuthController::class, 'signupPost'])->name('portal.signup.post');
    // Route::get('/portal/signup',[AuthController::class,'showSignup'])->name('portal.signup');
    // Route::post('/portal/signup',[AuthController::class,'signupPost'])->name('portal.signup.post');

    Route::get('/portal/signup', [AuthController::class, 'showSignup'])->name('portal.signup');
    Route::post('/portal/signup', [AuthController::class, 'signupPost'])->name('portal.signup.post');

    // FORGOT PASSWORD
    Route::get('/reminder', [AuthController::class, 'forgot'])->name('portal.forgot');
    Route::post('/reminder', [AuthController::class, 'forgotPost'])->name('portal.forgot.post');

    // RESET PASSWORD
    Route::get('/reset/{token}', [AuthController::class, 'reset'])->name('portal.reset');
    Route::post('/reset', [AuthController::class, 'resetPost'])->name('portal.reset.post');

    Route::get('/portal/reset/{token}', [AuthController::class, 'showResetForm'])->name('portal.reset.form');
    Route::post('/portal/reset/{token}', [AuthController::class, 'resetPassword'])->name('portal.reset.post');

    // EMAIL VERIFY
    Route::get('/activate/{token}', [AuthController::class, 'activate'])->name('portal.activate');
    Route::get('/portal/activate/{token}', [AuthController::class, 'activate']);

    Route::get('/portal/check-email', function () { return view('portal.check-email'); })->name('portal.check.email');

    Route::get('/portal/activate/{token}', [AuthController::class, 'activate'])->name('portal.activate');

    // LOGOUT
    Route::post('/portal/logout', [AuthController::class, 'logout'])->name('portal.logout');

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('auth')
        ->name('portal.dashboard');

    // BOOKING PAGE
    Route::get('/booking', function () {
        return view('portal.booking');
    })->middleware('auth')->name('portal.booking');


});

/*
|--------------------------------------------------------------------------
| SITE ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/flight', 'site.pages.flight')->name('flight');
Route::view('/hotel', 'site.pages.hotel')->name('hotel');
Route::view('/bus', 'site.pages.bus')->name('bus');
Route::view('/offers', 'site.pages.offers')->name('offers');

Route::get('/page/{slug}', [PageController::class, 'show'])->name('page.show');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

Route::get('/set-locale/{locale}', [PreferenceController::class, 'setLocale'])->name('pref.locale');
Route::get('/set-currency/{code}', [PreferenceController::class, 'setCurrency'])->name('pref.currency');

Route::post('/enquiry-submit', [EnquiryController::class, 'store'])->name('site.enquiry.store');

/*
|--------------------------------------------------------------------------
| PACKAGES
|--------------------------------------------------------------------------
*/

Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');

Route::get('/packages/{slug}', [PackageController::class, 'legacyShow'])
    ->name('packages.show.legacy');

/*
|--------------------------------------------------------------------------
| DESTINATIONS
|--------------------------------------------------------------------------
*/

Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');

Route::get('/destinations/{destinationSlug}/{packageSlug}', [PackageController::class, 'show'])
    ->name('packages.show');

Route::get('/destinations/{destinationSlug}/{packageSlug}/gallery', [PackageController::class, 'gallery'])
    ->name('packages.gallery');

Route::get('/destinations/{destinationSlug}/{packageSlug}/payment', [PackageController::class, 'payment'])
    ->name('packages.payment');

Route::post('/destinations/{destinationSlug}/{packageSlug}/payment', [PackageController::class, 'paymentCheckout'])
    ->name('packages.payment.checkout');

Route::post('/destinations/{destinationSlug}/{packageSlug}/enquiry', [PackageController::class, 'storeEnquiry'])
    ->name('packages.enquiry.store');

Route::get('/destinations/{stateSlug}/city/{citySlug}', [DestinationController::class, 'city'])
    ->name('destinations.city');

Route::get('/destinations/{slug}', [DestinationController::class, 'show'])
    ->name('destinations.show');

/*
|--------------------------------------------------------------------------
| ADMIN AUTH
|--------------------------------------------------------------------------
*/


Route::get('/admin/media', [MediaController::class, 'index']);
Route::post('/admin/media/upload', [MediaController::class, 'upload']);
Route::delete('/admin/media/{id}', [MediaController::class, 'destroy']);
Route::post('/upload-image', [UploadController::class, 'upload'])
    ->name('upload.image');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('offers', OfferController::class);

    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');

    // Site Settings
    Route::get('/settings/site', [AdminSettingsController::class, 'site'])->name('settings.site');

    // SEO
    Route::get('/settings/seo', [AdminSeoController::class, 'index'])->name('settings.seo');

    // SEO Pages
    Route::get('/settings/seo/pages', [AdminSeoController::class, 'pages'])->name('settings.seo.pages');

    // Robots
    Route::get('/settings/robots', [AdminRobotsController::class, 'index'])->name('settings.robots');

    Route::post('/settings/site', [AdminSettingsController::class, 'updateSite'])->name('settings.site.update');


});

/*
|--------------------------------------------------------------------------
| ADMIN PROTECTED
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware([AdminMiddleware::class])->group(function () {

    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('nav-items', AdminNavItemController::class)->except(['show']);
    Route::resource('packages', AdminPackageController::class)->except(['show']);
    Route::resource('destinations', AdminDestinationController::class)->except(['show']);
    Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);
    Route::resource('home-sliders', AdminHomeSliderController::class)->except(['show']);
    Route::resource('why-choose', AdminWhyChooseController::class)->except(['show']);

    Route::get('/enquiries', [AdminEnquiryController::class, 'index'])->name('enquiries.index');


});