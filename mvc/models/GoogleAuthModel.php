<?php
require_once './vendor/autoload.php';
require_once './mvc/models/UserModel.php';

use Google\Client as Google_Client;
use Google\Service\Oauth2 as Google_Service_Oauth2;

class GoogleAuthModel extends DbCore{

    protected $client;
    protected $user;

    public function __construct() {
        parent::__construct();
        $this->client = new Google_Client();
        $this->client->setClientId('496067129101-4s655o96se0nidoojjmda5j1hnb8kogb.apps.googleusercontent.com');
        $this->client->setClientSecret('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');
        $this->client->setRedirectUri(login_path);
        $this->client->setScopes('email');
        $this->client->addScope('profile');
        $this->user = new UserModel();
    }

    public function getAuthUrl() {

        return $this->client->createAuthUrl();  //Tạo và trả về URL xác thực để người dùng có thể đăng nhập qua Google.
    }

    public function handleCallback($code) {
        try {
            $token = $this->client->fetchAccessTokenWithAuthCode($code);
            $this->client->setAccessToken($token['access_token']);

            $oauth = new Google_Service_Oauth2($this->client); //Khởi tạo dịch vụ OAuth2 để lấy thông tin người dùng.
            $userInfo = $oauth->userinfo->get(); //Lấy thông tin người dùng từ Google

            // Lưu thông tin người dùng vào session hoặc database
            $email = $userInfo->email;
            $username = $userInfo->name;
            $userid = $userInfo->id;
            $token = time().password_hash($email,PASSWORD_DEFAULT); //Tạo token dựa trên thời gian hiện tại và mã hóa email.
            setcookie('token', $token, time() + 7 * 24 * 60 * 60, '/'); //Lưu token vào cookie để xác thực người dùng trong phiên làm việc.
            $sqlcheck = "SELECT * FROM `nguoi_dung` WHERE email = '$email'"; //Truy vấn cơ sở dữ liệu để xem người dùng đã tồn tại hay chưa.
            $check = mysqli_query($this->con, $sqlcheck);
            if(mysqli_num_rows($check) > 0){
                $sql = "UPDATE `nguoi_dung` SET `token`='$token' WHERE `email` = '$email'";  //Nếu người dùng đã tồn tại, cập nhật token trong cơ sở dữ liệu.
                mysqli_query($this->con,$sql);
            }
            // Chuyển hướng đến trang chủ
            header('Location: ../dashboard');
            exit;
        } catch (Exception $e) {
            echo $e->getMessage();
            exit;
        }
    }
    

    
}
