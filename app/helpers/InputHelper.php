<?php
class InputHelper
{
    public static function sanitizePost($data, $excludeKeys = [])
    {
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                if (in_array($key, $excludeKeys)) {
                    if (is_string($value)) {
                        $data[$key] = trim($value);
                    }
                }
                else {
                    $data[$key] = self::sanitizePost($value, $excludeKeys);
                }
            }
            return $data;
        }
        return self::sanitizeString($data);
    }

    public static function sanitizeString($str)
    {
        if ($str === null)
            return '';
        $str = trim($str);
        $str = preg_replace('#<script(.*?)>(.*?)</script>#is', '', $str);
        $str = strip_tags($str);
        return $str;
    }

    public static function sanitizeEmail($email)
    {
        $email = trim($email);
        return filter_var($email, FILTER_SANITIZE_EMAIL);
    }

    public static function sanitizeInt($int)
    {
        return filter_var($int, FILTER_SANITIZE_NUMBER_INT);
    }

    public static function sanitizeFloat($float)
    {
        $float = str_replace(',', '.', $float);
        return filter_var($float, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    }

    public static function sanitizeChar($str)
    {
        if ($str === null)
            return '';
        return htmlspecialchars($str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}
?>