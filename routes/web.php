<?php

use App\Http\Controllers\JobController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApplicationController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

Route::get('/', fn () => view('welcome'))->name('home');

Route::view('/about', 'about')->name('about');

Route::get('/dashboard', function () {
    $user = auth()->user();

    $notifications = collect();

    if ($user && $user->role === 'admin') {
        $notifications = $user->notifications()
            ->latest()
            ->take(10)
            ->get();
    }

    return view('dashboard', compact('notifications'));
})
->middleware(['auth', 'verified'])
->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::view('/profil', 'profile')->name('profil');

    Route::get('/profile',  [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware('auth')->group(function () {
    Route::get('/jobs',         [JobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/{job}',   [JobController::class, 'show'])->name('jobs.show');

    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])
        ->name('apply.store');

        Route::get('/my-applications', [ApplicationController::class, 'myApplications'])
        ->name('applications.mine');
});

Route::middleware(['auth', 'isAdmin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('jobs', JobController::class);

        Route::post('jobs/import', [JobController::class, 'import'])
            ->name('jobs.import');

        Route::get('jobs/import/template', function () {
            $path = storage_path('app/templates/jobs_import_template.xlsx');
            return response()->download($path, 'template_import_jobs.xlsx');
        })->name('jobs.import.template');

        Route::get('jobs/{job}/applicants', [ApplicationController::class, 'index'])
            ->name('applications.index');

        Route::put('applications/{application}', [ApplicationController::class, 'update'])
            ->name('applications.update');

        Route::get('jobs/{job}/applications/export', [ApplicationController::class, 'export'])
            ->name('applications.export');
});

Route::get('/test-mail', function () {
    Mail::raw('Ini test email dari JobPortal 🚀', function ($message) {
        $message->to('test@example.com')
                ->subject('Test Mailtrap dari JobPortal');
    });

    return 'Email test sudah dikirim.';
});

require __DIR__.'/auth.php';