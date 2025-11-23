<?php
// FILE: /app/helpers/DeviceDetectorHelper.php

class DeviceDetectorHelper {
    public static function detect($userAgent) {
        return array(
            'device_type' => self::getDeviceType($userAgent),
            'os_name' => self::getOsName($userAgent),
            'browser_name' => self::getBrowserName($userAgent)
        );
    }

    public static function getDeviceType($userAgent) {
        $userAgent = strtolower($userAgent);

        // Mobile
        $mobileKeywords = array('mobile', 'android', 'iphone', 'ipod', 'blackberry', 'windows phone', 'opera mini', 'mobile safari');

        foreach ($mobileKeywords as $keyword) {
            if (strpos($userAgent, $keyword) !== false) {
                return 'mobile';
            }
        }

        // Tablet
        $tabletKeywords = array('ipad', 'tablet', 'kindle', 'silk', 'playbook');

        foreach ($tabletKeywords as $keyword) {
            if (strpos($userAgent, $keyword) !== false) {
                return 'tablet';
            }
        }

        return 'desktop';
    }

    public static function getOsName($userAgent) {
        $userAgent = strtolower($userAgent);

        $osPatterns = array(
            'windows nt 10' => 'Windows 10',
            'windows nt 6.3' => 'Windows 8.1',
            'windows nt 6.2' => 'Windows 8',
            'windows nt 6.1' => 'Windows 7',
            'windows nt 6.0' => 'Windows Vista',
            'windows nt 5.1' => 'Windows XP',
            'windows' => 'Windows',
            'mac os x' => 'macOS',
            'macintosh' => 'Mac',
            'iphone' => 'iOS',
            'ipad' => 'iOS',
            'ipod' => 'iOS',
            'android' => 'Android',
            'linux' => 'Linux',
            'ubuntu' => 'Ubuntu',
            'fedora' => 'Fedora',
            'unix' => 'Unix',
            'blackberry' => 'BlackBerry',
            'symbian' => 'Symbian'
        );

        foreach ($osPatterns as $pattern => $osName) {
            if (strpos($userAgent, $pattern) !== false) {
                return $osName;
            }
        }

        return 'Unknown';
    }

    public static function getBrowserName($userAgent) {
        $userAgent = strtolower($userAgent);

        $browserPatterns = array(
            'edg' => 'Edge',
            'opr' => 'Opera',
            'chrome' => 'Chrome',
            'safari' => 'Safari',
            'firefox' => 'Firefox',
            'msie' => 'Internet Explorer',
            'trident' => 'Internet Explorer',
            'opera' => 'Opera',
            'brave' => 'Brave',
            'vivaldi' => 'Vivaldi'
        );

        foreach ($browserPatterns as $pattern => $browserName) {
            if (strpos($userAgent, $pattern) !== false) {
                return $browserName;
            }
        }

        return 'Unknown';
    }

    public static function isMobile($userAgent) {
        return self::getDeviceType($userAgent) === 'mobile';
    }

    public static function isTablet($userAgent) {
        return self::getDeviceType($userAgent) === 'tablet';
    }

    public static function isDesktop($userAgent) {
        return self::getDeviceType($userAgent) === 'desktop';
    }

    public static function isBot($userAgent) {
        $userAgent = strtolower($userAgent);

        $botKeywords = array(
            'bot', 'crawler', 'spider', 'scraper', 'curl', 'wget',
            'googlebot', 'bingbot', 'slurp', 'duckduckbot', 'baiduspider',
            'yandexbot', 'facebookexternalhit', 'twitterbot', 'linkedinbot'
        );

        foreach ($botKeywords as $keyword) {
            if (strpos($userAgent, $keyword) !== false) {
                return true;
            }
        }

        return false;
    }
}
