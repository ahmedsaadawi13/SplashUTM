<?php
// FILE: /app/helpers/UTMHelper.php

class UTMHelper {
    public static function buildUrl($baseUrl, $utmParams = array(), $customParams = array()) {
        if (!filter_var($baseUrl, FILTER_VALIDATE_URL)) {
            return $baseUrl;
        }

        $urlParts = parse_url($baseUrl);
        $queryParams = array();

        if (isset($urlParts['query'])) {
            parse_str($urlParts['query'], $queryParams);
        }

        // Add UTM parameters
        if (!empty($utmParams['utm_source'])) {
            $queryParams['utm_source'] = $utmParams['utm_source'];
        }

        if (!empty($utmParams['utm_medium'])) {
            $queryParams['utm_medium'] = $utmParams['utm_medium'];
        }

        if (!empty($utmParams['utm_campaign'])) {
            $queryParams['utm_campaign'] = $utmParams['utm_campaign'];
        }

        if (!empty($utmParams['utm_term'])) {
            $queryParams['utm_term'] = $utmParams['utm_term'];
        }

        if (!empty($utmParams['utm_content'])) {
            $queryParams['utm_content'] = $utmParams['utm_content'];
        }

        // Add custom parameters
        foreach ($customParams as $key => $value) {
            if (!empty($value)) {
                $queryParams[$key] = $value;
            }
        }

        // Rebuild URL
        $scheme = isset($urlParts['scheme']) ? $urlParts['scheme'] . '://' : '';
        $host = isset($urlParts['host']) ? $urlParts['host'] : '';
        $port = isset($urlParts['port']) ? ':' . $urlParts['port'] : '';
        $path = isset($urlParts['path']) ? $urlParts['path'] : '';
        $query = !empty($queryParams) ? '?' . http_build_query($queryParams) : '';
        $fragment = isset($urlParts['fragment']) ? '#' . $urlParts['fragment'] : '';

        return $scheme . $host . $port . $path . $query . $fragment;
    }

    public static function parseUtmParams($url) {
        $utmParams = array(
            'utm_source' => null,
            'utm_medium' => null,
            'utm_campaign' => null,
            'utm_term' => null,
            'utm_content' => null
        );

        $urlParts = parse_url($url);

        if (!isset($urlParts['query'])) {
            return $utmParams;
        }

        parse_str($urlParts['query'], $queryParams);

        foreach ($utmParams as $key => $value) {
            if (isset($queryParams[$key])) {
                $utmParams[$key] = $queryParams[$key];
            }
        }

        return $utmParams;
    }

    public static function extractUtmFromRequest($request) {
        return array(
            'utm_source' => $request->input('utm_source'),
            'utm_medium' => $request->input('utm_medium'),
            'utm_campaign' => $request->input('utm_campaign'),
            'utm_term' => $request->input('utm_term'),
            'utm_content' => $request->input('utm_content')
        );
    }

    public static function hasUtmParams($url) {
        $utmParams = self::parseUtmParams($url);

        foreach ($utmParams as $value) {
            if ($value !== null) {
                return true;
            }
        }

        return false;
    }

    public static function removeUtmParams($url) {
        $urlParts = parse_url($url);
        $queryParams = array();

        if (isset($urlParts['query'])) {
            parse_str($urlParts['query'], $queryParams);
        }

        // Remove UTM parameters
        unset($queryParams['utm_source']);
        unset($queryParams['utm_medium']);
        unset($queryParams['utm_campaign']);
        unset($queryParams['utm_term']);
        unset($queryParams['utm_content']);

        // Rebuild URL
        $scheme = isset($urlParts['scheme']) ? $urlParts['scheme'] . '://' : '';
        $host = isset($urlParts['host']) ? $urlParts['host'] : '';
        $port = isset($urlParts['port']) ? ':' . $urlParts['port'] : '';
        $path = isset($urlParts['path']) ? $urlParts['path'] : '';
        $query = !empty($queryParams) ? '?' . http_build_query($queryParams) : '';
        $fragment = isset($urlParts['fragment']) ? '#' . $urlParts['fragment'] : '';

        return $scheme . $host . $port . $path . $query . $fragment;
    }
}
