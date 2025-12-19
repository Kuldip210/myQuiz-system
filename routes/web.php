<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\McqController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;


Route::get('/',[UserController::class,'welcome']);
Route::get('user-quiz-list/{id}/{category}',[UserController::class,'userQuizList']);
Route::get('start-quiz/{id}/{name}',[UserController::class,'startQuiz']);
// Route::view('user-signup','user-signup');
Route::post('user-signup',[UserController::class,'userSignup']);
Route::get('user-logout',[UserController::class,'userLogout']);
Route::get('user-signup-quiz',[UserController::class,'userSignupQuiz']);
Route::get('user-categories',[UserController::class,'userCategories']);

Route::get('certificate',[UserController::class,'certificate']);
Route::get('/download-certificate',[UserController::class,'downloadCertificate']);


Route::get('user-login',function(){
   if(!session()->has('user')){
    return view('user-login');
   }else{
    return redirect('/');
   }
});

Route::get('user-signup',function(){
   if(!session()->has('user')){
    return view('user-signup');
   }else{
    return redirect('/');
   }
});

// Route::view('user-login','user-login');
Route::post('user-login',[UserController::class,'userLogin']);
Route::get('user-login-quiz',[UserController::class,'userLoginQuiz']);
Route::get('search-quiz',[UserController::class,'searchQuiz']);

Route::get('verify-user/{email}',[UserController::class,'verifyUser']);


// Forgot password - Step 1: show form
Route::view('user-forgot-password', 'user-forgot-password');

// Step 2: send reset link email
Route::post('user-forgot-password', [UserController::class, 'UserForgotPassword']);

// Step 3: when user clicks the email link
Route::get('user-forgot-password/{email}', [UserController::class, 'userResetForgotPassword']);

// Step 4: set new password
Route::post('user-set-forgot-password', [UserController::class, 'userSetForgotPassword']);


Route::middleware('CheckUserAuth')->group(function() {
Route::get('user-details',[UserController::class,'userDetails']);
Route::post('submit-next/{id}',[UserController::class,'submitAndNext']);
Route::get('mcq/{id}/{name}',[UserController::class,'mcq']);
Route::get('/quiz-result/{recordId}', [UserController::class, 'showQuizResult']);
Route::get('/reattempt-quiz/{quizId}', [UserController::class, 'reattemptQuiz']);

// Route to start or continue a quiz
Route::get('/start-quiz/{quizId}', [UserController::class, 'startQuiz'])->name('start-quiz');





});

Route::get('index',function(){
    return view('layouts.index');
});

Route::view('admin-login','admin-login');
Route::post('admin-login',[AdminController::class,'login']);




Route::middleware('CheckAdminAuth')->group(function() {

Route::get('dashboard',[AdminController::class,'dashboard']);
Route::get('admin-categories',[AdminController::class,'categories']);
Route::get('admin-logout',[AdminController::class,'logout']);
Route::post('add-category',[AdminController::class,'addCategory']);
Route::get('category/delete/{id}',[AdminController::class,'deleteCategory']);
Route::get('add-quiz',[AdminController::class,'addQuiz']);
Route::post('add-mcq',[AdminController::class,'addMCQs']);
Route::get('end-quiz',[AdminController::class,'endQuiz']);
Route::get('/show-quiz/{id}/{name}',[AdminController::class,'showQuiz']);
Route::delete('quiz/delete/{id}', [App\Http\Controllers\AdminController::class, 'deleteQuiz']);
Route::get('quiz-list/{id}/{category}',[AdminController::class,'quizList']);
Route::get('/edit-mcq/{id}', [McqController::class, 'edit']);
Route::post('/update-mcq/{id}', [McqController::class, 'update']);

});
