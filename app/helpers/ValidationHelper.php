<?php
// FILE: /app/helpers/ValidationHelper.php

class ValidationHelper {
    public static function email($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function url($url) {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    public static function domain($domain) {
        $pattern = '/^([a-z0-9]+(-[a-z0-9]+)*\.)+[a-z]{2,}$/i';
        return preg_match($pattern, $domain) === 1;
    }

    public static function required($value) {
        if (is_string($value)) {
            return trim($value) !== '';
        }

        return !empty($value);
    }

    public static function minLength($value, $min) {
        return strlen($value) >= $min;
    }

    public static function maxLength($value, $max) {
        return strlen($value) <= $max;
    }

    public static function length($value, $min, $max) {
        $len = strlen($value);
        return $len >= $min && $len <= $max;
    }

    public static function inEnum($value, $allowedValues) {
        return in_array($value, $allowedValues, true);
    }

    public static function numeric($value) {
        return is_numeric($value);
    }

    public static function integer($value) {
        return filter_var($value, FILTER_VALIDATE_INT) !== false;
    }

    public static function positive($value) {
        return is_numeric($value) && $value > 0;
    }

    public static function alphanumeric($value) {
        return preg_match('/^[a-zA-Z0-9]+$/', $value) === 1;
    }

    public static function alpha($value) {
        return preg_match('/^[a-zA-Z]+$/', $value) === 1;
    }

    public static function slug($value) {
        return preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $value) === 1;
    }

    public static function date($value, $format = 'Y-m-d') {
        $d = DateTime::createFromFormat($format, $value);
        return $d && $d->format($format) === $value;
    }

    public static function json($value) {
        if (!is_string($value)) {
            return false;
        }

        json_decode($value);
        return json_last_error() === JSON_ERROR_NONE;
    }

    public static function ip($value) {
        return filter_var($value, FILTER_VALIDATE_IP) !== false;
    }

    public static function between($value, $min, $max) {
        return $value >= $min && $value <= $max;
    }

    public static function regex($value, $pattern) {
        return preg_match($pattern, $value) === 1;
    }

    public static function validate($data, $rules) {
        $errors = array();

        foreach ($rules as $field => $fieldRules) {
            $value = isset($data[$field]) ? $data[$field] : null;

            $rulesArray = is_array($fieldRules) ? $fieldRules : explode('|', $fieldRules);

            foreach ($rulesArray as $rule) {
                $ruleParts = explode(':', $rule);
                $ruleName = $ruleParts[0];
                $ruleParams = isset($ruleParts[1]) ? explode(',', $ruleParts[1]) : array();

                if ($ruleName === 'required' && !self::required($value)) {
                    $errors[$field][] = "{$field} is required";
                    continue;
                }

                if ($ruleName !== 'required' && empty($value)) {
                    continue;
                }

                switch ($ruleName) {
                    case 'email':
                        if (!self::email($value)) {
                            $errors[$field][] = "{$field} must be a valid email";
                        }
                        break;

                    case 'url':
                        if (!self::url($value)) {
                            $errors[$field][] = "{$field} must be a valid URL";
                        }
                        break;

                    case 'min':
                        if (!self::minLength($value, (int)$ruleParams[0])) {
                            $errors[$field][] = "{$field} must be at least {$ruleParams[0]} characters";
                        }
                        break;

                    case 'max':
                        if (!self::maxLength($value, (int)$ruleParams[0])) {
                            $errors[$field][] = "{$field} must not exceed {$ruleParams[0]} characters";
                        }
                        break;

                    case 'in':
                        if (!self::inEnum($value, $ruleParams)) {
                            $errors[$field][] = "{$field} must be one of: " . implode(', ', $ruleParams);
                        }
                        break;

                    case 'numeric':
                        if (!self::numeric($value)) {
                            $errors[$field][] = "{$field} must be numeric";
                        }
                        break;

                    case 'integer':
                        if (!self::integer($value)) {
                            $errors[$field][] = "{$field} must be an integer";
                        }
                        break;
                }
            }
        }

        return array(
            'valid' => empty($errors),
            'errors' => $errors
        );
    }
}
