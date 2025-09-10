<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once FCPATH . 'vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class CookieModel extends CI_Model
{
    private $secretKey;

    public function __construct()
    {
        parent::__construct();
        $this->secretKey = $this->config->item('jwt_secret') ?? 'Dhaby';
    }

    public function getCookie()
    {
        if (isset($_COOKIE['token'])) {
            $token = $_COOKIE['token'];

            try {
                $decoded = JWT::decode($token, new Key($this->secretKey, 'HS256'));
                return (array) $decoded;
            } catch (Exception $e) {
                log_message('error', 'JWT decode error: ' . $e->getMessage());
                return null;
            }
        }
        return null;
    }

    public function createCookie($username)
    {
        $payload = [
            'id_cookie' => uniqid(),
            'username' => $username,
        ];

        $jwt = JWT::encode($payload, $this->secretKey, 'HS256');

        setcookie('token', $jwt, [
            'path' => '/',
            'httponly' => true,
        ]);
    }

    public function deleteCookie()
    {
        setcookie('token', '', [
            'path' => '/',
            'httponly' => true,
        ]);
    }

}
