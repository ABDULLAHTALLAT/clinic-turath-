<?php

use App\Http\Controllers\{AppointmentController, AuthController, DashboardController, DoctorController, InventoryController, InvoiceController, MedicalRecordController, NotificationController, PatientController, PrescriptionController, ProfileController, SearchController, SettingController, SupplyRequestController, UserController};
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::middleware(\App\Http\Middleware\SiteLocale::class)->group(function () {
    Route::view('/', 'company.home')->name('home');
    Route::view('/services', 'company.services')->name('services');
    Route::view('/about', 'company.about')->name('about');
    Route::view('/contact', 'company.contact')->name('contact');
    Route::post('/contact', [\App\Http\Controllers\ContactController::class, 'send'])->middleware('throttle:5,1')->name('contact.send');
});
Route::get('/lang/{locale}', function (string $locale) {
    abort_unless(array_key_exists($locale, ui_languages()), 404);
    session(['locale' => $locale]);
    request()->user()?->forceFill(['locale' => $locale])->save();

    return back();
})->name('lang');
Route::get('/privacy', fn () => view('privacy.index'))->name('privacy');
Route::get('/u/{token}', [\App\Http\Controllers\PatientUploadController::class, 'show'])->middleware('throttle:30,1')->name('upload.show');
Route::post('/u/{token}', [\App\Http\Controllers\PatientUploadController::class, 'store'])->middleware('throttle:10,1')->name('upload.store');
Route::get('/lab/{token}', [\App\Http\Controllers\LabUploadController::class, 'show'])->middleware('throttle:30,1')->name('lab.show');
Route::post('/lab/{token}', [\App\Http\Controllers\LabUploadController::class, 'store'])->middleware('throttle:20,1')->name('lab.store');
Route::get('/designs', [SiteController::class, 'landing'])->name('demos');
Route::get('/clinic', [SiteController::class, 'clinic'])->name('clinic');
Route::get('/demo/{specialty}/{layout}', [SiteController::class, 'preview'])->name('site.preview');
Route::get('/c/{slug}', [SiteController::class, 'show'])->name('site.show');
Route::get('/c/{slug}/slots', [SiteController::class, 'slots'])->middleware('throttle:60,1')->name('site.slots');
Route::post('/c/{slug}/book', [SiteController::class, 'book'])->middleware('throttle:5,1')->name('site.book');
Route::get('/t/{id}', [SiteController::class, 'template'])->name('site.template');

Route::middleware('guest')->group(function () {
    Route::middleware(\App\Http\Middleware\SiteLocale::class)->group(function () {
        $otp = \App\Http\Controllers\OtpController::class;
        Route::view('/register', 'company.register')->name('register');
        Route::post('/register', [$otp, 'register'])->middleware('throttle:5,1');
        Route::get('/verify', [$otp, 'show'])->name('otp.show');
        Route::post('/verify', [$otp, 'verify'])->middleware('throttle:10,1')->name('otp.verify');
        Route::post('/verify/resend', [$otp, 'resend'])->middleware('throttle:3,1')->name('otp.resend');
    });
    Route::view('/login', 'auth.login')->name('login');
    $pw = \App\Http\Controllers\PasswordController::class;
    Route::view('/forgot-password', 'auth.forgot')->name('password.request');
    Route::post('/forgot-password', [$pw, 'email'])->middleware('throttle:3,1')->name('password.email');
    Route::get('/reset-password/{token}', [$pw, 'edit'])->name('password.reset');
    Route::post('/reset-password', [$pw, 'update'])->middleware('throttle:5,1')->name('password.update');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:8,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::middleware('role:doctor')->group(function () {
        Route::get('/booking-settings', [\App\Http\Controllers\BookingSettingController::class, 'edit'])->name('booking.edit');
        Route::post('/booking-settings', [\App\Http\Controllers\BookingSettingController::class, 'update'])->name('booking.update');
    });
    Route::get('/my-site', [SiteController::class, 'my'])->name('site.my');
    Route::post('/my-site', [SiteController::class, 'save'])->name('site.save');
});

Route::middleware(['auth', \App\Http\Middleware\SiteLocale::class])->group(function () {
    Route::get('/setup', [\App\Http\Controllers\SetupController::class, 'show'])->name('setup');
    Route::post('/setup', [\App\Http\Controllers\SetupController::class, 'save'])->name('setup.save');
});

Route::middleware(['auth', \App\Http\Middleware\StaffOnly::class])->group(function () {
    Route::middleware('role:admin')->group(function () {
        Route::get('/inbox', [\App\Http\Controllers\ContactController::class, 'inbox'])->name('inbox');
        Route::post('/inbox/{message}/reply', [\App\Http\Controllers\ContactController::class, 'reply'])->middleware('throttle:20,1')->name('inbox.reply');
        Route::post('/inbox/email', [\App\Http\Controllers\ContactController::class, 'email'])->name('inbox.email');
    });
    Route::post('/patients/{patient}/upload-link', [\App\Http\Controllers\PatientFileController::class, 'link'])->name('patients.upload-link');
    Route::post('/patients/{patient}/files', [\App\Http\Controllers\PatientFileController::class, 'store'])->name('files.store');
    Route::get('/files/{file}', [\App\Http\Controllers\PatientFileController::class, 'download'])->middleware('role:doctor')->name('files.download');
    Route::delete('/files/{file}', [\App\Http\Controllers\PatientFileController::class, 'destroy'])->middleware('role:doctor')->name('files.destroy');
    Route::middleware('role:admin')->controller(\App\Http\Controllers\LabController::class)->group(function () {
        Route::get('/labs', 'index')->name('labs.index');
        Route::post('/labs', 'store')->name('labs.store');
        Route::patch('/labs/{lab}', 'toggle')->name('labs.toggle');
        Route::put('/labs/{lab}', 'renew')->name('labs.renew');
    });
    Route::get('/audit', \App\Http\Controllers\AuditController::class)->middleware('role:admin')->name('audit.index');
    Route::post('/patients/{patient}/message', [\App\Http\Controllers\MessageController::class, 'send'])->middleware('throttle:10,1')->name('patients.message');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/search', SearchController::class)->name('search');

    Route::get('patients/export', [PatientController::class, 'export'])->name('patients.export');
    Route::get('patients/{patient}/calendar', [PatientController::class, 'calendar'])->name('patients.calendar');
    Route::get('patients/{patient}/papers', [PatientController::class, 'papers'])->name('patients.papers');
    Route::resource('patients', PatientController::class);

    Route::get('appointments-slots', [AppointmentController::class, 'slots'])->name('appointments.slots');
    Route::resource('appointments', AppointmentController::class)->except('show');
    Route::patch('appointments/{appointment}/status', [AppointmentController::class, 'status'])->name('appointments.status');

    Route::middleware('role:doctor')->group(function () {
        Route::resource('prescriptions', PrescriptionController::class);
        Route::resource('records', MedicalRecordController::class);
    });

    Route::middleware('role:receptionist')->group(function () {
        Route::post('invoices/{invoice}/pay', [InvoiceController::class, 'pay'])->name('invoices.pay');
        Route::resource('invoices', InvoiceController::class);
    });

    Route::resource('inventory', InventoryController::class)->except('show');
    Route::patch('inventory/{inventory}/adjust', [InventoryController::class, 'adjust'])->name('inventory.adjust');

    Route::get('supply', [SupplyRequestController::class, 'index'])->name('supply.index');
    Route::post('supply', [SupplyRequestController::class, 'store'])->name('supply.store');
    Route::patch('supply/{supply}', [SupplyRequestController::class, 'update'])->name('supply.update');
    Route::delete('supply/{supply}', [SupplyRequestController::class, 'destroy'])->name('supply.destroy');

    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');
    Route::delete('notifications/clear', [NotificationController::class, 'clear'])->name('notifications.clear');
    Route::get('notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');

    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('role:admin')->group(function () {
        Route::resource('doctors', DoctorController::class)->except('show');
        Route::resource('users', UserController::class)->except('show');
        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    });
});

Route::bind('user', fn ($id) => \App\Models\User::where('clinic_id', clinic_id())->findOrFail($id));
