<?php

namespace App\Helpers;

class WordPressPasswordHelper
{
    public static function checkPassword($password, $hashedPassword)
    {
        // If the stored hash starts with '$P$', it's a WordPress hash
        if (substr($hashedPassword, 0, 3) === '$P$') {
            require_once base_path('wp-includes/class-phpass.php'); // Adjust path as needed
            $wp_hasher = new \PasswordHash(8, true);
            return $wp_hasher->CheckPassword($password, $hashedPassword);
        }

        return false;
    }
}
