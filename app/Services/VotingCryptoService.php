<?php

namespace App\Services;

use RuntimeException;

class VotingCryptoService
{
    /**
     * 1. Membuat pasangan kunci RSA-2048 (Public & Private Key)
     */
    public function generateKeyPair(): array
    {
        $config = [
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ];

        // Deteksi otomatis file openssl.cnf di Windows / Laragon
        $possiblePaths = [
            dirname(PHP_BINARY) . DIRECTORY_SEPARATOR . 'extras' . DIRECTORY_SEPARATOR . 'ssl' . DIRECTORY_SEPARATOR . 'openssl.cnf',
            'C:\laragon\etc\ssl\openssl.cnf',
        ];

        foreach ($possiblePaths as $path) {
            if (file_exists($path)) {
                $config['config'] = $path;
                break;
            }
        }

        $res = openssl_pkey_new($config);

        if (!$res) {
            throw new RuntimeException(
                'Gagal membuat kunci RSA: ' . (openssl_error_string() ?: 'openssl.cnf tidak ditemukan.')
            );
        }

        // Wajib kirim $config juga saat export di Windows
        openssl_pkey_export($res, $privateKey, null, $config);
        $publicKey = openssl_pkey_get_details($res)['key'];

        return [
            'private_key' => $privateKey,
            'public_key'  => $publicKey,
        ];
    }

    /**
     * 2. Membentuk format data suara yang seragam (deterministik)
     * Penting agar hasil verifikasi saat audit selalu konsisten.
     */
    public function buildPayload(int $userId, int $candidateId): string
    {
        return "user:{$userId}|candidate:{$candidateId}";
    }

    /**
     * 3. Menandatangani payload suara dengan Private Key pemilih
     */
    public function signVote(string $payload, string $privateKey): string
    {
        $success = openssl_sign($payload, $signature, $privateKey, OPENSSL_ALGO_SHA256);

        if (!$success) {
            throw new RuntimeException('Gagal menandatangani suara. Pastikan Private Key valid.');
        }

        return base64_encode($signature);
    }

    /**
     * 4. Memverifikasi tanda tangan digital menggunakan Public Key pemilih
     */
    public function verifySignature(string $payload, string $signature, string $publicKey): bool
    {
        $decodedSignature = base64_decode($signature, true);
        if ($decodedSignature === false) {
            return false;
        }

        return openssl_verify($payload, $decodedSignature, $publicKey, OPENSSL_ALGO_SHA256) === 1;
    }

    /**
     * 5. Membuat rantai Hash (SHA-256) dari suara sebelumnya + data saat ini
     */
    public function generateChainHash(string $previousHash, string $payload, string $signature): string
    {
        return hash('sha256', "{$previousHash}|{$payload}|{$signature}");
    }
}
