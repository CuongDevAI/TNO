<?php
require_once "./mvc/models/UserModel.php";
require_once "./database/config.php";

class AuthCore
{
    public static function onLogin()
    {
        if (isset($_COOKIE['token'])) {
            $user = new UserModel();
            $token = $_COOKIE['token'];
            if ($user->validateToken($token)) { //Xác Thực Token
                header("Location: ../dashboard");
            }
        }
    }

    public static function checkAuthentication()
    {
        $token = $_COOKIE['token'];
        $user = new UserModel();
        if (!isset($_COOKIE['token']) || $user->validateToken($token) == false) {
            setcookie("token", "", time() - 3600);
            $path = login_path;
            header("Location: $path");
            exit;
        }
    }

    public static function checkPermission($chuc_nang, $hanh_dong)
    {
        self::checkAuthentication();
        if (isset($_SESSION["user_role"][$chuc_nang])) {
            $valid = in_array($hanh_dong, $_SESSION["user_role"][$chuc_nang]);
        } else $valid = false;
        return $valid;
    }
}
