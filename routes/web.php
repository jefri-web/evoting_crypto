<?php

use App\Http\Controllers\AuditController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VotingController;
use App\Models\Candidate;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// >>> TARUH DI SINI (menggantikan Route::get('/dashboard') yang lama) <<<
Route::get('/dashboard', function () {
    $totalVoters = User::where('role', 'voter')->count();
    $totalCandidates = Candidate::count();
    $totalVotes = Vote::count();
    $participationRate = $totalVoters > 0 ? round(($totalVotes / $totalVoters) * 100, 1) : 0;

    return view('dashboard', compact(
        'totalVoters',
        'totalCandidates',
        'totalVotes',
        'participationRate'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/voting', [VotingController::class, 'index'])->name('voting.index');
    Route::post('/voting', [VotingController::class, 'store'])->name('voting.store');
    Route::get('/voting/download-key', [VotingController::class, 'downloadPrivateKey'])->name('voting.download-key');
    Route::get('/audit', [AuditController::class, 'index'])->name('audit.index');
    Route::resource('candidates', CandidateController::class)->except(['show']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
