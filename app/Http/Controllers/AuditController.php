<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Vote;
use App\Services\VotingCryptoService;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    public function index(Request $request, VotingCryptoService $crypto)
    {
        // 1. Ambil seluruh suara urut dari yang pertama masuk
        $votes = Vote::with(['user', 'candidate'])->orderBy('id')->get();

        // 2. Hitung perolehan suara per kandidat
        $candidates = Candidate::withCount('votes')->orderBy('number')->get();
        $totalVotes = $votes->count();

        // 3. Proses Audit Kriptografi (Verifikasi RSA + Rantai Hash SHA-256)
        $auditResults = [];
        $expectedPrevHash = str_repeat('0', 64);
        $isChainValid = true;

        foreach ($votes as $vote) {
            $payload = $crypto->buildPayload($vote->user_id, $vote->candidate_id);

            // Cek 1: Apakah tanda tangan RSA cocok dengan Public Key pemilih?
            $signatureValid = $crypto->verifySignature(
                $payload,
                $vote->digital_signature,
                $vote->user->public_key
            );

            // Cek 2: Apakah previous_hash menyambung dengan suara sebelumnya?
            $prevHashValid = ($vote->previous_hash === $expectedPrevHash);

            // Cek 3: Apakah current_hash cocok jika dihitung ulang?
            $recalculatedHash = $crypto->generateChainHash(
                $vote->previous_hash,
                $payload,
                $vote->digital_signature
            );
            $currentHashValid = ($vote->current_hash === $recalculatedHash);

            $rowValid = $signatureValid && $prevHashValid && $currentHashValid;

            if (!$rowValid) {
                $isChainValid = false;
            }

            $auditResults[] = [
                'vote'               => $vote,
                'signature_valid'    => $signatureValid,
                'prev_hash_valid'    => $prevHashValid,
                'current_hash_valid' => $currentHashValid,
                'is_valid'           => $rowValid,
            ];

            // Siapkan hash saat ini untuk dibandingkan dengan suara berikutnya
            $expectedPrevHash = $vote->current_hash;
        }

        // 4. Fitur Pencarian Resi Hash
        $searchHash = trim((string) $request->query('hash'));
        $foundVote = null;

        if ($searchHash !== '') {
            foreach ($auditResults as $row) {
                if ($row['vote']->current_hash === $searchHash) {
                    $foundVote = $row;
                    break;
                }
            }
        }

        return view('audit.index', compact(
            'candidates',
            'totalVotes',
            'auditResults',
            'isChainValid',
            'searchHash',
            'foundVote'
        ));
    }
}
