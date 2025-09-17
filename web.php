<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\authcontroller;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\TimeslotController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ServiceController;




/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/*Route::get('/', function () {
   return view('welcome');
});
*/
  /*auth url*/
Route::get('/',[authcontroller::class,'login']);
Route::post('login',[authcontroller::class,'authlogin']);
Route::get('register',[authcontroller::class,'authregister']);
Route::get('logout',[authcontroller::class,'logout']);
Route::get('forgot-password',[authcontroller::class,'forgotpassword']);
Route::post('forgot-password',[authcontroller::class,'postforgotpassword']);
Route::get('reset/{token}',[authcontroller::class,'reset']);
Route::post('reset/{token}',[authcontroller::class,'postreset']);


  /*admin url*/
Route::group(['middleware'=>'admin'],function(){
Route::get('admin/dashboard',[DashboardController::class,'adminDashboard']);
Route::get('admin/admin/list',[AdminController::class,'list']);
Route::get('admin/admin/add',[AdminController::class,'add']);
Route::post('admin/admin/add',[AdminController::class,'insert']);
Route::get('admin/admin/edit/{id}',[AdminController::class,'edit']);
Route::post('admin/admin/edit/{id}',[AdminController::class,'update']);
Route::get('admin/admin/delete/{id}',[AdminController::class,'delete']);

/*admin profile*/
Route::get('profile/change_password',[UserController::class,'change_password']);
Route::post('profile/change_password',[UserController::class,'update_change_password']);
Route::get('admin/admin/my_account',[UserController::class,'MyAccount']);
Route::post('admin/admin/my_account',[UserController::class,'UpdateMyAccountAdmin']);

   // Manage Appointments
    Route::get('/appointments/manage', [AppointmentController::class, 'manage'])->name('appointments.manage');
    Route::get('/appointments/list', [AppointmentController::class, 'index'])->name('appointments.list');
    // Categories
    Route::get('admin/category/list', [CategoryController::class, 'list'])->name('admin.category.list');
    Route::get('admin/category/add', [CategoryController::class, 'add'])->name('admin.category.add');
    Route::post('admin/category/add', [CategoryController::class, 'store'])->name('admin.category.store');
    Route::get('admin/category/edit/{id}', [CategoryController::class, 'edit'])->name('admin.category.edit');
    Route::put('admin/category/edit/{id}', [CategoryController::class, 'update']);
    Route::delete('admin/category/{id}', [CategoryController::class, 'destroy'])->name('admin.category.destroy');

    // Services
Route::get('admin/service/add', [ServiceController::class, 'add'])->name('admin.service.add');
Route::post('admin/service/store', [ServiceController::class, 'store'])->name('admin.service.store');
Route::get('admin/service/list', [ServiceController::class, 'list'])->name('admin.service.list');




    Route::get('admin/service/list', [ServiceController::class, 'list'])->name('admin.service.list');
    Route::get('admin/service/add', [ServiceController::class, 'add'])->name('admin.service.add');
    Route::post('admin/service/add', [ServiceController::class, 'store'])->name('admin.service.store');
    Route::get('admin/service/edit/{id}', [ServiceController::class, 'edit'])->name('admin.service.edit');
    Route::put('admin/service/{id}', [ServiceController::class, 'update']);
    Route::delete('admin/service/{id}', [ServiceController::class, 'destroy'])->name('admin.service.destroy');

    // Timeslots
    Route::get('admin/timeslot/list', [TimeslotController::class, 'list'])->name('admin.timeslot.list');
    Route::get('admin/timeslot/add', [TimeslotController::class, 'add'])->name('admin.timeslot.add');
    Route::post('admin/timeslot/add', [TimeslotController::class, 'insert'])->name('admin.timeslot.store');
    Route::get('admin/timeslot/edit/{id}', [TimeslotController::class, 'edit'])->name('admin.timeslot.edit');
    Route::post('admin/timeslot/edit/{id}', [TimeslotController::class, 'update'])->name('admin.timeslot.update');
    Route::get('admin/timeslot/delete/{id}', [TimeslotController::class, 'delete'])->name('admin.timeslot.destroy');



      Route::post('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])
        ->name('admin.appointments.status');

    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])
        ->name('admin.appointments.destroy');

    Route::patch('/appointments/{id}/approve', [AppointmentController::class, 'approve'])
     ->name('appointments.approve');

/*  Route::get('admin/dashboard', function () {
      return view('admin.dashboard');
  });*/

  /*staff url*/
//Route::group(['middleware'=>'admin'],function(){
  Route::get('staff/dashboard',[StaffController::class,'dashboard']);
  Route::get('admin/staff/list',[StaffController::class,'list']);
  Route::get('admin/staff/add',[StaffController::class,'add']);
  Route::post('admin/staff/add',[StaffController::class,'insert']);
  Route::get('admin/staff/edit/{id}',[StaffController::class,'edit']);
  Route::post('admin/staff/edit/{id}',[StaffController::class,'update']);
  Route::get('admin/staff/delete/{id}',[StaffController::class,'delete']);

/*client url*/
  Route::get('client/dashboard',[ClientController::class,'dashboard']);
  Route::get('admin/client/list',[ClientController::class,'list']);
  Route::get('admin/client/add',[ClientController::class,'add']);
  Route::post('admin/client/add',[ClientController::class,'insert']);
  Route::get('admin/client/edit/{id}',[ClientController::class,'edit']);
  Route::post('admin/client/edit/{id}',[ClientController::class,'update']);
  Route::get('admin/client/delete/{id}',[ClientController::class,'delete']);


/*change_password*/

Route::get('admin/change_password',[UserController::class,'change_password']);
Route::post('admin/change_password',[UserController::class,'update_change_password']);
Route::get('admin/account',[UserController::class,'MyAccount']);
Route::post('admin/account',[UserController::class,'UpdateMyAccountAdmin']);
});


Route::group(['middleware'=>'staff'],function(){
  Route::get('staff/dashboard',[DashboardController::class,'staffdashboard']);
  Route::get('staff/account',[UserController::class,'MyAccount']);
  Route::post('staff/account',[UserController::class,'UpdateMyAccount']);
/*  Route::get('teacher/dashboard', function () {
      return view('admin.dashboard');
  });*/
Route::put('/appointments/{id}/confirm', [AppointmentController::class, 'confirm'])->name('appointments.confirm');
Route::put('/appointments/{id}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');


Route::get('/appointments/cancelled', [AppointmentController::class, 'cancelledappstaff'])->name('appointments.cancelled');
Route::get('/appointments/pending', [AppointmentController::class, 'pendingappstaff'])->name('appointments.pending');
Route::get('/appointments/confirmed', [AppointmentController::class, 'confirmedappstaff'])->name('appointments.confirmed');
  
Route::get('staff/change_password',[UserController::class,'change_password']);
  Route::post('staff/change_password',[UserController::class,'update_change_password']);
  
});



Route::group(['middleware'=>'client'],function(){
  Route::get('client/dashboard',[DashboardController::class,'clientDashboard']);

  Route::get('/client/dashboard', [DashboardController::class, 'dashboard'])
        ->name('client.dashboard');
 
  Route::get('client/account',[UserController::class,'MyAccount']);
  Route::post('client/account',[UserController::class,'UpdateMyAccountClient']);
/*  Route::get('student/dashboard', function () {
      return view('admin.dashboard');
  });*/
  

Route::get('/appointments/get-services/{category}', [AppointmentController::class, 'getServices']);
Route::get('/appointments/slots', [AppointmentController::class, 'getSlots'])->name('appointments.slots');
Route::post('/appointments/store', [AppointmentController::class, 'store'])->name('appointments.store');
Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');

Route::get('/my-appointments', [AppointmentController::class, 'myAppointments'])
     ->name('appointments.my');

  Route::get('/appointments/{id}/receipt', [App\Http\Controllers\AppointmentController::class, 'receipt'])
        ->name('appointments.receipt');
  
  Route::get('client/change_password',[UserController::class,'change_password']);
  Route::post('client/change_password',[UserController::class,'update_change_password']);
});

/*  Route::get('parent/dashboard', function () {
      return view('admin.dashboard');
  });*/
 
 

/*change_password*/

Route::get('profile/change_password',[UserController::class,'change_password']);
Route::post('profile/change_password',[UserController::class,'update_change_password']);
Route::get('admin/admin/my_account',[UserController::class,'MyAccount']);
Route::post('admin/admin/my_account',[UserController::class,'UpdateMyAccountAdmin']);

/*Route::middleware(['auth', 'client'])
    ->prefix('client')
    ->name('client.')
    ->group(function () {
        Route::get('/dashboard', [AppointmentController::class, 'dashboard'])->name('dashboard');
    });
*/
   /* Route::middleware(['auth'])->group(function () {
    Route::get('/client/dashboard', [App\Http\Controllers\AppointmentController::class, 'dashboard'])
        ->name('client.dashboard');
});
*/
