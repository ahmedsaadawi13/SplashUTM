<?php
// FILE: /app/helpers/GeoIPHelper.php

class GeoIPHelper {
    /**
     * Stub implementation for GeoIP lookup
     * In production, integrate with MaxMind GeoIP2, IP2Location, or ipapi.co
     */
    public static function lookup($ip) {
        // Simple simulation based on IP ranges
        // In production, replace with actual GeoIP database lookup

        if (self::isPrivateIP($ip)) {
            return array(
                'country_code' => 'US',
                'country_name' => 'United States',
                'city_name' => 'Local Network'
            );
        }

        // Simulate some countries based on simple IP patterns
        $firstOctet = (int)explode('.', $ip)[0];

        if ($firstOctet >= 1 && $firstOctet <= 50) {
            return array(
                'country_code' => 'US',
                'country_name' => 'United States',
                'city_name' => 'New York'
            );
        } elseif ($firstOctet >= 51 && $firstOctet <= 100) {
            return array(
                'country_code' => 'GB',
                'country_name' => 'United Kingdom',
                'city_name' => 'London'
            );
        } elseif ($firstOctet >= 101 && $firstOctet <= 150) {
            return array(
                'country_code' => 'DE',
                'country_name' => 'Germany',
                'city_name' => 'Berlin'
            );
        } elseif ($firstOctet >= 151 && $firstOctet <= 200) {
            return array(
                'country_code' => 'FR',
                'country_name' => 'France',
                'city_name' => 'Paris'
            );
        } else {
            return array(
                'country_code' => 'CA',
                'country_name' => 'Canada',
                'city_name' => 'Toronto'
            );
        }
    }

    public static function getCountryCode($ip) {
        $result = self::lookup($ip);
        return $result['country_code'];
    }

    public static function getCountryName($ip) {
        $result = self::lookup($ip);
        return $result['country_name'];
    }

    public static function getCityName($ip) {
        $result = self::lookup($ip);
        return $result['city_name'];
    }

    private static function isPrivateIP($ip) {
        $privateRanges = array(
            '10.0.0.0/8',
            '172.16.0.0/12',
            '192.168.0.0/16',
            '127.0.0.0/8'
        );

        foreach ($privateRanges as $range) {
            if (self::ipInRange($ip, $range)) {
                return true;
            }
        }

        return false;
    }

    private static function ipInRange($ip, $range) {
        list($subnet, $bits) = explode('/', $range);
        $ip = ip2long($ip);
        $subnet = ip2long($subnet);
        $mask = -1 << (32 - $bits);
        $subnet &= $mask;
        return ($ip & $mask) == $subnet;
    }
}
