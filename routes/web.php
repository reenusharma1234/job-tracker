<?php

use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\ProfileController;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $jobs = JobApplication::where('user_id', auth()->id())->get();

    $applied = $jobs->where('status', 'applied')->count();
    $interview = $jobs->where('status', 'interview')->count();
    $offer = $jobs->where('status', 'offer')->count();
    $rejected = $jobs->where('status', 'rejected')->count();

    return view('dashboard', [
        'total' => $jobs->count(),
        'applied' => $applied,
        'interview' => $interview,
        'offer' => $offer,
        'rejected' => $rejected,
        'chartData' => [$applied, $interview, $offer, $rejected],
        'upcoming' => $jobs->where('interview_date', '>=', now()->toDateString())->sortBy('interview_date'),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('applications', JobApplicationController::class)->except('show');
});

require __DIR__.'/auth.php';
Route::view('/tips', 'tips')->middleware('auth')->name('tips');