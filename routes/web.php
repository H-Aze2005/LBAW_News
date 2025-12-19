<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ReactionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\NewsCardController;
use App\Http\Controllers\NewsCardCompactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TopicProposalController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\GoogleController;

// Home Page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Search Page
Route::get('/search', [SearchController::class, 'index'])->name('search.index');
Route::get('/api/search', [SearchController::class, 'ajaxSearch'])->name('search.ajax');

// Articles
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/search', [ArticleController::class, 'search'])->name('articles.search');
Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create')->middleware('auth');
Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store')->middleware('auth');
Route::post('/articles/{article}/tags', [ArticleController::class, 'addTag'])->middleware('auth')->name('articles.addTag');
Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update')->middleware('auth');
Route::resource('articles', ArticleController::class)->except(['index']);

// News Cards (lightweight article listings)
Route::get('/api/news-cards', [NewsCardController::class, 'index'])->name('news-cards.index');
Route::get('/api/news-cards/{id}', [NewsCardController::class, 'show'])->name('news-cards.show');
Route::post('/articles/{article}/favorite', [ReactionController::class, 'favorite'])->name('articles.favorite')->middleware('auth');
Route::delete('/articles/{article}/favorite', [ReactionController::class, 'unfavorite'])->name('articles.unfavorite')->middleware('auth');

Route::get('/api/news-cards-compact', [NewsCardCompactController::class, 'index'])->name('news-cards-compact.index');
Route::get('/api/news-cards-compact/{id}', [NewsCardCompactController::class, 'show'])->name('news-cards-compact.show');
Route::post('/articles/{article}/favorite', [ReactionController::class, 'favorite'])->name('articles.favorite')->middleware('auth');
Route::delete('/articles/{article}/favorite', [ReactionController::class, 'unfavorite'])->name('articles.unfavorite')->middleware('auth');

// Comments
Route::post('/articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store')->middleware('auth');
Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update')->middleware('auth');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy')->middleware('auth');

// Tags
Route::get('/tags', [TagController::class, 'index'])->name('tags.index');
Route::get('/tags/propose', [TagController::class, 'create'])->name('tags.propose.form')->middleware('auth');
Route::post('/tags/propose', [TagController::class, 'propose'])->name('tags.propose')->middleware('auth');
Route::get('/tags/{tag}', [TagController::class, 'show'])->name('tags.show');
Route::post('/tags/{tag}/follow', [TagController::class, 'follow'])->name('tags.follow')->middleware('auth');
Route::delete('/tags/{tag}/follow', [TagController::class, 'unfollow'])->name('tags.unfollow')->middleware('auth');

// Reactions
Route::middleware('auth')->group(function () {
    Route::post('/articles/{article}/reactions', [ReactionController::class, 'storeArticleReaction'])->name('article-reactions.store');
    Route::post('/articles/{article}/reactions/favorite', [ReactionController::class, 'favoriteArticle'])->name('article-reactions.favorite');
    Route::post('/articles/{article}/reactions/unfavorite', [ReactionController::class, 'unfavoriteArticle'])->name('article-reactions.unfavorite');
    Route::post('/comments/{comment}/reactions', [ReactionController::class, 'storeCommentReaction'])->name('comment-reactions.store');
    Route::post('/comments/{comment}/reactions/favorite', [ReactionController::class, 'favoriteComment'])->name('comment-reactions.favorite');
    Route::post('/comments/{comment}/reactions/unfavorite', [ReactionController::class, 'unfavoriteComment'])->name('comment-reactions.unfavorite');
});

// Topic Proposals
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/topics', [TopicProposalController::class, 'index'])->name('admin.topics');
    Route::put('/topics/{id}/approve', [TopicProposalController::class, 'approve'])->name('topics.approve');
    Route::put('/topics/{id}/reject', [TopicProposalController::class, 'reject'])->name('topics.reject');
    Route::delete('/tags/{id}', [TopicProposalController::class, 'deleteTag'])->name('admin.tags.delete');
});


// Notifications
Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index')->middleware('auth');
Route::get('/notifications/data', [NotificationController::class, 'getNotifications'])->name('notifications.data')->middleware('auth');
Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read')->middleware('auth');
Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll')->middleware('auth');

// Reports
Route::get('/reports/{report_id}', [ReportController::class, 'show'])->name('reports.show')->middleware('auth');
Route::get('/reports/article/{article}', [ReportController::class, 'createArticle'])->name('reports.create.article')->middleware('auth');
Route::get('/reports/user/{user}', [ReportController::class, 'createUser'])->name('reports.create.user')->middleware('auth');
Route::post('/reports', [ReportController::class, 'store'])->name('reports.store')->middleware('auth');
Route::get('/admin/reports', [ReportController::class, 'report'])->name('admin.reports')->middleware('auth');
Route::put('/admin/reports/{report}', [ReportController::class, 'update'])->name('admin.reports.update')->middleware('auth');
Route::put('/reports/{id}/approval', [ReportController::class, 'approval'])->name('reports.approval')->middleware('auth');;
Route::put('/reports/{id}/rejected', [ReportController::class, 'rejected'])->name('reports.rejected')->middleware('auth');;

// Admin - User Management
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/users/{user}/block', [AdminController::class, 'blockUser'])->name('admin.users.block');
    Route::post('/users/{user}/unblock', [AdminController::class, 'unblockUser'])->name('admin.users.unblock');
    Route::post('/users/{user}/promote-admin', [AdminController::class, 'promoteToAdmin'])->name('admin.users.promote');

    Route::put('/users/{user}/delete', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::get('/users/stats', [AdminController::class, 'userStats'])->name('admin.users.stats');
});

// Users
Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
Route::get('/users/edit/{user}', [UserController::class, 'edit'])->name('users.edit')->middleware('auth');
Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update')->middleware('auth');
Route::post('/users/{user}/delete' , [UserController::class, 'destroy'])->name('users.destroy')->middleware('auth');
Route::post('/users/{user}/follow', [UserController::class, 'follow'])->name('users.follow')->middleware('auth');
Route::delete('/users/{user}/follow', [UserController::class, 'unfollow'])->name('users.unfollow')->middleware('auth');
Route::get('/users/{user}/followers', [UserController::class, 'followers'])->name('users.followers');
Route::get('/users/{user}/following', [UserController::class, 'following'])->name('users.following');
Route::get('/users/{user}/favorites', [UserController::class, 'favorites'])->name('users.favorites');

// Authentication
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register')->middleware('guest');
Route::post('/register', [RegisterController::class, 'register'])->middleware('guest');
Route::post('/password/reset', [UserController::class, 'sendPasswordReset'])->name('password.reset')->middleware('guest');
Route::post('/password/change', [UserController::class, 'changePassword'])->name('password.change')->middleware('auth');

// Google Auth
Route::controller(GoogleController::class)->group(function () {
    Route::get('auth/google', 'redirect')->name('google-auth');
    Route::get('auth/google/call-back', 'callbackGoogle')->name('google-call-back');
    Route::post('setup-username', 'setupUsername')->name('setup-username')->middleware('auth');
});

// Check username and email availability
Route::get('/api/check-username', [UserController::class, 'checkUsername']);
Route::get('/api/check-email', [UserController::class, 'checkEmail']);

// Static Pages
Route::get('/main-features', [App\Http\Controllers\StaticPageController::class, 'mainFeatures'])->name('main.features');
Route::get('/aboutUs', [App\Http\Controllers\StaticPageController::class, 'aboutUs'])->name('aboutUs');
Route::get('/contacts', [App\Http\Controllers\StaticPageController::class, 'contacts'])->name('contacts');
Route::post('/contacts', [App\Http\Controllers\StaticPageController::class, 'submitContactForm'])->name('contacts.submit');

//File Storage
Route::post('/file/upload', [FileController::class, 'upload']);
