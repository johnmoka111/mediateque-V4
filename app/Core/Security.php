<?php
namespace App\Core;

class Security {
    private static $key = 'mediatech_secret_key_2026';

    public static function encrypt($data) {
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
        $encrypted = openssl_encrypt($data, 'aes-256-cbc', self::$key, 0, $iv);
        return base64_encode($encrypted . '::' . $iv);
    }

    public static function decrypt($data) {
        $decoded = base64_decode($data);
        if (strpos($decoded, '::') === false) return false;
        list($encrypted_data, $iv) = explode('::', $decoded, 2);
        return openssl_decrypt($encrypted_data, 'aes-256-cbc', self::$key, 0, $iv);
    }

    // Shorter version for URLs if needed
    public static function hashId($id) {
        return substr(md5($id . self::$key), 0, 8) . dechex($id ^ 0xABCDEF);
    }

    public static function dehashId($hash) {
        $hex = substr($hash, 8);
        $id = hexdec($hex) ^ 0xABCDEF;
        if (self::hashId($id) === $hash) {
            return $id;
        }
        return false;
    }
}
?>
