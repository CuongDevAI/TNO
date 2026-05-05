<?php
require_once "./mvc/core/AuthCore.php";
class AccountController extends ControllerCore
{
    public $user;

    public function __construct()
    {
        $this->user = $this->model("UserModel");
        parent::__construct();
    }

    function default()
    {
        AuthCore::checkAuthentication();
        $this->view("layouts/main_layout", [
            "Page" => "account_management",
            "Title" => "Cài đặt tài khoản",
            "User" => $this->user->getById($_SESSION['user_id']),
            "Plugin" => [
                "sweetalert2" => 1,
                "datepicker" => 1,
                "flatpickr" => 1,
                "jquery-validate" => 1,
                "notify" => 1,
            ],
            "Script" => "account_management"
        ]);
    }

    public function changePassword()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $mat_khau_cu = $_POST['mat_khau_cu'];
            $mat_khau_moi = $_POST['mat_khau_moi'];
            $id = $_SESSION['user_id'];
            $valid = $this->user->checkPassword($id, $mat_khau_cu);
            if ($valid) {
                $result = $this->user->changePassword($id, $mat_khau_moi);
                if ($result) echo json_encode(["message" => "Thay đổi mật khẩu thành công !", "valid" => true]);
            } else {
                echo json_encode(["message" => "Mật khẩu không đúng", "valid" => false]);
            }
        }
    }

    public function changeProfile()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $email = $_POST['email'];
            $id = $_SESSION['user_id'];
            $ho_ten = $_POST['ho_ten'];
            $ngay_sinh = $_POST['ngay_sinh'];
            $gioi_tinh = $_POST['gioi_tinh'];
            if ($email == $_SESSION['user_email']) {
                $result = $this->user->updateProfile($ho_ten, $gioi_tinh, $ngay_sinh, $email, $id);
                if ($result) {
                    echo json_encode(["message" => "Cập nhật hồ sơ thành công !", "valid" => true]);
                }
            } else {
                $check = $this->user->checkEmailExist($email);
                if ($check == 0) {
                    $result = $this->user->updateProfile($ho_ten, $gioi_tinh, $ngay_sinh, $email, $id);
                    if ($result) {
                        echo json_encode(["message" => "Cập nhật hồ sơ thành công !", "valid" => true]);
                    }
                } else {
                    echo json_encode(["message" => "Địa chỉ email đã tồn tại !", "valid" => false]);
                }
            }
        }
    }

    public function checkAllow()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $id = $_SESSION['user_id'];
            $email = $_POST['email'];
            $result = $this->user->updateProfile($id, $email);
        }
    }

    public function uploadFile()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_FILES['file-img']['name'])) {
                $id = $_SESSION['user_id'];
                $imageName = $_FILES['file-img']['name'];
                $tmpName = $_FILES['file-img']['tmp_name'];

                // Image extension validation
                $validImageExtension = ['jpg', 'jpeg', 'png'];
                $imageExtension = explode('.', $imageName);

                $name = $imageExtension[0];
                $imageExtension = strtolower(end($imageExtension));
                $result = $this->user->uploadFile($id, $tmpName, $imageExtension, $validImageExtension, $name);
                echo json_encode($result);
            }
        }
    }

    public function getRole()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "GET") {
            echo json_encode($_SESSION['user_role']);
        }
    }

    public function check()
    {
        echo "<pre>";
        print_r($_SESSION);
    }
}
