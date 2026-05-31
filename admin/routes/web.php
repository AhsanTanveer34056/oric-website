<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PublicationController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\ResearchProjectController;
use App\Http\Controllers\Admin\ContactSubmissionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SuccessStoryController;
use App\Http\Controllers\Admin\FundingOpportunityController;
use App\Http\Controllers\Admin\NewsAnnouncementController;
use App\Http\Controllers\Admin\NewsletterController;
use App\Http\Controllers\Admin\PasswordResetController;
use App\Http\Controllers\Admin\PatentController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\PolicyController;
use App\Http\Controllers\Admin\DownloadController;
use App\Http\Controllers\Admin\StartupController;
use App\Http\Controllers\Admin\ResearchCenterController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\SiteSettingController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Password Reset Routes
Route::get('/password/forgot', [PasswordResetController::class, 'showForgotForm'])->name('admin.password.forgot');
Route::post('/password/forgot', [PasswordResetController::class, 'sendResetLink'])->name('admin.password.send');
Route::get('/password/reset/{token}', [PasswordResetController::class, 'showResetForm'])->name('admin.password.reset');
Route::post('/password/reset', [PasswordResetController::class, 'reset'])->name('admin.password.update');

// All authenticated routes
Route::middleware(['auth'])->group(function () {

    // Dashboard — any authenticated user
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Read-only views — any authenticated user
    Route::get('/contacts',          [ContactSubmissionController::class, 'index'])->name('admin.contacts.index');
    Route::get('/contacts/{contact}',[ContactSubmissionController::class, 'show'])->name('admin.contacts.show');
    Route::get('/newsletter',        [NewsletterController::class, 'index'])->name('admin.newsletter.index');
    Route::get('/newsletter/export', [NewsletterController::class, 'export'])->name('admin.newsletter.export');

    // Write operations — director and super_admin only
    Route::middleware(['role:super_admin,director'])->group(function () {

        // Publications
        Route::resource('publications', PublicationController::class, ['as' => 'admin']);

        // Events
        Route::resource('events', EventController::class, ['as' => 'admin']);

        // Research Projects
        Route::resource('projects', ResearchProjectController::class, ['as' => 'admin']);

        // Contact Submissions (respond + delete are write ops)
        Route::post('/contacts/{contact}/respond', [ContactSubmissionController::class, 'respond'])->name('admin.contacts.respond');
        Route::delete('/contacts/{contact}',        [ContactSubmissionController::class, 'destroy'])->name('admin.contacts.destroy');

        // Success Stories
        Route::resource('success-stories', SuccessStoryController::class, ['as' => 'admin']);

        // Funding Opportunities
        Route::resource('funding', FundingOpportunityController::class, ['as' => 'admin'])
            ->parameters(['funding' => 'funding']);

        // Patents & IP
        Route::resource('patents', PatentController::class, ['as' => 'admin']);

        // News & Announcements
        Route::resource('news', NewsAnnouncementController::class, ['as' => 'admin'])
            ->parameters(['news' => 'news']);

        // Policies & Guidelines
        Route::resource('policies', PolicyController::class, ['as' => 'admin']);

        // Downloads & Resources
        Route::resource('downloads', DownloadController::class, ['as' => 'admin']);

        // Startups & Incubation
        Route::resource('startups', StartupController::class, ['as' => 'admin']);

        // Research Centers
        Route::resource('research-centers', ResearchCenterController::class, ['as' => 'admin']);

        // Team Members
        Route::resource('team-members', TeamMemberController::class, ['as' => 'admin']);

        // Site Settings
        Route::get('/settings', [SiteSettingController::class, 'index'])->name('admin.settings.index');
        Route::put('/settings', [SiteSettingController::class, 'update'])->name('admin.settings.update');

        // Newsletter write ops
        Route::delete('/newsletter/{subscriber}',         [NewsletterController::class, 'destroy'])->name('admin.newsletter.destroy');
        Route::patch('/newsletter/{subscriber}/toggle',   [NewsletterController::class, 'toggleStatus'])->name('admin.newsletter.toggle');
    });

    // Super-admin only
    Route::middleware(['role:super_admin'])->group(function () {
        Route::resource('users', UserController::class, ['as' => 'admin']);
        Route::get('/activity',                        [ActivityLogController::class, 'index'])->name('admin.activity.index');
        Route::delete('/activity/{activityLog}',       [ActivityLogController::class, 'destroy'])->name('admin.activity.destroy');
        Route::delete('/activity',                     [ActivityLogController::class, 'clear'])->name('admin.activity.clear');
    });
});

// Default redirect
Route::get('/', function () {
    return redirect()->route('admin.login');
});