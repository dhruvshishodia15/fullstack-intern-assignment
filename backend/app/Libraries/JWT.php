<?php

namespace App\Libraries;

use Firebase\JWT\JWT as FirebaseJWT;
use Firebase\JWT\Key;

class JWT
{
    protected $key;
    protected $algorithm;
    protected $expire;

    public function __construct()
    {
        $this->key       = getenv('JWT_SECRET_KEY') ?: 'your-secret-key-change-this';
        $this->algorithm = getenv('JWT_ALGORITHM') ?: 'HS256';
        $this->expire    = getenv('JWT_EXPIRE') ?: 3600;
    }

    public function generateToken($data)
    {
        $issuedAt   = time();
        $expire     = $issuedAt + $this->expire;
        
        $payload = [
            'iat'  => $issuedAt,
            'exp'  => $expire,
            'data' => $data,
        ];

        return FirebaseJWT::encode($payload, $this->key, $this->algorithm);
    }

    public function validateToken($token)
    {
        try {
            $decoded = FirebaseJWT::decode($token, new Key($this->key, $this->algorithm));
            return $decoded;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function getTokenData($token)
    {
        $decoded = $this->validateToken($token);
        if ($decoded) {
            return $decoded->data;
        }
        return false;
    }
}
