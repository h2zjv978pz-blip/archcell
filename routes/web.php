<?php

use App\Http\Controllers\Backend\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController as FeProjectController;
use App\Http\Controllers\BlogController as FeBlogController;
use App\Http\Controllers\TeamMemberController as FeTeamMemberController;
use App\Http\Controllers\TaskController as FeTaskController;
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Backend\TaskController;
use App\Http\Controllers\Backend\ProjectController;
use App\Http\Controllers\Backend\ProjectCategoryController;
use App\Http\Controllers\Backend\BlogController;
use App\Http\Controllers\Backend\TeamMemberController;
use App\Http\Controllers\Backend\ContactMessageController;
use App\Http\Controllers\Backend\ConsultationController;
use App\Http\Controllers\Backend\MeetingController;
use App\Http\Controllers\SeoController;


Route::get('sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');

Route::get('/', [HomeController::class, 'getHomePage'])->name('home');
Route::get('search', [HomeController::class, 'getSearch'])->name('search');
Route::get('contact', [HomeController::class, 'getContactPage'])->name('contact');
Route::get('contact/consultation', [HomeController::class, 'getConsultationPage'])->name('consultation');
Route::get('contact/meeting', [HomeController::class, 'getMeetingPage'])->name('meeting');
Route::get('contact/testimonial', [HomeController::class, 'getTestimonialFormPage'])->name('testimonial-form');
Route::get('about-us', [HomeController::class, 'getAboutUsPage'])->name('about-us');
Route::get('terms', [HomeController::class, 'getTermsPage'])->name('terms');
Route::get('privacy-policy', [HomeController::class, 'getPrivacyPage'])->name('privacy-policy');
Route::get('video', [HomeController::class, 'getVideoPage'])->name('video');
Route::get('gallery', [HomeController::class, 'getGalleryPage'])->name('gallery');
Route::get('seismic-dashboard', [HomeController::class, 'getSeismicDashboardPage'])->name('seismic-dashboard');
Route::get('projects', [FeProjectController::class, 'index'])->name('projects.index');
Route::resource('projects', FeProjectController::class, ['only' => ['show']]);
Route::resource('research-and-publications', FeBlogController::class, ['only' => ['index', 'show']])->names('blogs');
Route::resource('team-members', FeTeamMemberController::class, ['only' => ['index']]);
Route::any('tasks/{task}/{id?}', FeTaskController::class)->name('tasks');

Route::group(['prefix' => 'auth', 'as' => 'auth.'], function(){
    Route::get('login', [AuthController::class, 'getLogin'])->name('login');
    Route::post('login', [AuthController::class, 'postLogin'])->name('check');
    Route::get('logout', [AuthController::class, 'getLogout'])->name('logout');
});

Route::group(['prefix' => 'manage', 'as' => 'backend.', 'middleware' => 'auth.admin'], function () {
    Route::get('/', function () {
        return redirect()->route('backend.tasks', ['task' => 'manage-home']);
    })->name('home');

    Route::any('tasks/{task}/{id?}', TaskController::class)->name('tasks');
    Route::post('editor-image-upload', [TaskController::class, 'uploadEditorImage'])->name('editor-image-upload');
    Route::post('projects/sort', [ProjectController::class, 'sort'])->name('projects.sort');
    Route::resource('projects', ProjectController::class);
    Route::resource('project-categories', ProjectCategoryController::class);
    Route::post('research-and-publications/sort', [BlogController::class, 'sort'])->name('blogs.sort');
    Route::resource('research-and-publications', BlogController::class)->names('blogs');
    Route::post('team-members/sort', [TeamMemberController::class, 'sort'])->name('team-members.sort');
    Route::resource('team-members', TeamMemberController::class);
    Route::resource('contact-messages', ContactMessageController::class, ['only' => ['index', 'show']]);
    Route::resource('consultations', ConsultationController::class, ['only' => ['index', 'show']]);
    Route::resource('meetings', MeetingController::class, ['only' => ['index', 'show']]);

    Route::get('change-password', [UserController::class, 'showChangePasswordForm'])->name('change-password');
    Route::post('change-password', [UserController::class, 'updatePassword'])->name('update-password');
});
