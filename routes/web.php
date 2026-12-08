<?php

use App\Http\Controllers\SystemController;
use App\Http\Controllers\SearchController;
use App\Services\Settings\AuthHandler;
use Illuminate\Support\Facades\Route;

if (class_exists(AuthHandler::class))
    $login = app()->make('SystemService')->authorize()->global->login_route;

Route::get('/sulogin', [SystemController::class, 'SUlogin'])->name('sulogin');
Route::get($login, [SystemController::class, 'login'])->name('login');

// Locale constraint
$langConstraint = 'en|sv|swe';

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])
    ->middleware([...config('statamic.routes.middleware', ['web']), \App\Http\Middleware\PreventReviewCaching::class]);

Route::get('/search', SearchController::class)
    ->middleware('checklang')
    ->name('search');
Route::get('/{lang}/search', SearchController::class)
    ->where('lang', $langConstraint)
    ->middleware('checklang')
    ->name('search.localized');

Route::view('/notifications', 'notifications.index', ['title' => 'Notifications'])
    ->middleware(['auth', 'checklang', \App\Http\Middleware\PreventReviewCaching::class])->name('notifications');
Route::view('/{lang}/notifications', 'notifications.index', ['title' => 'Notifications'])
    ->where('lang', $langConstraint)
    ->middleware(['auth', 'checklang', \App\Http\Middleware\PreventReviewCaching::class])->name('notifications.localized');

// Language switcher (explicit)
Route::get('/lang/{lang}', [\App\Http\Controllers\LocalizationController::class, 'index'])
    ->where('lang', $langConstraint)
    ->name('language');

/*
|--------------------------------------------------------------------------
| Travel Request
|--------------------------------------------------------------------------
*/
Route::view('/travel-disabled', 'requests.travel.disabled')->name('travel-disabled');
Route::view('/{lang}/travel-disabled', 'requests.travel.disabled')
    ->where('lang', $langConstraint)->name('travel-disabled.localized');

Route::middleware(\App\Http\Middleware\EnsureTravelEnabled::class)->group(function () use ($langConstraint) {
    // Put the non-localized explicit route first
    Route::get('/travel', [\App\Http\Controllers\TravelRequestController::class, 'create'])
        ->name('travel-request-create');

    // Localized version (MUST constrain lang)
    Route::get('/{lang}/travel', [\App\Http\Controllers\TravelRequestController::class, 'create'])
        ->where('lang', $langConstraint);

    Route::get('/travel/statistics', \App\Http\Controllers\TravelStatisticsController::class)
        ->middleware(['auth', 'dsv', 'checklang'])->name('travel-statistics');
    Route::get('/{lang}/travel/statistics', \App\Http\Controllers\TravelStatisticsController::class)
        ->where('lang', $langConstraint)
        ->middleware(['auth', 'dsv', 'checklang'])->name('travel-statistics.localized');

    // Show + submit
    Route::get('/travel/show/{travelRequest}', [\App\Http\Controllers\TravelRequestController::class, 'show'])
        ->name('travel-request-show');

    Route::get('/{lang}/travel/show/{travelRequest}', [\App\Http\Controllers\TravelRequestController::class, 'showLocalized'])
        ->where('lang', $langConstraint);

    Route::post('/travel', [\App\Http\Controllers\TravelRequestController::class, 'submit'])
        ->name('travel-submit');

    Route::match(['get', 'post'], '/travelresume/{tr}', [\App\Http\Controllers\TravelRequestController::class, 'resume'])
        ->name('travel-request-resume');

    Route::match(['get', 'post'], '/{lang}/travelresume/{tr}', [\App\Http\Controllers\TravelRequestController::class, 'resumeLocalized'])
        ->where('lang', $langConstraint);

    /*
    |--------------------------------------------------------------------------
    | Review
    |--------------------------------------------------------------------------
    */
    Route::get('/travel/review/{travelRequest}', [\App\Http\Controllers\ReviewController::class, 'show'])
        ->name('travel-request-review');

    Route::get('/{lang}/travel/review/{travelRequest}', [\App\Http\Controllers\ReviewController::class, 'showLocalized'])
        ->where('lang', $langConstraint);

    Route::post('/review/{travelRequest}', [\App\Http\Controllers\ReviewController::class, 'review'])
        ->name('review');

    Route::post('/fo_review/{travelRequest}', [\App\Http\Controllers\ReviewController::class, 'fo_review'])
        ->name('fo_review');

});

/*
|--------------------------------------------------------------------------
| FO Handler
|--------------------------------------------------------------------------
*/
Route::get('/list', [\App\Http\Controllers\FOController::class, 'list'])
    ->name('request-list')
    ->middleware('checklang');

// Localized list (constrained)
Route::get('/{lang}/list', [\App\Http\Controllers\FOController::class, 'svlist'])
    ->where('lang', $langConstraint)
    ->middleware('checklang')
    ->name('request-list.localized');

Route::get('/show/{id}', [\App\Http\Controllers\FOController::class, 'show'])
    ->middleware('checklang')
    ->name('fo-request-show');

Route::get('/{lang}/show/{id}', [\App\Http\Controllers\FOController::class, 'showLocalized'])
    ->where('lang', $langConstraint)
    ->middleware('checklang');

Route::get('/travel/completed/{tr}/edit', [\App\Http\Controllers\TravelRequestController::class, 'editCompleted'])
    ->middleware(\App\Http\Middleware\EnsureTravelEnabled::class)
    ->name('travel-request-edit-completed');
Route::post('/travel/completed/{tr}', [\App\Http\Controllers\TravelRequestController::class, 'updateCompleted'])
    ->middleware(\App\Http\Middleware\EnsureTravelEnabled::class)
    ->name('travel-request-update-completed');

Route::get('/viewpdf/{id}', [\App\Http\Controllers\FOController::class, 'pdfview'])
    ->middleware(\App\Http\Middleware\EnsureTravelEnabled::class)
    ->name('travel-request-pdfview');

Route::get('/travel/pdf/{id}', [\App\Http\Controllers\FOController::class, 'download'])
    ->middleware(\App\Http\Middleware\EnsureTravelEnabled::class)
    ->name('travel-request-pdf');

Route::get('/settings', [\App\Http\Controllers\FOController::class, 'settings'])
    ->middleware('checklang')
    ->name('settings');

Route::get('/fo/projects', [\App\Http\Controllers\FOController::class, 'projects'])->name('fo.projects');
Route::post('/fo/projects', [\App\Http\Controllers\FOController::class, 'storeProject'])->name('fo.projects.store');
Route::put('/fo/projects/{project}', [\App\Http\Controllers\FOController::class, 'updateProject'])->name('fo.projects.update');
Route::delete('/fo/projects/{project}', [\App\Http\Controllers\FOController::class, 'destroyProject'])->name('fo.projects.destroy');
Route::post('/fo/projects/import', [\App\Http\Controllers\FOController::class, 'importProjects'])->name('fo.projects.import');

Route::post('/fo', [\App\Http\Controllers\FOController::class, 'settings_fo'])
    ->name('fo');

Route::post('/fo_eu', [\App\Http\Controllers\FOController::class, 'settings_fo_eu'])
    ->name('fo_eu');

//Route::get('/assign_fo', [\App\Http\Controllers\AssignFOController::class, 'index'])
//    ->name('assign.fo');

/*
|--------------------------------------------------------------------------
| News list entries
|--------------------------------------------------------------------------
*/

Route::get('/{lang}/newslist/{collection}', [\App\Http\Controllers\NewsListController::class, 'list'])
    ->where('lang', $langConstraint)
    ->name('newslist');

/*
|--------------------------------------------------------------------------
| PP (Project Proposals)
|--------------------------------------------------------------------------
*/
//Project Proposals Home
//Route::get('/', [\App\Http\Controllers\ProposalController::class, 'pp'])->name('pp.home');

Route::prefix('projectproposals')
    ->name('pp.')
    ->middleware(['pp.title'])
    ->group(function () {
    // Alias: /projectproposals -> same as slug handler
    Route::get('/', [\App\Http\Controllers\ProposalHomeController::class, 'pp'])
        ->name('index');
    // Create + submit
    Route::get('new', [\App\Http\Controllers\ProposalController::class, 'create'])->name('create');
    Route::post('submit', [\App\Http\Controllers\ProposalController::class, 'submit'])->name('submit');

    // Public / direct access by slug
    Route::get('{slug}', [\App\Http\Controllers\ProposalHomeController::class, 'pp'])
        ->where('slug', '[A-Za-z0-9\-]+')
        ->name('show');

    // Proposal lifecycle (prefer route model binding: {proposal})
    Route::get('complete/{proposal}', [\App\Http\Controllers\ProposalController::class, 'pp_complete'])->name('complete');
    Route::get('continue/{proposal}', [\App\Http\Controllers\ProposalController::class, 'pp_continue'])->name('continue');
    Route::get('edit/{proposal}', [\App\Http\Controllers\ProposalController::class, 'pp_edit'])->name('edit');
    Route::get('resume/{proposal}', [\App\Http\Controllers\ProposalController::class, 'pp_resume'])->name('resume');

    // Upload area
    Route::get('upload/{proposal}', [\App\Http\Controllers\ProposalController::class, 'upload'])->name('upload');

    // Decision endpoint
    Route::post('decision', [\App\Http\Controllers\ProposalController::class, 'decision'])->name('decision');

    // Status pages
    Route::get('sent/{proposal}', [\App\Http\Controllers\ProposalReportController::class, 'pp_sent'])->name('sent');
    Route::get('granted/{proposal}', [\App\Http\Controllers\ProposalReportController::class, 'pp_granted'])->name('granted');
    Route::get('rejected/{proposal}', [\App\Http\Controllers\ProposalReportController::class, 'pp_rejected'])->name('rejected');

    // Reviews
    Route::prefix('review')->name('review.')->group(function () {
        Route::get('view/{proposal}', [\App\Http\Controllers\ReviewController::class, 'pp_view'])->name('view');
        Route::get('{proposal}', [\App\Http\Controllers\ReviewController::class, 'pp_review'])->name('show');
    });

    // Stats
    Route::prefix('stats')->name('stats.')->group(function () {
        Route::get('committed', [\App\Http\Controllers\StatsController::class, 'preapproved'])->name('committed');
        Route::get('approved', [\App\Http\Controllers\StatsController::class, 'approved'])->name('approved');
        Route::get('comparison', [\App\Http\Controllers\StatsController::class, 'comparison'])->name('comparison');
        Route::get('budget', [\App\Http\Controllers\StatsController::class, 'budget'])->name('budget');
        Route::get('recalc', [\App\Http\Controllers\StatsController::class, 'recalcBudget'])->name('recalc');
    });
});

/*
|--------------------------------------------------------------------------
| Downloads / docs
|--------------------------------------------------------------------------
*/
Route::get('budget/{type}', [\App\Http\Controllers\ProposalDownloadController::class, 'budget'])
    ->whereIn('type', ['eng','swe','eu','mcn']) // allowed types
    ->name('budget.template');

Route::get('manual', [\App\Http\Controllers\ProposalDownloadController::class, 'usermanual'])->name('usermanual');

/*
|--------------------------------------------------------------------------
| Vice settings
|--------------------------------------------------------------------------
*/
Route::prefix('vice-settings')
    ->name('vice_settings.')
    ->controller(\App\Http\Controllers\ViceController::class)
    ->group(function () {
        // Show the settings page
        Route::get('/', 'settings')->name('index');
        // Handle "oh" submission
        Route::post('oh', 'oh')->name('oh');
        // Handle "form" submission
        Route::post('form', 'form')->name('form');
        // Handle "registrator" submission
        Route::post('registrator', 'registrator')->name('registrator');
        Route::post('unit-heads', 'updateUnitHeads')->name('unit_heads');
    });
/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\AdminController::class, 'pp'])->name('pp.index');

    Route::post('pp/{proposal}/end-workflow', [\App\Http\Controllers\AdminController::class, 'endProposalWorkflow'])->name('pp.end-workflow');
    Route::post('pp/{proposal}/resume-workflow', [\App\Http\Controllers\AdminController::class, 'resumeProposalWorkflow'])->name('pp.resume-workflow');
    Route::patch('pp/{proposal}/state', [\App\Http\Controllers\AdminController::class, 'setProposalState'])->name('pp.state');
});

/*
|--------------------------------------------------------------------------
| Maintenance / Test
|--------------------------------------------------------------------------
*/
//Route::get('/test', [\App\Http\Controllers\TestController::class, 'test'])->name('test');
//Route::get('/server', [\App\Http\Controllers\TestController::class, 'server'])->name('server');
