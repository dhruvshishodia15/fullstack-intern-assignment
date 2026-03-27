<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Libraries\JWT;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $header = $request->getHeader('Authorization');
        
        if (!$header) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON(['message' => 'No token provided']);
        }

        $token = str_replace('Bearer ', '', $header);
        
        $jwt = new JWT();
        $decoded = $jwt->validateToken($token);
        
        if (!$decoded) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON(['message' => 'Invalid or expired token']);
        }

        // Store user data in request for later use
        $request->user = $decoded->data;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
