<?php


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\NewsController;
use App\Notifications\PushNotification;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('clear-cache', function() {
    Artisan::call('config:cache');
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
     return '<h1>Clear Config cleared</h1>';
 });
Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});


Route::get("get/intro", [ApiController::class,'intro']);
Route::get("get/country-list", [ApiController::class,'country']);
Route::get("get/state-list/{id}", [ApiController::class,'state']);
Route::get("get/city-list/{id}", [ApiController::class,'city']);
Route::get('get-marquee-data', [ApiController::class, 'getMarqueeData']);
Route::get('get-ads-data', [ApiController::class, 'getAdsData']);

Route::get('about-us-data', [ApiController::class, 'aboutusContent']);
Route::get('term-of-use', [ApiController::class, 'termOfUse']);
Route::get('privacy-policy-data', [ApiController::class, 'privacyPolicyContent']);
Route::get('cookie-policy-data', [ApiController::class, 'cookiePolicyContent']);
Route::get('contact-us-data', [ApiController::class, 'contactUsContent']);


Route::post('username-exist', [AuthController::class, 'usernameExist']);
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login'])->name('login');
Route::post('mobile-login', [AuthController::class, 'mobLogin']);
Route::post('google-login', [AuthController::class, 'glogin'])->name('glogin');

Route::post('verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('verify/email',  [AuthController::class, 'verifyEmailOtp']);
Route::post('verify/mobile',  [AuthController::class, 'verifyMobileOtp']);


Route::post('password/email',  [AuthController::class, 'resetPasswordByEmail']);
Route::post('password/mobile', [AuthController::class, 'resetPasswordByMobile']);
Route::post('password/reset', [AuthController::class, 'passwordReset']);


Route::get('get-categories', [PostController::class, 'getCategory']);
Route::get('get-tags', [PostController::class, 'getTag']);
Route::get('category-with-subcategories', [PostController::class, 'getCategoryWithSubcategories']);


Route::post('add-view', [PostController::class, 'addView']);


Route::middleware('authSunctum')->group(function () {
    Route::get('get-daily-picks', [PostController::class, 'getDailyPost'])->middleware();
    Route::get('random-posts', [PostController::class, 'getPostByRandomTag'])->middleware();
    Route::get('recent-news', [PostController::class, 'getRecentPost'])->middleware();
    Route::get('related-news', [PostController::class, 'getRelatedPost'])->middleware();
    
    Route::get('get-posts-by-tag', [PostController::class, 'getPostByTag'])->middleware();
    Route::get('get-posts-by-category', [PostController::class, 'getPostByCategory'])->middleware();
    Route::get('get-posts-by-subcategory', [PostController::class, 'getPostBySubCategory'])->middleware();
    Route::get('search-posts', [PostController::class, 'search'])->middleware();
    Route::get('post-details', [PostController::class, 'postDetails'])->middleware();
});


Route::group(['middleware' => ['auth:sanctum']], function () {  
    
    Route::get('get-user', [AuthController::class, 'getUser']);
    Route::post('profile-edit', [AuthController::class, 'profileUpdate']);
    Route::post('change-password', [AuthController::class, 'changePassword']);
    Route::post('help-request', [AuthController::class, 'helpRequest']);
    Route::post('close-account-request', [AuthController::class, 'closeAccountRequest']);
    Route::post('update-fcm-token', [AuthController::class, 'updateFcmToken']);
    Route::get('get-reasons', [AuthController::class, 'reasons']);

    Route::post('post-news', [NewsController::class, 'postNews']);
    Route::post('update-news', [NewsController::class, 'updateNews']);
    Route::get('my-news-list', [NewsController::class, 'getUserPost']);
    Route::post('delete-news', [NewsController::class, 'deleteNews']);
    Route::get('user-news-profile', [NewsController::class, 'userNewsProfile']);
    Route::get('user-notifications', [NewsController::class, 'getNotifications']);
    Route::get('delete-all-notifications', [NewsController::class, 'deleteAllNotifications']);
    Route::post('mark-read', [NewsController::class, 'markRead']);
    Route::get('mark-all-read', [NewsController::class, 'markAllRead']);
    Route::get('get-all-comments', [NewsController::class, 'getallcomments']);
   Route::get('count-notifications', [NewsController::class, 'getunReadNotificationsCount']);
  
    Route::get('get-all-posts', [PostController::class, 'getPost']);
    Route::post('add-like', [PostController::class, 'addLike']);
    Route::post('add-bookmark', [PostController::class, 'addBookmark']);
    Route::post('remove-like', [PostController::class, 'removeLike']);
    Route::post('remove-bookmark', [PostController::class, 'removeBookmark']);
    Route::get('list-bookmark', [PostController::class, 'listUserBookmark']);

    Route::post('add-comment', [PostController::class, 'addComment']);
    Route::post('edit-comment', [PostController::class, 'editComment']);
    Route::post('delete-comment', [PostController::class, 'deleteComment']);
    Route::post('add-like-on-comment', [PostController::class, 'addLikeOnComment']);
    Route::post('remove-like-on-comment', [PostController::class, 'removeLikeOnComment']);
    Route::post('add-reply-on-comment', [PostController::class, 'addReplyOnComment']);
    Route::post('delete-reply', [PostController::class, 'deleteReply']);
    Route::post('add-like-on-reply', [PostController::class, 'addLikeOnReply']);
    Route::post('remove-like-on-reply', [PostController::class, 'removeLikeOnReply']);
    Route::get('comment-details', [PostController::class, 'commentDetails']);
    
    
    Route::post('logout', [AuthController::class, 'logout']);
});