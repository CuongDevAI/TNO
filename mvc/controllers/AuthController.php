<?php
require_once "./mvc/core/AuthCore.php";
class AuthController extends ControllerCore
{

    public $user;
    public $googleAuth;
    public $mailAuth;

    function __construct()
    {
        $this->user = $this->model("UserModel");
        $this->googleAuth = $this->model("GoogleAuthModel");
        $this->mailAuth = $this->model("MailAuthModel");
        parent::__construct();
    }

    public function default()
    {
        header("Location: ./auth/signin");
    }

    function signin()
    {
        AuthCore::onLogin();
        $p = parse_url($_SERVER['REQUEST_URI']);
        if (isset($p['query'])) {
            $query = $p['query'];
            $queryitem = explode('&', $query);
            $get = array();
            foreach ($queryitem as $key => $qi) {
                $r = explode('=', $qi);
                $get[$r[0]] = $r[1];
            }
            $this->googleAuth->handleCallback(urldecode($get['code']));
        } else {
            $authUrl = $this->googleAuth->getAuthUrl();
            $this->view("layouts/single_layout", [
                "Page" => "auth/signin",
                "Title" => "Đăng nhập",
                'authUrl' => $authUrl,
                "Script" => "signin",
                "Plugin" => [
                    "jquery-validate" => 1,
                    "notify" => 1
                ]
            ]);
        }
    }

    function recover()
    {
        AuthCore::onLogin();
        $this->view("layouts/single_layout", [
            "Page" => "auth/recover",
            "Title" => "Quên mật khẩu",
            "Script" => "recover",
            "Plugin" => [
                "jquery-validate" => 1,
                "notify" => 1
            ]
        ]);
    }

    function otp()
    {
        AuthCore::onLogin();
        if (isset($_SESSION['checkMail'])) {
            $this->view("layouts/single_layout", [
                "Page" => "auth/otp_recover",
                "Title" => "Nhập mã OTP",
                "Script" => "recover",
                "Plugin" => [
                    "jquery-validate" => 1,
                    "notify" => 1
                ]
            ]);
        } else {
            header("Location: ./recover");
        }
    }

    function changepass()
    {
        AuthCore::onLogin();
        if (isset($_SESSION['checkMail'])) {
            $this->view("layouts/single_layout", [
                "Page" => "auth/changePass",
                "Title" => "Cập nhật mật khẩu",
                "Script" => "recover",
                "Plugin" => [
                    "jquery-validate" => 1,
                    "notify" => 1
                ]
            ]);
        } else {
            header("Location: ./recover");
        }
    }

    public function addUser()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $fullname = $_POST['fullname'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $result = $this->user->create($email, $fullname, $password, "1990-01-01", 1, 1, 1);
            echo $result;
        }
    }

    public function getUser()
    {
        if (isset($_POST['email'])) {
            $user = $this->user->getById($_POST['email']);
            echo json_encode($user);
        }
    }

    public function checkLogin()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_sinh_vien = $_POST['ma_sinh_vien'];
            $password = $_POST['password'];
            $result = $this->user->checkLogin($ma_sinh_vien, $password);
            echo $result;
        }
    }

    public function checkEmail()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $mail = $_POST['email'];
            $check = $this->user->getByEmail($mail);

            echo json_encode($check);
        }
    }

    public function checkOpt()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $opt = $_POST['opt'];
            $email = $_SESSION['checkMail'];
            $check = $this->user->checkOpt($email, $opt);
            echo $check;
        }
    }

    public function changePasswordEmail()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Kiểm tra session email
            if (!isset($_SESSION['checkMail'])) {
                echo json_encode(["success" => false, "message" => "Phiên làm việc không hợp lệ"]);
                return;
            }

            $password = $_POST['password'];
            $email = $_SESSION['checkMail'];

            // Đổi mật khẩu bằng email
            $check = $this->user->changePasswordEmail($email, $password);

            // Reset OTP và xóa session
            $resetOTP = $this->user->updateOpt($email, "NULL");
            unset($_SESSION['checkMail']);

            // Sửa ở đây: Trả về 1 hoặc 0 thay vì json
            echo $check ? 1 : 0;
        }
    }

    public function sendOptAuth()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $opt = rand(111111, 999999);
            $email = $_POST['email'];
            $sendOTP = $this->mailAuth->sendOpt($email, $opt);
            $resultOTP = $this->user->updateOpt($email, $opt);
            $_SESSION['checkMail'] = $email;

            echo $resultOTP;
        }
    }

    public function logout()
    {
        AuthCore::checkAuthentication();
        $email = $_SESSION['user_email'];
        $result = $this->user->updateToken($email, NULL);
        if ($result) {
            session_destroy();
            setcookie("token", "", time() - 10, '/');
            header("Location: ../auth/signin");
        }
    }
}
