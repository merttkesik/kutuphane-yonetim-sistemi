<?php
class CookieHelper
{
    public static function set($name, $value, $expiry = 86400, $path = "/")
    {
        return setcookie($name, $value, time() + $expiry, $path, "", false, true);
    }

    public static function get($name, $default = null)
    {
        return isset($_COOKIE[$name]) ? $_COOKIE[$name] : $default;
    }

    public static function has($name)
    {
        return isset($_COOKIE[$name]);
    }

    public static function delete($name, $path = "/")
    {
        if (isset($_COOKIE[$name])) {
            unset($_COOKIE[$name]);
            return setcookie($name, '', time() - 3600, $path);
        }
        return false;
    }
}
?>