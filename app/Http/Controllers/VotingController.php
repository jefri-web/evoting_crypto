<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Vote;
use App\Services\VotingCryptoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VotingController extends Controller
{
    // 1. Halaman utama pemungutan suara
    public function index()
    {
        $candidates = Candidate::orderBy('number')->get();
        $user = Auth::user();
        $userVote = $user->vote; // null jika belum memilih

        return view('voting.index', compact('candidates', 'user', 'userVote'));
    }

    // 2. Unduh Private Key (.pem) setelah registrasi
    public function downloadPrivateKey()
    {
        $privateKey = session('new_private_key');

        if (!$privateKey) {
            return redirect()->route('voting.index')
                ->with('error', 'Private Key sudah diunduh atau tidak tersedia di sesi ini.');
        }

        // Hapus dari session setelah diambil agar tidak tersimpan di server
        session()->forget('new_private_key');

        $filename = 'private_key_user_' . Auth::id() . '.pem';

        return response($privateKey)
            ->header('Content-Type', 'application/x-pem-file')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    // 3. Proses kirim suara (Tanda Tangan Digital + Hash Chaining)
    public function store(Request $request, VotingCryptoService $crypto)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->has_voted) {
            return back()->with('error', 'Anda sudah menggunakan hak suara.');
        }

        $request->validate([
            'candidate_id' => ['required', 'exists:candidates,id'],
            'private_key'  => ['required', 'file', 'max:512'], // File .pem
        ]);

        $privateKeyContent = file_get_contents($request->file('private_key')->getRealPath());
        $payload = $crypto->buildPayload($user->id, (int) $request->candidate_id);

        try {
            // Tanda tangani suara menggunakan Private Key yang diunggah
            $signature = $crypto->signVote($payload, $privateKeyContent);
        } catch (\Throwable $e) {
            return back()->with('error', 'File Private Key tidak valid atau rusak.');
        }

        // Pastikan Private Key cocok dengan Public Key milik user di database
        if (!$crypto->verifySignature($payload, $signature, $user->public_key)) {
            return back()->with('error', 'Verifikasi gagal! Private Key ini bukan milik akun Anda.');
        }

        // Simpan suara secara atomik agar rantai hash tidak bertabrakan
        DB::transaction(function () use ($user, $request, $crypto, $payload, $signature) {
            $lastVote = Vote::latest('id')->lockForUpdate()->first();

            // Jika ini suara pertama, previous_hash adalah 64 angka nol (Genesis Hash)
            $previousHash = $lastVote ? $lastVote->current_hash : str_repeat('0', 64);
            $currentHash  = $crypto->generateChainHash($previousHash, $payload, $signature);

            Vote::create([
                'user_id'           => $user->id,
                'candidate_id'      => $request->candidate_id,
                'digital_signature' => $signature,
                'previous_hash'     => $previousHash,
                'current_hash'      => $currentHash,
            ]);

            $user->update(['has_voted' => true]);
        });

        return redirect()->route('voting.index')
            ->with('success', 'Suara Anda berhasil ditandatangani secara digital dan tercatat di rantai hash!');
    }
}
