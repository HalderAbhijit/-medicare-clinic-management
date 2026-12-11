<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ContactController;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\DoctorController as AdminDoctorController;
use App\Http\Controllers\Admin\DoctorAvailabilityController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\ClinicSettingController;
use App\Http\Controllers\Admin\UserController;

use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\BillingController;
use App\Http\Controllers\Admin\PaymentController;

use App\Http\Controllers\Admin\PaymentReceiptController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\ProfitLossController;


/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
*/

Route::get('/', HomeController::class)->name('home');

Route::view('/about', 'public.about')->name('about');

Route::get('/services', [ServiceController::class, 'index'])
    ->name('services.index');

Route::get('/services/{slug}', [ServiceController::class, 'show'])
    ->name('services.show');

Route::get('/doctors', [DoctorController::class, 'index'])
    ->name('doctors.index');

Route::get('/doctors/{slug}', [DoctorController::class, 'show'])
    ->name('doctors.show');

Route::get('/appointments/available-slots', [AppointmentController::class, 'availableSlots'])
    ->name('appointments.available-slots');

Route::get('/appointments/book', [AppointmentController::class, 'create'])
    ->name('appointments.create');

Route::post('/appointments/book', [AppointmentController::class, 'store'])
    ->name('appointments.store');

// Public Contact Page
Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');


/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('guest')->group(function () {

        Route::get('/login', [AuthController::class, 'showLogin'])
            ->name('login');

        Route::post('/login', [AuthController::class, 'login'])
            ->name('login.submit');

    });


    /*
    |--------------------------------------------------------------------------
    | Protected Admin Routes
    |--------------------------------------------------------------------------
    */

    Route::middleware('admin')->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Logout
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');


        // Appointment Management
        Route::get('/appointments', [AdminAppointmentController::class, 'index'])
            ->name('appointments.index');

        Route::get('/appointments/{appointment}', [AdminAppointmentController::class, 'show'])
            ->name('appointments.show');

        Route::post('/appointments/{appointment}/confirm', [AdminAppointmentController::class, 'confirm'])
            ->name('appointments.confirm');

        Route::post('/appointments/{appointment}/cancel', [AdminAppointmentController::class, 'cancel'])
            ->name('appointments.cancel');


        // Doctor Management
        Route::resource('doctors', AdminDoctorController::class)
            ->except(['destroy', 'show']);

        Route::patch('/doctors/{doctor}/toggle-status', [AdminDoctorController::class, 'toggleStatus'])
            ->name('doctors.toggle-status');

        Route::get('/doctors/{doctor}/availability', [DoctorAvailabilityController::class, 'edit'])
            ->name('doctors.availability.edit');

        Route::put('/doctors/{doctor}/availability', [DoctorAvailabilityController::class, 'update'])
            ->name('doctors.availability.update');


        // Service Management
        Route::resource('services', AdminServiceController::class)
            ->except(['destroy', 'show']);

        Route::patch('/services/{service}/toggle-status', [AdminServiceController::class, 'toggleStatus'])
            ->name('services.toggle-status');


        // Patient Enquiry Management
        Route::get('/enquiries', [EnquiryController::class, 'index'])
            ->name('enquiries.index');

        Route::get('/enquiries/{enquiry}', [EnquiryController::class, 'show'])
            ->name('enquiries.show');

        Route::put('/enquiries/{enquiry}', [EnquiryController::class, 'update'])
            ->name('enquiries.update');

        Route::delete('/enquiries/{enquiry}', [EnquiryController::class, 'destroy'])
            ->name('enquiries.destroy');


        // FAQ Management
        Route::resource('faqs', FaqController::class)
            ->except(['show']);

        Route::patch('/faqs/{faq}/toggle-status', [FaqController::class, 'toggleStatus'])
            ->name('faqs.toggle-status');


        // Clinic Settings
        Route::get('/settings', [ClinicSettingController::class, 'index'])
            ->name('settings.index');

        Route::put('/settings', [ClinicSettingController::class, 'update'])
            ->name('settings.update');

        // User Management
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/create', [UserController::class, 'create'])
            ->name('users.create');

        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');

        Route::get('/users/{user}/edit', [UserController::class, 'edit'])
            ->name('users.edit');

        Route::put('/users/{user}', [UserController::class, 'update'])
            ->name('users.update');

        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
            ->name('users.toggle-status');

        Route::get('/users/{user}', [UserController::class, 'show'])
            ->name('users.show');

        // Patient Management
        Route::get('/patients', [PatientController::class, 'index'])
            ->name('patients.index');

        Route::get('/patients/create', [PatientController::class, 'create'])
            ->name('patients.create');

        Route::post('/patients', [PatientController::class, 'store'])
            ->name('patients.store');

        Route::get('/patients/{patient}/edit', [PatientController::class, 'edit'])
            ->name('patients.edit');

        Route::put('/patients/{patient}', [PatientController::class, 'update'])
            ->name('patients.update');

        Route::patch('/patients/{patient}/toggle-status', [PatientController::class, 'toggleStatus'])
            ->name('patients.toggle-status');

        Route::get('/patients/{patient}', [PatientController::class, 'show'])
            ->name('patients.show');

        // Profit & Loss Management
        Route::get('/profit-loss', [ProfitLossController::class, 'index'])
            ->name('profit-loss.index');

        // Profit & Loss PDF Report
        Route::get('/profit-loss/pdf', [ProfitLossController::class, 'downloadPdf'])
            ->name('profit-loss.pdf');

        // Profit & Loss Excel Report
        Route::get('/profit-loss/excel', [ProfitLossController::class, 'downloadExcel'])
            ->name('profit-loss.excel');

        // Billing & Invoice Management
        Route::get('/billing', [BillingController::class, 'index'])
            ->name('billing.index');

        // Financial Report PDF — register before dynamic invoice routes.
        Route::get('/billing/financial-report/pdf', [
            BillingController::class,
            'downloadFinancialReportPdf'
        ])->name('billing.financial-report.pdf');

        // Individual Invoice Details
        Route::get('/billing/{invoice}', [BillingController::class, 'show'])
            ->name('billing.show');

        // Individual Invoice PDF
        Route::get('/billing/{invoice}/pdf', [BillingController::class, 'downloadPdf'])
            ->name('billing.pdf');

        // Payment Management
        Route::post('/billing/{invoice}/payments', [PaymentController::class, 'store'])
            ->name('billing.payments.store');

        Route::post('/billing/{invoice}/payments/{payment}/reverse', [PaymentController::class, 'reverse'])
            ->name('billing.payments.reverse');

        Route::get('/payments/{payment}/receipt', [PaymentReceiptController::class, 'show'])
            ->name('payments.receipt');

        Route::get('/payments/{payment}/receipt/pdf', [PaymentReceiptController::class, 'downloadPdf'])
            ->name('payments.receipt.pdf');

        Route::post('/billing/{invoice}/cancel', [BillingController::class, 'cancel'])
            ->name('billing.cancel');

        Route::get('/billing/financial-report/pdf', [
            BillingController::class,
            'downloadFinancialReportPdf'
        ])->name('billing.financial-report.pdf');

        Route::get('/billing/financial-report/excel', [
            BillingController::class,
            'downloadFinancialReportExcel'
        ])->name('billing.financial-report.excel');

        // Expense Management
        Route::get('/expenses', [ExpenseController::class, 'index'])
            ->name('expenses.index');

        Route::get('/expenses/create', [ExpenseController::class, 'create'])
            ->name('expenses.create');

        Route::post('/expenses', [ExpenseController::class, 'store'])
            ->name('expenses.store');

        // Expense Financial Report PDF
        Route::get('/expenses/financial-report/pdf', [
            ExpenseController::class,
            'downloadFinancialReportPdf'
        ])->name('expenses.financial-report.pdf');

        // Expense Financial Report Excel
        Route::get('/expenses/financial-report/excel', [
            ExpenseController::class,
            'downloadFinancialReportExcel'
        ])->name('expenses.financial-report.excel');

        Route::get('/expenses/{expense}', [ExpenseController::class, 'show'])
            ->name('expenses.show');

        Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])
            ->name('expenses.edit');

        Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])
            ->name('expenses.update');

        Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])
            ->name('expenses.destroy');

    });

});