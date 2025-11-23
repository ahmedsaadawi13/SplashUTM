<?php
// FILE: /app/helpers/ShortCodeHelper.php

class ShortCodeHelper {
    private static $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

    public static function generate($length = 6) {
        $shortcode = '';
        $max = strlen(self::$characters) - 1;

        for ($i = 0; $i < $length; $i++) {
            $shortcode .= self::$characters[random_int(0, $max)];
        }

        return $shortcode;
    }

    public static function generateUnique($length = 6, $maxAttempts = 10) {
        require_once dirname(__DIR__) . '/models/ShortLinkModel.php';
        $shortLinkModel = new ShortLinkModel();

        for ($i = 0; $i < $maxAttempts; $i++) {
            $shortcode = self::generate($length);

            if (!$shortLinkModel->existsByShortcode($shortcode)) {
                return $shortcode;
            }
        }

        // If still not unique, increase length
        return self::generateUnique($length + 1, $maxAttempts);
    }

    public static function isValid($shortcode) {
        return preg_match('/^[a-zA-Z0-9]{4,12}$/', $shortcode) === 1;
    }

    public static function sanitize($shortcode) {
        return preg_replace('/[^a-zA-Z0-9]/', '', $shortcode);
    }

    public static function fromNumber($number) {
        $base = strlen(self::$characters);
        $shortcode = '';

        while ($number > 0) {
            $remainder = $number % $base;
            $shortcode = self::$characters[$remainder] . $shortcode;
            $number = floor($number / $base);
        }

        return $shortcode ?: self::$characters[0];
    }

    public static function toNumber($shortcode) {
        $base = strlen(self::$characters);
        $number = 0;
        $length = strlen($shortcode);

        for ($i = 0; $i < $length; $i++) {
            $char = $shortcode[$i];
            $position = strpos(self::$characters, $char);

            if ($position === false) {
                return 0;
            }

            $number = $number * $base + $position;
        }

        return $number;
    }
}
