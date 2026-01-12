<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Reminder;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\ChatController;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:pasien'])->group(function () {

    // PROFILE PASIEN
    Route::get('/pasien/profile/create', [\App\Http\Controllers\PatientProfileController::class, 'create'])->name('pasien.profile.create');
    Route::post('/pasien/profile', [\App\Http\Controllers\PatientProfileController::class, 'store'])->name('pasien.profile.store');
    Route::get('/pasien/profile', [\App\Http\Controllers\PatientProfileController::class, 'show'])->name('pasien.profile.show');

    // DASHBOARD PASIEN
    // Route::get('/pasien/dashboard', function () {
    //     $patient = auth()->user()->patientProfile;
    //     return view('pasien.dashboard', compact('patient'));
    // })->name('pasien.dashboard');

    Route::get('/pasien/dashboard', function () {
        $patient = auth()->user()->patientProfile;

        $journals = \App\Models\PatientJournal::where('user_id', auth()->id())
                ->orderBy('tanggal', 'desc')
                ->get();

        $reminders = \App\Models\Reminder::where('user_id', auth()->id())
                ->orderBy('tanggal', 'asc')
                ->get();

        return view('pasien.dashboard', compact('patient', 'journals','reminders'));
        })->name('pasien.dashboard');

// Reminder
// Route::get('/pasien/reminder', [ReminderController::class,'index'])->name('pasien.reminder.index');
//     Route::get('/pasien/reminder/create', [ReminderController::class,'create'])->name('pasien.reminder.create');
//     Route::post('/pasien/reminder', [ReminderController::class,'store'])->name('pasien.reminder.store');
Route::prefix('pasien')->name('pasien.')->middleware('auth')->group(function() {
    Route::get('/reminder', [ReminderController::class, 'index'])->name('reminder.index');
    Route::get('/reminder/create', [ReminderController::class, 'create'])->name('reminder.create');
    Route::post('/reminder/store', [ReminderController::class, 'store'])->name('reminder.store');
});




    // === JURNAL PASIEN ===
    Route::get('/pasien/journal', [\App\Http\Controllers\PatientJournalController::class, 'index'])->name('patient.journal.index');
    Route::get('/pasien/journal/create', [\App\Http\Controllers\PatientJournalController::class, 'create'])->name('patient.journal.create');
    Route::post('/pasien/journal', [\App\Http\Controllers\PatientJournalController::class, 'store'])->name('patient.journal.store');
});


Route::middleware(['auth', 'role:dokter'])->group(function () {
    Route::get('/dokter/dashboard', function () {
        return 'HALAMAN DOKTER';
    });
});

Route::middleware(['auth', 'role:perawat'])->group(function () {
    Route::get('/perawat/dashboard', function () {
        return 'HALAMAN PERAWAT';
    });
});

Route::middleware(['auth', 'role:apoteker'])->group(function () {
    Route::get('/apoteker/dashboard', function () {
        return 'HALAMAN APOTEKER';
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/chat/{staff}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');
});
Route::get('/chat', [ChatController::class, 'index'])->name('chat.list');



require __DIR__.'/auth.php';
