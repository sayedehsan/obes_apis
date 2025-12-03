<?php

use App\Http\Controllers\Api\EmailController;
use App\Http\Controllers\Auth\ForgetPasswordController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\BmiController;
use App\Http\Controllers\DietChartController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\My7stepController;
use App\Http\Controllers\ObesEduController;
use App\Http\Controllers\QuesController;
use App\Http\Controllers\DrqueslistsController;
use App\Http\Controllers\YoutubelinkController;
use App\Http\Controllers\YoutubeMaterialsController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Middleware\IsDoctor;
use App\Http\Middleware\IsUser;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QcatController;
use App\Http\Controllers\OuserController;
use App\Http\Controllers\QansjsonController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ObesExpertController;
use App\Http\Controllers\DrpdfmaterialController;
use App\Http\Middleware\IsAdmin;


// Route::get('qansjson/export/csv', [QansjsonController::class, 'exportCsv']);
// Route::get('qansjson/export/xls', [QansjsonController::class, 'exportXls']); // New route for XLS export

// Public Facing General Routes
Route::post('/send-email', [EmailController::class, 'sendEmail']);

Route::post('/email/verify/{id}', [VerifyEmailController::class,'emailVerify'])->middleware('auth:sanctum')->name('verification.notice');
Route::get('/email/updateverify/{token}', [VerifyEmailController::class,'updateEmailVerify'])->name('verification.update');

Route::post('forgot-password', [ForgetpasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::post('otpmatch-password', [ForgetpasswordController::class, 'otpmatch'])->name('password.otpmatch');
Route::post('update-forgotpassword', [OuserController::class, 'updateforgotPassword'])->name('password.updateforgot');

// *****************************API Start *********************************
// Public Facing General Routes
   Route::get('emailtest/{id}', [OuserController::class, 'emailtest']); // Test Email with PDF

    //webapi
    Route::get('expertlist', [ObesExpertController::class, 'index']);
    Route::get('newsletterview', [NewsletterController::class, 'index']);
    Route::get('webcount',[OuserController::class, 'webcount']);
    Route::post('contactmessage',[ContactMessageController::class, 'store']);

    // AUTH PART
    Route::post('signup',[OuserController::class,'store']); // Registration
    Route::post('login',[OuserController::class,'login']);
    Route::post('adlogin',[OuserController::class,'adlogin']);

    // WEB API Doctors Profile
   // Profile Picture
    Route::post('profilepic', [OuserController::class, 'profilepic']);
    Route::post('profilepicup', [OuserController::class, 'updateProfilePic']); // Profile Picture Upload
    // Route::post('bmistore', [BmiController::class, 'store']); // Uncomment if you have a BmiController

    //image upload
    Route::post('imageupload', [ObesExpertController::class, 'imageupload']);

// Password Reset Routes
    // Route::post('forgot-password', [OuserController::class, 'sendResetLinkEmail']);
    // Route::post('forgot-password', [ForgetpasswordController::class, 'sendResetLinkEmail']);
    // Route::post('emailverify', [VerifyEmailController::class, 'emailVerify']); // Email Verification



// * ************************************************************** Start of Auth Middleware Group
// Password Protected Routes and Roles
   Route::middleware('auth:sanctum')->group(function ()
    {
// Common Routes for Authenticated Users
        //Route::get('/userx', function (Request $request) {return response()->json(['data' => $request->user()]);}); // Get authenticated user profile

        Route::get('/user', function (Request $request) {return response()->json(['data'=>$request->user()]);}); // Get authenticated user profile   })
        Route::post('reset-password', [OuserController::class, 'resetPassword']);
        Route::post('logout', [OuserController::class, 'logout']);


        //Route::post('youtubelinkstore', [YoutubelinkController::class, 'store'])->name('youtubelink.store');


// ADMIN ADMIN ADMIN edu
//****Admin Portal**** Routes           //is_admin as alias when global middleware will be defined
        Route::prefix('admin')->middleware([IsAdmin::class])->group(function () {
        // direct middleware class call

        // ADD NEW ADMIN BY ADMIN
        Route::post('adsignup',[OuserController::class,'store']); // admin registration by admin only
        Route::put('adminupdate/{id}', [OuserController::class, 'proupdate']);
        Route::put('statusup/{id}', [OuserController::class, 'updatestatus']);


        Route::get('adminacc', [OuserController::class, 'alladmin']); // ALL Admin accounts
        Route::post('adupdate/{id}', [ObesExpertController::class, 'adupdate']);



        Route::get('portaldashboard', [OuserController::class, 'portaldashboard']); // Admin Dashboard

        Route::get('admin', [OuserController::class, 'admin']);
        Route::get('ouser/{id}', [OuserController::class, 'show']);
        Route::get('profile', [OuserController::class, 'profile']); // Admin Profile
        Route::put('ouser/{id}', [OuserController::class, 'update']);
        Route::delete('ouser/{id}', [OuserController::class, 'destroy']);
        Route::get('users', [OuserController::class, 'index']);
        // Route::post('reset-password', [OuserController::class, 'resetPassword']);


        // ObesEdu CRUD
        // Route::apiResource('obesedu', ObesEduController::class);
        Route::get('obeseduv', [ObesEduController::class, 'index']); //view all
        Route::post('obesedustore', [ObesEduController::class, 'store']); //create new INSERT
        Route::get('obesedushow/{id}', [ObesEduController::class, 'show']); //view single
        Route::put('obeseduupdate/{id}', [ObesEduController::class, 'update']); //update
        Route::delete('obesedudelete/{id}', [ObesEduController::class, 'destroy']); //delete

        // Newsletter CRUD
        // Route::apiResource('newsletter', NewsletterController::class);
        Route::get('newsletterview', [NewsletterController::class, 'index']);
        Route::get('newsletter/{id}', [NewsletterController::class, 'show']);
        Route::post('newsletter', [NewsletterController::class, 'store']);
        Route::put('newsletter/{id}', [NewsletterController::class, 'update']);
        Route::delete('newsletter/{id}', [NewsletterController::class, 'destroy']);

        //drpdfmaterial CRUD
        // Route::apiResource('drpdfmaterial', DrpdfmaterialController::class);
        Route::get('drpdfmaterialview', [DrpdfmaterialController::class, 'index']);
        Route::get('drpdfmaterial/{id}', [DrpdfmaterialController::class, 'show']);
        Route::post('drpdfmaterial', [DrpdfmaterialController::class, 'store']);
        Route::put('drpdfmaterial/{id}', [DrpdfmaterialController::class, 'update']);
        Route::delete('drpdfmaterial/{id}', [DrpdfmaterialController::class, 'destroy']);


        // obesExpert CRUD
        // Route::apiResource('obesExpert', obesExpertController::class);
        Route::get('expertlist', [ObesExpertController::class, 'index']);
        Route::get('expert/{id}', [ObesExpertController::class, 'show']);
        Route::post('expert', [ObesExpertController::class, 'store']);
        Route::post('expupdate/{id}', [ObesExpertController::class, 'expupdate']);
        Route::put('expertup/{id}', [ObesExpertController::class, 'update']);
        Route::delete('expertdel/{id}', [ObesExpertController::class, 'destroy']);

        // Profile Picture
        Route::post('profilepicup', [OuserController::class, 'updateProfilePic']); // Profile Picture Upload

        // YouTube Links
        // Route::apiResource('youtubelink', YoutubelinkController::class);
        Route::get('youtubelinkview', [YoutubelinkController::class, 'index']); //view all
        Route::post('youtubelinkstore', [YoutubelinkController::class, 'store']); //create new INSERT
        Route::get('youtubelinkshow/{id}', [YoutubelinkController::class, 'show']); //view single
        Route::put('youtubelinkupdate/{id}', [YoutubelinkController::class, 'update']); //update
        Route::delete('youtubelinkdelete/{id}', [YoutubelinkController::class, 'destroy']); //delete

        //YouTube Doctors Materials
        // Route::apiResource('youtubedoctor', YoutubeMaterialsController::class);
        Route::get('youtubedoctorview', [YoutubeMaterialsController::class, 'index']); //view all
        Route::post('youtubedoctorstore', [YoutubeMaterialsController::class, 'store']); //create new INSERT
        Route::get('youtubedoctorshow/{id}', [YoutubeMaterialsController::class, 'show']); //view single
        Route::put('youtubedoctorupdate/{id}', [YoutubeMaterialsController::class, 'update']); //update
        Route::delete('youtubedoctordelete/{id}', [YoutubeMaterialsController::class, 'destroy']); //delete


        // Qcat
        // Route::apiResource('qcat', QcatController::class);
        Route::get('qcatview', [QcatController::class, 'index']);
        Route::post('qcatstore', [QcatController::class, 'store']);
        Route::get('qcat/{id}', [QcatController::class, 'show']);
        Route::put('qcat/{id}', [QcatController::class, 'update']);
        Route::delete('qcat/{id}', [QcatController::class, 'destroy']);

        // Ques
        // Route::apiResource('ques', QuesController::class);
        Route::get('quesview', [QuesController::class, 'index']);
        Route::post('ques', [QuesController::class, 'store']); // default store is locating
        Route::get('ques/{id}', [QuesController::class, 'show']);
        Route::put('ques/{id}', [QuesController::class, 'update']);
        Route::delete('ques/{id}', [QuesController::class, 'destroy']);

        Route::get('anslistuser', [QansjsonController::class, 'anslist']);
        Route::get('anslistdr', [QansjsonController::class, 'dranslist']);

        //drqueslists
        Route::get('drqueslistsview', [QuesController::class, 'listDrQues']);
        Route::post('drqueslistsstore', [QuesController::class, 'storeDrQues']);
        Route::get('drques/{id}', [QuesController::class, 'showDrQues']);
        Route::put('drques/{id}', [QuesController::class, 'updateDrQues']);
        Route::delete('drques/{id}', [QuesController::class, 'destroyDrQues']);

        // My7Steps
        // Route::apiResource('my7step', My7stepController::class);
        Route::get('my7stepview', [My7stepController::class, 'index']); //view all
        //Route::post('my7stepstore', [My7stepController::class, 'store']); //create new INSERT
        Route::get('my7step/{id}', [My7stepController::class, 'show']); //view single

        //FAQs
        // Route::apiResource('faq', FaqController::class);
        Route::get('faqview', [FaqController::class, 'index']); //view all
        Route::post('faqstore', [FaqController::class, 'store']); //create new INSERT
        Route::get('faq/{id}', [FaqController::class, 'show']); //view single
        Route::put('faq/{id}', [FaqController::class, 'update']); //update
        Route::delete('faq/{faq}',[FaqController::class, 'destroy']); //delete //original BY MODEL Default
        Route::delete('faqdel/{id}', [FaqController::class, 'destroyOP2']); //delete Manual Search and Delete

        // Diet Charts
        // Route::apiResource('dietchart', DietChartController::class);
        Route::get('dietchartview', [DietChartController::class, 'index']); //view all
        Route::post('dietchartstore', [DietChartController::class, 'store']); //create new INSERT
        Route::get('dietchart/{id}', [DietChartController::class, 'show']); //view single
        Route::put('dietchartup/{id}', [DietChartController::class, 'update']); //update
        Route::delete('dietchart/{id}', [DietChartController::class, 'destroy']); //update


        //BMI
        // Route::apiResource('bmi', BmiController::class); // Uncomment if you have a BmiController
        Route::get('bmiall', [BmiController::class, 'index']); // Uncomment if you have a BmiController
        Route::post('bmistore', [BmiController::class, 'store']); // Uncomment if you have a BmiController
        Route::get('bmi/{id}', [BmiController::class, 'show']); // Uncomment if you have a BmiController
        Route::get('bmiu/{user_id}', [BmiController::class, 'showuser']); // FKEY Uncomment if you have a BmiController
        Route::put('bmiup/{bmi}', [BmiController::class, 'update']); // Uncomment if you have a BmiController

        //export api
        Route::get('qansjson/export/csv', [QansjsonController::class, 'exportCsv']);
        Route::get('qansjson/export/xls', [QansjsonController::class, 'exportCsv']);
        Route::get('qansjson/export/drcsv', [QansjsonController::class, 'exportDrquesAnsCsv']);

    }); // End of Admin Middleware Group


//  USER USER USER
// Other User Routes for USER useing a prefix to clarify
    Route::prefix('user')->middleware([IsUser::class])->group(function (){
    // Route::apiResource('ouser', OuserController::class);
    Route::get('mydashboard', [OuserController::class, 'mydashboard']); // Dashboard for User
    Route::get('ouser/{id}', [OuserController::class, 'show']);


    // Profile Picture
    Route::get('profile', [OuserController::class, 'profile']);
    Route::post('profilepicup', [OuserController::class, 'updateProfilePic']); // Profile Picture Upload

    Route::put('update/{id}', [OuserController::class, 'myupdate']); // profile update
    //reset Password
    // Route::post('reset-password', [OuserController::class, 'resetPassword']);


    // ObesEdu CRUD
    // Route::apiResource('obesedu', ObesEduController::class);
    Route::get('obeseduv', [ObesEduController::class, 'index']); //view all
    Route::get('obesedushow/{id}', [ObesEduController::class, 'show']); //view single

    //FAQs
    // Route::apiResource('faq', FaqController::class);
    Route::get('faqview', [FaqController::class, 'index']); //view all
    Route::get('faq/{id}', [FaqController::class, 'show']); //view single

    //BMI
    // Route::apiResource('bmi', BmiController::class); // Uncomment if you have a BmiController
    Route::get('bmiall', [BmiController::class, 'index']); // Uncomment if you have a BmiController
    Route::post('bmistore', [BmiController::class, 'store']); // Uncomment if you have a BmiController
    Route::get('bmi/{id}', [BmiController::class, 'show']); // Uncomment if you have a BmiController
    Route::get('bmiu/{user_id}', [BmiController::class, 'showuser']); // FKEY Uncomment if you have a BmiController

    //Qcat
    // Route::apiResource('qcat', QcatController::class);
    Route::get('qcatview', [QcatController::class, 'index']);
    //Route::post('qcatstore', [QcatController::class, 'store']);
    Route::get('qcat/{id}', [QcatController::class, 'show']);

    // Ques
    // Route::apiResource('ques', QuesController::class);
    Route::get('quesview', [QuesController::class, 'index']);
    Route::post('ques', [QuesController::class, 'store']); // default store is locating
    Route::get('ques/{id}', [QuesController::class, 'show']);

    // My7Steps
    // Route::apiResource('my7step', My7stepController::class);
    //Route::get('my7stepview', [My7stepController::class, 'index']); //view all
    Route::post('my7stepstore', [My7stepController::class, 'store']); //create new INSERT
    Route::get('my7step/{id}', [My7stepController::class, 'show']); //view single

    // YouTube Links Only for User to see
    // Route::apiResource('youtubelink', YoutubelinkController::class);
    Route::get('youtubelinkview', [YoutubelinkController::class, 'index']); //view all

        // Diet Charts
        // Route::apiResource('dietchart', DietChartController::class);
        //Route::get('dietchartview', [DietChartController::class, 'index']); //view all
        Route::get('dietchartmy/{id}', [DietChartController::class, 'show']); //view single

        //FAQs
        // Route::apiResource('faq', FaqController::class);
        Route::get('faqview', [FaqController::class, 'index']); //view all
        //Route::post('faqstore', [FaqController::class, 'store']); //create new INSERT
        Route::get('faq/{id}', [FaqController::class, 'show']); //view single


         //Ques Answers JSON Q A by User
        // Route::apiResource('qansjson', QansjsonController::class);
        Route::get('qansjsonview', [QansjsonController::class, 'index']); //view all
        Route::post('quesans', [QansjsonController::class, 'store']); //create new INSERT
        Route::get('qansjsonview/{userid}', [QansjsonController::class, 'show']); //view single user answer
        Route::put('qansjson/{id}', [QansjsonController::class, 'update']); //update
        Route::delete('qansjsondelete/{id}', [QansjsonController::class, 'destroy']); //delete

    }); // End of User Middleware Group for User


    // For Doctors

    // Other User and Doctors
        Route::prefix('doctor')->middleware([IsDoctor::class])->group(function (){
            // Route::apiResource('ouser', OuserController::class);
            //Route::get('users', [OuserController::class, 'index']);
            //Route::get('ouser/{id}', [OuserController::class, 'show']);

// Profile Picture
            Route::get('profile', [OuserController::class, 'profile']);
            Route::post('profilepicup', [OuserController::class, 'updateProfilePic']); // Profile Picture Upload
            //reset Password
            // Route::post('reset-password', [OuserController::class, 'resetPassword'])->name('password.update');

            Route::put('update/{id}', [OuserController::class, 'myupdate']); // profile update
            Route::get('mydashboard', [OuserController::class, 'mydashboard']); // Dashboard for User

// ObesEdu CRUD
            // Route::apiResource('obesedu', ObesEduController::class);
            Route::get('obeseduv', [ObesEduController::class, 'index']); //view all
            Route::get('obesedushow/{id}', [ObesEduController::class, 'show']); //view single

          // My7Steps
            // Route::apiResource('my7step', My7stepController::class);
            //Route::get('my7stepview', [My7stepController::class, 'index']); //view all
            Route::post('my7stepstore', [My7stepController::class, 'store']); //create new INSERT
            Route::get('my7step/{id}', [My7stepController::class, 'show']); //view single


            //FAQs
            // Route::apiResource('faq', FaqController::class);
            Route::get('faqview', [FaqController::class, 'index']); //view all
            //Route::post('faqstore', [FaqController::class, 'store']); //create new INSERT
            Route::get('faq/{id}', [FaqController::class, 'show']); //view single

            //BMI
            // Route::apiResource('bmi', BmiController::class); // Uncomment if you have a BmiController
            Route::get('bmiall', [BmiController::class, 'index']); // Uncomment if you have a BmiController
            Route::post('bmistore', [BmiController::class, 'store']); // Uncomment if you have a BmiController
            Route::get('bmi/{id}', [BmiController::class, 'show']); // Uncomment if you have a BmiController
            Route::get('bmiu/{user_id}', [BmiController::class, 'showuser']); // FKEY Uncomment if you have a BmiController


//Will Remove After Solution
// Qcat
            // Route::apiResource('qcat', QcatController::class);
            Route::get('qcatview', [QcatController::class, 'index']);
            //Route::post('qcatstore', [QcatController::class, 'store']);
            Route::get('qcat/{id}', [QcatController::class, 'show']);

            // Ques
            // Route::apiResource('ques', QuesController::class);
            Route::get('quesview', [QuesController::class, 'index']);
            //Route::post('ques', [QuesController::class, 'store']); // default store is locating
            Route::get('ques/{id}', [QuesController::class, 'show']);

            // YouTube Links Only for User to see
            // Route::apiResource('youtubelink', YoutubelinkController::class);
            Route::get('youtubelinkview', [YoutubelinkController::class, 'index']); //view all

            // YouTube Doctors Materials
            // Route::apiResource('youtubedoctor', YoutubelinkController::class);
            Route::get('youtubedoctorview', [YoutubelinkController::class, 'index']); //view all

            // Diet Charts
            // Route::apiResource('dietchart', DietChartController::class);
            Route::get('dietchartview', [DietChartController::class, 'index']); //view all
            Route::get('dietchartmy/{id}', [DietChartController::class, 'show']); //view single

            //FAQs
            // Route::apiResource('faq', FaqController::class);
            Route::get('faqview', [FaqController::class, 'index']); //view all
            //Route::post('faqstore', [FaqController::class, 'store']); //create new INSERT
            Route::get('faq/{id}', [FaqController::class, 'show']); //view single

            //Ques Answers JSON Q A by User
            // Route::apiResource('qansjson', QansjsonController::class);
            Route::post('quesans', [QansjsonController::class, 'store']); //create new INSERT
            // Route::get('qansjsonview', [QansjsonController::class, 'index']); //view all
            Route::get('qansjsonview/{userid}', [QansjsonController::class, 'show']); 

            // pdf Material for Doctors
             Route::get('drpdfmaterialview', [DrpdfmaterialController::class, 'index']);

        }); // End of User Middleware Group for User

}); // End of Auth Middleware Group

