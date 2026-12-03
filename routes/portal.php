
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{PortalController, AdminCourseController, AdminStaffController};
use App\Models\{Course, Message};

// Public website routes
Route::view('/', 'portal.home')->name('home');

Route::get('/courses', [PortalController::class, 'courses'])->name('courses');

Route::get('/courses/{course}', [PortalController::class, 'course'])->name('courses.show');

Route::get('/staff', [PortalController::class, 'staff'])->name('staff');

Route::view('/admissions', 'portal.admissions');

Route::view('/social', 'portal.social');

Route::view('/contact', 'portal.contact');

Route::post('/contact', [PortalController::class, 'contact'])
    ->middleware('throttle:10,1');

Route::view('/offline', 'portal.offline');

// JSON API
Route::get('/api/courses', fn() =>
    response()->json(Course::orderBy('code')->get())
);

// Protected administration routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::view('/', 'portal.admin.home')->name('home');

    // Manage courses
    Route::resource('courses', AdminCourseController::class)->except('show');

    // Display staff members
    Route::get('/staff', [AdminStaffController::class, 'index'])
        ->name('staff.index');

    // Add staff member
    Route::post('/staff', [AdminStaffController::class, 'store'])
        ->name('staff.store');

    // Open edit staff page
    Route::get('/staff/{staff}/edit', [AdminStaffController::class, 'edit'])
        ->name('staff.edit');

    // Update staff information
    Route::put('/staff/{staff}', [AdminStaffController::class, 'update'])
        ->name('staff.update');

    // Delete staff member
    Route::delete('/staff/{staff}', [AdminStaffController::class, 'destroy'])
        ->name('staff.destroy');

    // Display contact messages
    Route::get('/messages', fn() =>
        view('portal.admin.messages', [
            'messages' => Message::orderByDesc('created_at')
                ->orderByDesc('id')->get()
        ])
    )->name('messages');

});

