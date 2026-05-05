<?php
require_once "./mvc/core/AuthCore.php";

class DashboardController extends ControllerCore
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
            "Page" => "dashboard",
            "Title" => "Trang chủ",
            "User" => $this->user->getById($_SESSION['user_id']),
            "Plugin" => [
                "slick" => 1,
                "notify" => 1,
            ],
            "Script" => "dashboard"
        ]);
    }

    public function checkEmail()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            $id = $_SESSION["user_id"];
            $result = $this->user->checkEmail($id);
            echo $result;
        }
    }

    public function checkEmailExist()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            $email = $_POST['email'];
            $result = $this->user->checkEmailExist($email);
            echo $result;
        }
    }
    public function updateEmail()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            $id = $_SESSION['user_id'];
            $email = $_POST['email'];
            $result = $this->user->updateEmail($id, $email);
            echo $result;
        }
    }
}
