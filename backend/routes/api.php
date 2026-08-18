<?php

use App\Http\Controllers\Api\V1\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\V1\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Api\V1\Admin\DashboardController;
use App\Http\Controllers\Api\V1\Admin\DonationController as AdminDonationController;
use App\Http\Controllers\Api\V1\Admin\EventController as AdminEventController;
use App\Http\Controllers\Api\V1\Admin\GalleryController;
use App\Http\Controllers\Api\V1\Admin\MediaController;
use App\Http\Controllers\Api\V1\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Api\V1\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Api\V1\Admin\NewsletterController as AdminNewsletterController;
use App\Http\Controllers\Api\V1\Admin\PageController as AdminPageController;
use App\Http\Controllers\Api\V1\Admin\PartnerController;
use App\Http\Controllers\Api\V1\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\Api\V1\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Api\V1\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Api\V1\Admin\TeamMemberController;
use App\Http\Controllers\Api\V1\Admin\TestimonialController;
use App\Http\Controllers\Api\V1\Admin\UserController;
use App\Http\Controllers\Api\V1\Admin\VolunteerController;
use App\Http\Controllers\Api\V1\Auth\LoginController;
use App\Http\Controllers\Api\V1\Auth\MeController;
use App\Http\Controllers\Api\V1\Auth\RegisterController;
use App\Http\Controllers\Api\V1\ContactController;
use App\Http\Controllers\Api\V1\DonationController;
use App\Http\Controllers\Api\V1\EventController;
use App\Http\Controllers\Api\V1\EventRegistrationController;
use App\Http\Controllers\Api\V1\GalleryController as PublicGalleryController;
use App\Http\Controllers\Api\V1\HomeController;
use App\Http\Controllers\Api\V1\MenuController;
use App\Http\Controllers\Api\V1\NewsController;
use App\Http\Controllers\Api\V1\NewsletterController;
use App\Http\Controllers\Api\V1\PageController;
use App\Http\Controllers\Api\V1\ProgramController;
use App\Http\Controllers\Api\V1\ServiceController;
use App\Http\Controllers\Api\V1\SettingController;
use App\Http\Controllers\Api\V1\HealthCheckController;
use App\Http\Controllers\Api\V1\VolunteerApplicationController;
use Illuminate\Support\Facades\Route;

Route::get('/up', HealthCheckController::class);

Route::prefix('v1')->group(function () {
    // ---------- Public read ----------
    Route::get('home', HomeController::class);
    Route::get('settings', [SettingController::class, 'index']);
    Route::get('pages/{slug}', [PageController::class, 'show']);
    Route::get('menus', [MenuController::class, 'index']);
    Route::get('menus/{location}', [MenuController::class, 'show']);
    Route::get('programs', [ProgramController::class, 'index']);
    Route::get('programs/{slug}', [ProgramController::class, 'show']);
    Route::get('services', [ServiceController::class, 'index']);
    Route::get('services/{slug}', [ServiceController::class, 'show']);
    Route::get('news/categories', [NewsController::class, 'categories']);
    Route::get('news', [NewsController::class, 'index']);
    Route::get('news/{slug}', [NewsController::class, 'show']);
    Route::get('events', [EventController::class, 'index']);
    Route::get('events/{slug}', [EventController::class, 'show']);
    Route::get('gallery/albums', [PublicGalleryController::class, 'albums']);
    Route::get('gallery/albums/{slug}', [PublicGalleryController::class, 'show']);

    // ---------- Public write ----------
    Route::post('contact', [ContactController::class, 'store']);
    Route::post('newsletter/subscribe', [NewsletterController::class, 'subscribe']);
    Route::post('newsletter/confirm', [NewsletterController::class, 'confirm']);
    Route::post('newsletter/unsubscribe', [NewsletterController::class, 'unsubscribe']);
    Route::post('volunteer-applications', [VolunteerApplicationController::class, 'store']);
    Route::post('donations', [DonationController::class, 'initiate']);
    Route::post('donations/verify', [DonationController::class, 'verify']);
    Route::post('event-registrations', [EventRegistrationController::class, 'store']);

    // ---------- Auth ----------
    Route::post('auth/register', RegisterController::class);
    Route::post('auth/login', LoginController::class)->middleware('throttle:5,1');
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [LoginController::class, 'logout']);
        Route::get('me', [MeController::class, 'index']);
        Route::patch('me', [MeController::class, 'update']);
        Route::get('me/donations', [MeController::class, 'donations']);
        Route::get('me/applications', [MeController::class, 'applications']);
        Route::get('donations/{donation}', [DonationController::class, 'show']);
    });

    // ---------- Admin ----------
    Route::prefix('admin')->middleware('auth:sanctum')->group(function () {
        Route::get('dashboard', DashboardController::class)->middleware('permission:reports.view');

        Route::apiResource('users', UserController::class)->except(['create', 'edit']);

        Route::prefix('programs')->group(function () {
            Route::get('/', [AdminProgramController::class, 'index']);
            Route::post('/', [AdminProgramController::class, 'store']);
            Route::get('{program}', [AdminProgramController::class, 'show']);
            Route::put('{program}', [AdminProgramController::class, 'update']);
            Route::delete('{program}', [AdminProgramController::class, 'destroy']);
            Route::post('{program}/media/cover', [AdminProgramController::class, 'uploadCover']);
            Route::post('{program}/media/brochure', [AdminProgramController::class, 'uploadBrochure']);
            Route::post('{program}/media/gallery', [AdminProgramController::class, 'uploadGallery']);
        });

        Route::prefix('services')->group(function () {
            Route::get('/', [AdminServiceController::class, 'index']);
            Route::post('/', [AdminServiceController::class, 'store']);
            Route::get('{service}', [AdminServiceController::class, 'show']);
            Route::put('{service}', [AdminServiceController::class, 'update']);
            Route::delete('{service}', [AdminServiceController::class, 'destroy']);
        });

        Route::prefix('news')->group(function () {
            Route::get('/', [AdminNewsController::class, 'index']);
            Route::post('/', [AdminNewsController::class, 'store']);
            Route::get('{news}', [AdminNewsController::class, 'show']);
            Route::put('{news}', [AdminNewsController::class, 'update']);
            Route::delete('{news}', [AdminNewsController::class, 'destroy']);
            Route::post('{news}/media/cover', [AdminNewsController::class, 'uploadCover']);
            Route::post('{news}/media/gallery', [AdminNewsController::class, 'uploadGallery']);
        });

        Route::prefix('events')->group(function () {
            Route::get('/', [AdminEventController::class, 'index']);
            Route::post('/', [AdminEventController::class, 'store']);
            Route::get('{event}', [AdminEventController::class, 'show']);
            Route::put('{event}', [AdminEventController::class, 'update']);
            Route::delete('{event}', [AdminEventController::class, 'destroy']);
            Route::post('{event}/media/cover', [AdminEventController::class, 'uploadCover']);
            Route::get('{event}/registrations', [AdminEventController::class, 'registrations']);
        });

        Route::prefix('pages')->group(function () {
            Route::get('/', [AdminPageController::class, 'index']);
            Route::post('/', [AdminPageController::class, 'store']);
            Route::get('{page}', [AdminPageController::class, 'show']);
            Route::put('{page}', [AdminPageController::class, 'update']);
            Route::delete('{page}', [AdminPageController::class, 'destroy']);
            Route::post('{page}/media/hero', [AdminPageController::class, 'uploadHero']);
        });

        Route::apiResource('categories', AdminCategoryController::class)->except(['create', 'edit']);

        Route::prefix('menus')->group(function () {
            Route::get('/', [AdminMenuController::class, 'index']);
            Route::post('/', [AdminMenuController::class, 'store']);
            Route::get('{menu}', [AdminMenuController::class, 'show']);
            Route::put('{menu}', [AdminMenuController::class, 'update']);
            Route::delete('{menu}', [AdminMenuController::class, 'destroy']);
            Route::post('items', [AdminMenuController::class, 'storeItem']);
            Route::put('items/{item}', [AdminMenuController::class, 'updateItem']);
            Route::delete('items/{item}', [AdminMenuController::class, 'destroyItem']);
        });

        Route::apiResource('testimonials', TestimonialController::class)->except(['create', 'edit']);
        Route::post('testimonials/{testimonial}/media/photo', [TestimonialController::class, 'uploadPhoto']);
        Route::apiResource('partners', PartnerController::class)->except(['create', 'edit']);
        Route::post('partners/{partner}/media/logo', [PartnerController::class, 'uploadLogo']);
        Route::apiResource('team-members', TeamMemberController::class)->except(['create', 'edit']);
        Route::post('team-members/{team_member}/media/photo', [TeamMemberController::class, 'uploadPhoto']);

        Route::prefix('gallery')->group(function () {
            Route::get('albums', [GalleryController::class, 'albums']);
            Route::post('albums', [GalleryController::class, 'storeAlbum']);
            Route::get('albums/{album}', [GalleryController::class, 'showAlbum']);
            Route::put('albums/{album}', [GalleryController::class, 'updateAlbum']);
            Route::delete('albums/{album}', [GalleryController::class, 'destroyAlbum']);
            Route::post('albums/{album}/media/cover', [GalleryController::class, 'uploadCover']);
            Route::get('albums/{album}/media', [GalleryController::class, 'media']);
            Route::post('media', [GalleryController::class, 'storeMedia']);
            Route::put('media/{gallery_media}', [GalleryController::class, 'updateMedia']);
            Route::delete('media/{gallery_media}', [GalleryController::class, 'destroyMedia']);
            Route::post('media/{gallery_media}/file', [GalleryController::class, 'uploadFile']);
        });

        Route::prefix('volunteers')->group(function () {
            Route::get('applications', [VolunteerController::class, 'index']);
            Route::get('applications/{application}', [VolunteerController::class, 'show']);
            Route::put('applications/{application}/review', [VolunteerController::class, 'review']);
            Route::get('active', [VolunteerController::class, 'volunteers']);
            Route::get('export', [VolunteerController::class, 'export']);
        });

        Route::prefix('donations')->group(function () {
            Route::get('/', [AdminDonationController::class, 'index']);
            Route::get('{donation}', [AdminDonationController::class, 'show']);
            Route::put('{donation}/status', [AdminDonationController::class, 'updateStatus']);
            Route::get('export', [AdminDonationController::class, 'export']);
        });

        Route::prefix('contacts')->group(function () {
            Route::get('/', [AdminContactController::class, 'index']);
            Route::get('{contact}', [AdminContactController::class, 'show']);
            Route::put('{contact}', [AdminContactController::class, 'update']);
            Route::get('export', [AdminContactController::class, 'export']);
        });

        Route::prefix('newsletter')->group(function () {
            Route::get('/', [AdminNewsletterController::class, 'index']);
            Route::get('export', [AdminNewsletterController::class, 'export']);
        });

        Route::prefix('settings')->group(function () {
            Route::get('/', [AdminSettingController::class, 'index']);
            Route::put('{setting}', [AdminSettingController::class, 'update']);
            Route::post('bulk', [AdminSettingController::class, 'upsert']);
        });

        Route::post('media', [MediaController::class, 'store']);
    });
});
