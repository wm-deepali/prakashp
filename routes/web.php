<?php


use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('clear-cache', function () {
    Artisan::call('config:cache');
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');


    return '<h1>Clear Config cleared</h1>';
});

Route::view('/', 'front.index')->name('index');
Route::view('/about', 'front.about')->name('about');
Route::view('/categories', 'front.categories')->name('categories');
Route::view('/contact', 'front.contact')->name('contact');
Route::view('/blogs', 'front.blogs')->name('blogs');
Route::view('/blog-detail', 'front.blog-detail')->name('blog-detail');
Route::view('/become-repoter', 'front.become-repoter')->name('become-repoter');
Route::view('Epaper', 'front.Epaper')->name('Epaper');
Route::view('news-listing', 'front.news-listing')->name('news-listing');
Route::view('news-detail', 'front.news-detail')->name('news-detail');
Route::view('news-video-detail', 'front.news-video-detail')->name('news-video-detail');
Route::view('news-video-listing', 'front.news-video-listing')->name('news-video-listing');
Route::view('privacy-policy', 'front.privacy-policy')->name('privacy-policy');
Route::view('thank-you', 'front.thank-you')->name('thank-you');


Auth::routes(['register' => false]);

Route::get('/home', 'HomeController@index')->name('home');
Route::resource('manage-category', 'CategoryController');
Route::post('add-category', 'CategoryController@store');
Route::put('change-category-status/{id}/{status}', 'CategoryController@changestatus');
Route::resource('manage-subcategory', 'SubcategoryController');
Route::put('change-subcategory-status/{id}/{status}', 'SubcategoryController@changestatus');
Route::resource('manage-tag', 'TagController');
Route::put('change-tag-status/{id}/{status}', 'TagController@changestatus');
Route::resource('manage-post', 'PostController');
Route::post('update-post/{id}', 'PostController@update');
Route::get('view-user-info/{id}', 'PostController@viewuserinfo');
Route::put('publish-post/{id}', 'PostController@publishpost');
Route::put('change-post-status/{id}/{status}', 'PostController@changestatus');
Route::post('fetch-subcategory-by-category', 'PostController@fetchsubcategorybycategory');
Route::post('fetch-city-by-state', 'PostController@fetcgcity');
Route::post('search-image-by-tag', 'PostController@searchimagebytag')->name('search-image-by-tag');
Route::resource('manage-comment', 'CommentController');
Route::get('manage-app-comments', 'CommentController@appComments')->name('manage-app-comments');
Route::get('view-app-comment/{id}', 'CommentController@viewAppComments')->name('view-app-comment');
Route::delete('delete-reply/{id}', 'CommentController@deleteReply')->name('delete-reply');
Route::delete('delete-app-comment/{id}', 'CommentController@deleteAppComment')->name('delete-app-comment');
Route::resource('manage-reporter', 'ReporterController');
Route::get('manage-users', 'ReporterController@manageUsers')->name('manage-users.index');
Route::post('update-reporter/{id}', 'ReporterController@update');
Route::post('approve-reporter/{id}', 'ReporterController@approve');
Route::put('approve-reporter-submit/{id}', 'ReporterController@approvesubmit');
Route::get('edit-password-reporter/{id}', 'ReporterController@editpassword');
Route::put('update-password-reporter/{id}', 'ReporterController@updatepassword');
Route::get('manage-header-setting', 'SitesettingController@editheadersetting')->name('manage-header-setting');
Route::post('update-header-setting', 'SitesettingController@updateheadersetting')->name('update-header-setting');
Route::get('manage-footer-setting', 'SitesettingController@editfootersetting')->name('manage-footer-setting');
Route::post('update-footer-setting', 'SitesettingController@updatefootersetting')->name('update-footer-setting');
Route::get('manage-homepage-widget', 'SitesettingController@edithomepagewidget')->name('manage-homepage-widget');
Route::post('update-homepage-widget', 'SitesettingController@updatehomepagewidget')->name('update-homepage-widget');
Route::get('manage-profile', 'ProfileController@edit')->name('manage-profile');
Route::post('update-profile', 'ProfileController@update')->name('update-profile');
Route::post('update-profile-password', 'ProfileController@updatepassword')->name('update-profile-password');
Route::post('create-post-url', 'PostController@createposturl');
Route::post('add-post-draft', 'PostController@addpostdraft');
Route::post('update-post-draft/{id}', 'PostController@updatepostdraft');
Route::put('approve-comment/{id}', 'CommentController@approvecomment');
Route::put('approve-app-comment/{id}', 'CommentController@approveappcomment');
Route::put('approve-app-reply/{id}', 'CommentController@approveappreply');
Route::get('edit-about-us', 'WebsitesettingController@editaboutus')->name('edit-about-us');
Route::post('update-about-us', 'WebsitesettingController@updateaboutus')->name('update-about-us');
Route::get('edit-cookie-policy', 'WebsitesettingController@editcookiepolicy')->name('edit-cookie-policy');
Route::post('update-cookie-policy', 'WebsitesettingController@updatecookiepolicy')->name('update-cookie-policy');
Route::get('edit-privacy-policy', 'WebsitesettingController@editprivacypolicy')->name('edit-privacy-policy');
Route::post('update-privacy-policy', 'WebsitesettingController@updateprivacypolicy')->name('update-privacy-policy');
Route::get('edit-terms-of-use', 'WebsitesettingController@edittermsofuse')->name('edit-terms-of-use');
Route::post('update-terms-of-use', 'WebsitesettingController@updatetermsofuse')->name('update-terms-of-use');
Route::get('manage-contact-us', 'WebsitesettingController@managecontactus')->name('manage-contact-us');
Route::delete('delete-contact-us/{id}', 'WebsitesettingController@deletecontactus')->name('delete-contact-us');

Route::resource('manage-epaper', 'EpaperController');
Route::get('change-status-epaper/{id}', 'EpaperController@changestatus')->name('change-status-epaper');
Route::resource('manage-team', 'TeamController');
Route::get('change-status-team/{id}', 'TeamController@changestatus')->name('change-status-team');
Route::resource('manage-subscriber', 'SubscriberController');
Route::get('change-status-subscriber/{id}', 'SubscriberController@changestatus')->name('change-status-subscriber');
Route::resource('manage-question-of-the-day', 'QuestionofthedayController');
Route::get('change-status-question-of-the-day/{id}', 'QuestionofthedayController@changestatus')->name('change-status-question-of-the-day');
Route::resource('manage-team-category', 'TeamcategoryController');
Route::get('change-status-team-category/{id}', 'TeamcategoryController@changestatus')->name('change-status-team-category');

Route::resource('manage-ad', 'AdController');
Route::get('view-client-detail/{id}', 'AdController@viewclientdetail')->name('view-client-detail');
Route::get('view-payment-detail/{id}', 'AdController@viewpaymentdetail')->name('view-payment-detail');
Route::get('stop-ad/{id}', 'AdController@stopad')->name('stop-ad');
Route::post('update-ad/{id}', 'AdController@update')->name('update-ad');
Route::get('ad-setting', 'AdsettingController@adsetting')->name('ad-setting');
Route::post('update-ad-setting', 'AdsettingController@updateadsetting')->name('update-ad-setting');

Route::get('manage-report', 'PostController@managereport')->name('manage-report');
Route::get('fetchsubcategories/{id}', 'PostController@fetchsubcategories');
Route::post('generate-report', 'PostController@generatereport')->name('generate-report');
Route::resource('manage-reasons', 'ReasonController');
Route::resource('manage-site-intro', 'SiteIntroController');
Route::resource('manage-content', 'ContactUsController');
Route::resource('manage-close-account-request', 'CloseAccountController');
Route::resource('manage-help-request', 'HelpRequestController');
Route::get('change-status', 'CloseAccountController@changeStatus')->name('change-status');
Route::get('custom-notification', 'PushNotificationController@index')->name('custom-notification.index');
Route::post('custom-notification/store', 'PushNotificationController@store')->name('custom-notification.store');
Route::delete('custom-notification/delete/{id}', 'PushNotificationController@destroy')->name('custom-notification.delete');
Route::get('request', 'CloseAccountController@request')->name('manage-close-account-request.request');
Route::resource('manage-states', 'StateController');
Route::resource('manage-cities', 'CityController');