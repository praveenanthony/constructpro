<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DailyController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\WorkerController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\QuantitationController;
use App\Http\Controllers\PasswordResetController;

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

Route::get('/', function () {
    // return redirect()->route('login');
    return view('user.home');
})->name('home');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'create'])->name('register.create');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
Route::get('/password-reset', [PasswordResetController::class, 'otpView'])->name('password.otp');
Route::post('/password-reset', [PasswordResetController::class, 'resetPassword'])->name('password.reset');
Route::get('/password-reset-form', [PasswordResetController::class, 'resetForm'])->name('password.reset.form');
Route::post('/password-update', [PasswordResetController::class, 'updatePassword'])->name('password.update');

// admin
Route::middleware(['auth', 'check.position:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');

    Route::get('/projects', [ProjectController::class, 'index'])->name('projects');
    Route::get('/project/add', [ProjectController::class, 'create'])->name('project.add');
    Route::post('/project/add', [ProjectController::class, 'store'])->name('project.store');
    Route::get('/project/view/{id}', [ProjectController::class, 'view'])->name('project.view');
    Route::post('/project/view/{id}', [ProjectController::class, 'memberUpdate'])->name('project.update');

    Route::get('/admin/invoices/{id}', [InvoiceController::class, 'index'])->name('invoices');
    Route::post('/admin/invoice', [InvoiceController::class, 'store'])->name('invoices.store');
    Route::get('/admin/print/{id}', [InvoiceController::class, 'print'])->name('print');

    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees');
    Route::get('/employee/add', [EmployeeController::class, 'create'])->name('employee.add');
    Route::post('/employee/add', [EmployeeController::class, 'store'])->name('employee.store');
    Route::post('/employee/update', [EmployeeController::class, 'update'])->name('employee.update');
    Route::get('/employee/view/{id}', [EmployeeController::class, 'view'])->name('employee.view');
    Route::get('/employee/delete/{id}', [EmployeeController::class, 'delete'])->name('employee.delete');

    Route::get('/clients', [ClientController::class, 'index'])->name('clients');
    Route::get('/client/add', [ClientController::class, 'create'])->name('client.add');
    Route::post('/client/add', [ClientController::class, 'store'])->name('client.store');
    Route::get('/client/view/{id}', [ClientController::class, 'view'])->name('client.view');

});

// quality_supervisor
Route::middleware(['auth', 'check.position:admin,quality_supervisor'])->group(function () {
    Route::get('/project/plan/{id}', [ProjectController::class, 'plan'])->name('project.plan');
    Route::post('/projects/upload-estimate', [ProjectController::class, 'uploadEstimate'])->name('projects.upload_estimate');
    Route::get('/qualitysupervisor/projects', [ProjectController::class, 'qualitySupervisor'])->name('qualitysupervisor.projects');
    Route::get('/qualitysupervisor/project/view/{id}', [ProjectController::class, 'qualitySupervisorView'])->name('qualitysupervisor.project.view');

    Route::get('/quality-supervisor/dashboard', [DashboardController::class, 'qualitySupervisor'])->name('quality_supervisor.dashboard');
});

// supervisor
Route::middleware(['auth', 'check.position:admin,supervisor'])->group(function () {
    Route::get('/supervisor/dashboard', [DashboardController::class, 'supervisor'])->name('supervisor.dashboard');

    Route::get('/supervisor/projects', [ProjectController::class, 'supervisor'])->name('supervisor.projects');
    Route::get('/supervisor/project/view/{id}', [ProjectController::class, 'supervisorView'])->name('supervisor.project.view');
    Route::get('/supervisor/project/update/{id}', [ProjectController::class, 'supervisorUpdate'])->name('supervisor.project.update');
    Route::post('/activity/add', [ProjectController::class, 'addActivity'])->name('new.activity.store');

    Route::post('/workers/update-rates', [WorkerController::class, 'updateRates'])->name('workers.updateRates');

    Route::post('/daily/update', [DailyController::class, 'update'])->name('daily.update');
});

Route::middleware(['auth'])->group(function () {

    Route::post('/client/update', [ClientController::class, 'update'])->name('client.update');
    Route::get('/client/delete/{id}', [ClientController::class, 'delete'])->name('client.delete');


    Route::get('/equipment', [EquipmentController::class, 'index'])->name('equipments');
    Route::post('/equipment', [EquipmentController::class, 'addName'])->name('equipment.name');
    Route::post('/equipment-name/update/{id}', [EquipmentController::class, 'updateName'])->name('equipment.name.update');
    Route::get('/equipment/add', [EquipmentController::class, 'create'])->name('equipment.add');
    Route::post('/equipment/add', [EquipmentController::class, 'store'])->name('equipment.store');
    Route::get('/equipment/view/{id}', [EquipmentController::class, 'view'])->name('equipment.view');
    Route::post('/equipment/update', [EquipmentController::class, 'update'])->name('equipment.update');
    Route::get('/equipment/delete/{id}', [EquipmentController::class, 'delete'])->name('equipment.delete');
    Route::get('/equipment/name', [EquipmentController::class, 'nameList'])->name('equipment.names');
    Route::get('/equipment/name/delete/{id}', [EquipmentController::class, 'nameDelete'])->name('equipment.name.delete');
    
    Route::get('/settings', [SettingController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::get('/support', [SettingController::class, 'support'])->name('support');
    Route::get('/notification', [SettingController::class, 'notification'])->name('notification');

    Route::post('/projects/upload-expenses', [ProjectController::class, 'uploadExpenses'])->name('projects.upload_expenses');

    Route::get('/documents', [DocumentController::class, 'index'])->name('documents');
    Route::get('/document/add', [DocumentController::class, 'create'])->name('document.add');
    Route::post('/document/add', [DocumentController::class, 'store'])->name('document.store');
    Route::get('/documents/{id}', [DocumentController::class, 'delete'])->name('document.delete');
    Route::get('/documents/view/{id}', [DocumentController::class, 'view'])->name('document.view');
    Route::post('/documents/update', [DocumentController::class, 'update'])->name('document.update');

    Route::get('quantitation', [QuantitationController::class, 'index'])->name('quantitation');
    Route::get('/quantitation/view/{id}', [QuantitationController::class, 'view'])->name('quantitation.view');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    Route::get('/reports/project', [ReportController::class, 'project'])->name('reports.project');
    Route::get('/reports/expenses', [ReportController::class, 'expenses'])->name('reports.expenses');
    Route::get('/reports/project/view', [ReportController::class, 'projectView'])->name('reports.project.view');
    Route::get('/reports/expenses/view', [ReportController::class, 'expensesView'])->name('reports.expenses.view');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/user/dashboard', [UserController::class, 'index'])->name('user.dashboard');
    Route::get('/user/project', [UserController::class, 'project'])->name('user.project');
    Route::get('/user/project/view/{id}', [UserController::class, 'projectView'])->name('user.project.view');
    Route::get('/user/support', [UserController::class, 'support'])->name('user.support');
    Route::get('/user/setting', [UserController::class, 'setting'])->name('user.setting');
    Route::get('/user/document', [UserController::class, 'document'])->name('user.document');

    // ajax
    Route::get('/clients/{id}', [ClientController::class, 'getClient']);
});
