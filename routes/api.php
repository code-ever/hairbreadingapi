<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HeroController;
use App\Http\Controllers\Api\PopulerStyleController;
use App\Http\Controllers\Api\WhychooseusController;
use App\Http\Controllers\Api\HowweworkController;
use App\Http\Controllers\Api\HappycustomerController;
use App\Http\Controllers\Api\VisitusController;
use App\Http\Controllers\Api\FooterController;
use App\Http\Controllers\Api\LogoController;
use App\Http\Controllers\Api\AbourController;
use App\Http\Controllers\Api\OurvalueController;
use App\Http\Controllers\Api\GalleryController;
use App\Http\Controllers\Api\VideoGalleryController;
use App\Http\Controllers\Api\ApointmentController;
use App\Http\Controllers\Api\JournyController;
use App\Http\Controllers\Api\FrequentlyaskqController;
use App\Http\Controllers\Api\AppointmentPrepareController;
use App\Http\Controllers\Api\ContactUsController;
use App\Http\Controllers\Api\BeforeBookController;
use App\Http\Controllers\Api\PaymentsetUpController;
use App\Http\Controllers\Api\StyleController;
use App\Http\Controllers\Api\StripeWebhookController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\MessageController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// AUTH


Route::get('/styles', [StyleController::class, 'index']);
Route::post('/styles', [StyleController::class, 'store']);
Route::get('/styles/{style}', [StyleController::class, 'show']);


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// HERO
Route::get('/heroes', [HeroController::class, 'index']);
Route::get('/heroes/{hero}', [HeroController::class, 'show']);

// POPULAR STYLES
Route::get('/populer-styles', [PopulerStyleController::class, 'index']);
Route::get('/populer-styles/{populerStyle}', [PopulerStyleController::class, 'show']);
Route::post('/populer-styles/{populerStyle}/like', [PopulerStyleController::class, 'like']);

// WHY CHOOSE US
Route::get('/why-choose-us', [WhychooseusController::class, 'index']);
Route::get('/why-choose-us/{whychooseus}', [WhychooseusController::class, 'show']);

// HOW WE WORK
Route::get('/how-we-works', [HowweworkController::class, 'index']);
Route::get('/how-we-works/{howwework}', [HowweworkController::class, 'show']);

// HAPPY CUSTOMERS
Route::get('/happy-customers', [HappycustomerController::class, 'index']);
Route::get('/happy-customers/{happycustomer}', [HappycustomerController::class, 'show']);

// VISIT US
Route::get('/visit-us', [VisitusController::class, 'index']);
Route::get('/visit-us/{visitus}', [VisitusController::class, 'show']);

// FOOTER
Route::get('/footer', [FooterController::class, 'index']);

// LOGO

Route::get('/logo', [LogoController::class, 'index']);
Route::get('/logo/{logo}', [LogoController::class, 'show']);

// ABOUT
Route::get('/abours', [AbourController::class, 'index']);
Route::get('/abours/{abour}', [AbourController::class, 'show']);

// VALUES
Route::get('/ourvalues', [OurvalueController::class, 'index']);
Route::get('/ourvalues/{ourvalue}', [OurvalueController::class, 'show']);

// PUBLIC
Route::get('/galleries', [GalleryController::class, 'index']);
Route::get('/galleries/{gallery}', [GalleryController::class, 'show']);

// DEVICE ACTIONS
Route::post('/galleries/{gallery}/like', [GalleryController::class, 'toggleLike']);
Route::post('/galleries/{gallery}/view', [GalleryController::class, 'view']);


// video action
Route::get('/video-galleries', [VideoGalleryController::class, 'index']);

Route::get('/video-galleries/{videoGallery}', [VideoGalleryController::class, 'show']);

Route::get('/video-galleries/one/{id}', [VideoGalleryController::class, 'getOne']);

// 👁️ VIEWS (increase view count)
Route::post('/video-galleries/{id}/view', [VideoGalleryController::class, 'view']);

// ❤️ LIKE (1 device = 1 like)
Route::post('/video-galleries/{id}/like', [VideoGalleryController::class, 'like']);

// apointment
Route::post('/appointments', [ApointmentController::class, 'store']);
Route::get('/appointments/{apointment}', [ApointmentController::class, 'show']);


// jouney
Route::get('/journies', [JournyController::class, 'index']);
Route::get('/journies/{journy}', [JournyController::class, 'show']);

// frequently ask question
// PUBLIC
Route::get('/faqs', [FrequentlyaskqController::class, 'index']);
Route::get('/faqs/{frequentlyaskq}', [FrequentlyaskqController::class, 'show']);

// 
Route::get('/appointment-prepares', [AppointmentPrepareController::class, 'index']);
Route::get('/appointment-prepares/{appointmentPrepare}', [AppointmentPrepareController::class, 'show']);
// contact us
Route::get('/contact-us', [ContactUsController::class, 'index']);
Route::get('/before-books', [BeforeBookController::class, 'index']);

//
//strip payment
Route::post('/appointments/stripe-session', [ApointmentController::class, 'createStripeSession']);
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle']);

Route::post('/create-checkout-session', [ApointmentController::class, 'createStripeSession']);
Route::get('/payment-success', [ApointmentController::class, 'paymentSuccess']);

  

Route::get('/payment-setup', [PaymentsetUpController::class, 'index']);

Route::post('/payment-setup', [PaymentsetUpController::class, 'store']);
/*
|--------------------------------------------------------------------------
| AUTH ROUTES (SANCTUM)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // AUTH USER
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::delete('/account', [AuthController::class, 'destroy']);
   Route::put('/users/{user}', [AuthController::class, 'update']);

    /*
    |--------------------------------------------------------------------------
    | HERO CRUD
    |--------------------------------------------------------------------------
    */
    Route::post('/heroes', [HeroController::class, 'store']);
    Route::put('/heroes/{hero}', [HeroController::class, 'update']);
    Route::patch('/heroes/{hero}', [HeroController::class, 'update']);
    Route::delete('/heroes/{hero}', [HeroController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | POPULAR STYLES CRUD
    |--------------------------------------------------------------------------
    */
    Route::post('/populer-styles', [PopulerStyleController::class, 'store']);
    Route::put('/populer-styles/{populerStyle}', [PopulerStyleController::class, 'update']);
    Route::patch('/populer-styles/{populerStyle}', [PopulerStyleController::class, 'update']);
    Route::delete('/populer-styles/{populerStyle}', [PopulerStyleController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | WHY CHOOSE US CRUD
    |--------------------------------------------------------------------------
    */
    Route::post('/why-choose-us', [WhychooseusController::class, 'store']);
    Route::put('/why-choose-us/{whychooseus}', [WhychooseusController::class, 'update']);
    Route::patch('/why-choose-us/{whychooseus}', [WhychooseusController::class, 'update']);
    Route::delete('/why-choose-us/{whychooseus}', [WhychooseusController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | HOW WE WORK CRUD
    |--------------------------------------------------------------------------
    */
    Route::post('/how-we-works', [HowweworkController::class, 'store']);
    Route::put('/how-we-works/{howwework}', [HowweworkController::class, 'update']);
    Route::patch('/how-we-works/{howwework}', [HowweworkController::class, 'update']);
    Route::delete('/how-we-works/{howwework}', [HowweworkController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | HAPPY CUSTOMERS CRUD
    |--------------------------------------------------------------------------
    */
    Route::post('/happy-customers', [HappycustomerController::class, 'store']);
    Route::put('/happy-customers/{happycustomer}', [HappycustomerController::class, 'update']);
    Route::patch('/happy-customers/{happycustomer}', [HappycustomerController::class, 'update']);
    Route::delete('/happy-customers/{happycustomer}', [HappycustomerController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | VISIT US CRUD
    |--------------------------------------------------------------------------
    */
    Route::post('/visit-us', [VisitusController::class, 'store']);
    Route::put('/visit-us/{visitus}', [VisitusController::class, 'update']);
    Route::patch('/visit-us/{visitus}', [VisitusController::class, 'update']);
    Route::delete('/visit-us/{visitus}', [VisitusController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | FOOTER CRUD
    |--------------------------------------------------------------------------
    */
    Route::post('/footer', [FooterController::class, 'store']);
    Route::put('/footer/{footer}', [FooterController::class, 'update']);
    Route::patch('/footer/{footer}', [FooterController::class, 'update']);
    Route::delete('/footer/{footer}', [FooterController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | LOGO CRUD
    |--------------------------------------------------------------------------
    */
   Route::put('/logo/{logo}', [LogoController::class, 'update']);
    Route::delete('/logo/{logo}', [LogoController::class, 'destroy']);
    Route::post('/logo', [LogoController::class, 'store']);

    /*
    |--------------------------------------------------------------------------
    | ABOUT CRUD
    |--------------------------------------------------------------------------
    */
    Route::post('/abours', [AbourController::class, 'store']);
    Route::put('/abours/{abour}', [AbourController::class, 'update']);
    Route::delete('/abours/{abour}', [AbourController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | VALUES CRUD
    |--------------------------------------------------------------------------
    */
    Route::post('/ourvalues', [OurvalueController::class, 'store']);
    Route::put('/ourvalues/{ourvalue}', [OurvalueController::class, 'update']);
    Route::delete('/ourvalues/{ourvalue}', [OurvalueController::class, 'destroy']);


    /*
    |--------------------------------------------------------------------------
    | gallery CRUD
    |--------------------------------------------------------------------------
    */
    Route::post('/galleries', [GalleryController::class, 'store']);
    Route::put('/galleries/{gallery}', [GalleryController::class, 'update']);
    Route::delete('/galleries/{gallery}', [GalleryController::class, 'destroy']);
    Route::patch('/galleries/{gallery}/discount', [GalleryController::class, 'updateDiscount']);

    /*
    |--------------------------------------------------------------------------
    | Video gallery CRUD
    |--------------------------------------------------------------------------
    */
    Route::post('/video-galleries', [VideoGalleryController::class, 'store']);
    Route::put('/video-galleries/{videoGallery}', [VideoGalleryController::class, 'update']);
    Route::delete('/video-galleries/{videoGallery}', [VideoGalleryController::class, 'destroy']);
//Route::apiResource('video-galleries', VideoGalleryController::class);
//    Route::post('/video-galleries', [VideoGalleryController::class, 'store']);
//    Route::put('/video-galleries/{videoGallery}', [VideoGalleryController::class, 'update']);
//    Route::delete('/video-galleries/{videoGallery}', [VideoGalleryController::class, 'destroy']);
//    Route::get('/video-galleries/{videoGallery}', [VideoGalleryController::class, 'show']);

// apointment 
// Get all appointments
    Route::get('/appointments', [ApointmentController::class, 'index']);

    // Update status (Confirm / Cancel)
    Route::put('/appointments/{apointment}', [ApointmentController::class, 'update']);

    // Delete appointment
    Route::delete('/appointments/{apointment}', [ApointmentController::class, 'destroy']);

    // Send general email (seasonal / promo / announcement)
    Route::post('/send-general-mail', [ApointmentController::class, 'sendGeneralMail']);

    // Jouney
    Route::post('/journies', [JournyController::class, 'store']);
    Route::put('/journies/{journy}', [JournyController::class, 'update']);
    Route::delete('/journies/{journy}', [JournyController::class, 'destroy']);

    // frequently ask question
    Route::post('/faqs', [FrequentlyaskqController::class, 'store']);
    Route::put('/faqs/{frequentlyaskq}', [FrequentlyaskqController::class, 'update']);
    Route::delete('/faqs/{frequentlyaskq}', [FrequentlyaskqController::class, 'destroy']);

    // apointment preparation
     Route::post('/appointment-prepares', [AppointmentPrepareController::class, 'store']);
    Route::put('/appointment-prepares/{appointmentPrepare}', [AppointmentPrepareController::class, 'update']);
    Route::delete('/appointment-prepares/{appointmentPrepare}', [AppointmentPrepareController::class, 'destroy']);

    //contact us
    Route::post('/contact-us', [ContactUsController::class, 'store']);
    Route::put('/contact-us/{contactUs}', [ContactUsController::class, 'update']);
    Route::delete('/contact-us/{contactUs}', [ContactUsController::class, 'destroy']);

    // before you book
    Route::post('/before-books', [BeforeBookController::class, 'store']);
    Route::put('/before-books/{beforeBook}', [BeforeBookController::class, 'update']);
    Route::delete('/before-books/{beforeBook}', [BeforeBookController::class, 'destroy']);


    
  

Route::put('/payment-setup/{paymentsetUp}', [PaymentsetUpController::class, 'update']);

Route::delete('/payment-setup/{paymentsetUp}', [PaymentsetUpController::class, 'destroy']);



Route::put('/styles/{style}', [StyleController::class, 'update']);
Route::delete('/styles/{style}', [StyleController::class, 'destroy']);


Route::get('/dashboard', [DashboardController::class, 'index']);








Route::get('/messages', [MessageController::class, 'index']);
Route::post('/messages', [MessageController::class, 'store']);
Route::get('/messages/{message}', [MessageController::class, 'show']);
Route::put('/messages/{message}', [MessageController::class, 'update']);
Route::delete('/messages/{message}', [MessageController::class, 'destroy']);
});