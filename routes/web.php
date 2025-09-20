<?php

use App\Http\Controllers\ChangePasswordController;
// Remove or comment out DashController if no longer used directly
// use App\Http\Controllers\DashController; 
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InfoUserController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ResetController;
use App\Http\Controllers\SessionsController;
// Add the new controllers
use App\Http\Controllers\AdminController; // Ensure AdminController is imported
use App\Http\Controllers\UserController;
use App\Http\Middleware\CheckUserRole;
use GuzzleHttp\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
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


Route::group(['middleware' => 'auth'], function () {
	
	Route::middleware(['checkUserRole:user'])->group(function () {
		// Use UserController for the user dashboard
		Route::get('dashboard', [UserController::class,"showdash"])->name('dashboard');
		Route::get('/login', function () {
			return view('');
		})->name('sign-up'); 
		Route::get('/filter-vergers', [App\Http\Controllers\FilterController::class, 'filter'])
		->name('filter.vergers');// Consider if this route is still needed here or if it's a typo
	
	});
	
	Route::middleware(['checkUserRole:admin'])->group(function () {
		// Use AdminController for user-management
		Route::get('/user-management',
			[AdminController::class,"showusers"])
		->name('user-management');
		Route::get('/tables',
			[AdminController::class,"showtables"]
		)->name('tables');

		Route::get("/new-user", 
			[AdminController::class,"shownewuser"]
		)->name('new-user');

		Route::post("/register", 
			[RegisterController::class,"store"]
		)->name('register');

		Route::get('/users/{user}/edit-verger', [AdminController::class, 'editUserVergerAssignment'])->name('users.editVergerAssignment');
		// Change this route:
		Route::post('/users/{user}/update-verger', [AdminController::class, 'updateUserVerger'])->name('users.updateVerger'); // Renamed for clarity
	});
	
	// Route::get('/login', function () {
	// 	return view('');
	// })->name('sign-up'); // Consider if this route is still needed here or if it's a typo
	// You might also want to define a POST route here later for handling the form submission
	// Route::post('/users/{user}/update-verger', [AdminController::class, 'updateUserVergerAssignment'])->name('users.updateVergerAssignment');
	
	
	


    Route::get('/logout', [SessionsController::class, 'destroy']);
});



Route::group(['middleware' => 'guest'], function () {
	Route::get('/',function (){
		return redirect("/login");
	})->name('home');
    Route::get('/login', [SessionsController::class, 'create']);
    Route::post('/session', [SessionsController::class, 'store']);

});

Route::get('/login', function () {
    return view('session/login-session');
})->name('login');