<?php

class NotificationController extends ControllerCore
{
    public $notificationModel;
    public function __construct()
    {
        $this->notificationModel = $this->model("NotificationModel");
        parent::__construct();
        require_once "./mvc/core/PaginationCore.php";
        require_once "./mvc/core/AuthCore.php";
    }

    public function default()
    {
        if (AuthCore::checkPermission("thong_bao", "view")) {
            $this->view("layouts/main_layout", [
                "Page" => "notification_management",
                "Title" => "Quản lí thông báo",
                "Script" => "notification_management",
                "Plugin" => [
                    "sweetalert2" => 1,
                    "datepicker" => 1,
                    "flatpickr" => 1,
                    "notify" => 1,
                    "jquery-validate" => 1,
                    "select" => 1,
                    "pagination" => [],
                ]
            ]);
        } else $this->view("layouts/single_layout", ["Page" => "error/page_403", "Title" => "Lỗi !"]);
    }

    public function add()
    {
        if (AuthCore::checkPermission("thong_bao", "create")) {
            $this->view("layouts/main_layout", [
                "Page" => "addUpdateNotification_management",
                "Title" => "Thêm mới thông báo",
                "Script" => "notification_management",
                "Plugin" => [
                    "sweetalert2" => 1,
                    "datepicker" => 1,
                    "flatpickr" => 1,
                    "notify" => 1,
                    "jquery-validate" => 1,
                    "select" => 1,
                ],
                "Action" => "create"
            ]);
        } else $this->view("layouts/single_layout", ["Page" => "error/page_403", "Title" => "Lỗi !"]);
    }

    public function update($ma_tb)
    {
        $check = $this->notificationModel->getById($ma_tb);
        if (isset($check)) {
            if ($check['nguoi_tao'] == $_SESSION['user_id'] && AuthCore::checkPermission("thong_bao", "update")) {
                $this->view("layouts/main_layout", [
                    "Page" => "addUpdateNotification_management",
                    "Title" => "Cập nhật thông báo",
                    "Plugin" => [
                        "datepicker" => 1,
                        "flatpickr" => 1,
                        "select" => 1,
                        "notify" => 1,
                        "jquery-validate" => 1,
                        "sweetalert2" => 1,
                    ],
                    "Script" => "updateNotification_management",
                    "Action" => "update"
                ]);
            } else {
                $this->view("layouts/single_layout", ["Page" => "error/page_403", "Title" => "Lỗi !"]);
            }
        } else {
            $this->view("layouts/single_layout", ["Page" => "error/page_404", "Title" => "Lỗi !"]);
        }
    }

    public function sendAnnouncement()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("thong_bao", "create")) {
            $ma_hoc_phan = $_POST['ma_hoc_phan'];
            $nguoi_tao = $_SESSION['user_id'];
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $content = $_POST['noticeText'];
            $thoi_gian_tao = $_POST['thoi_gian_tao'];
            $valid = $this->notificationModel->create($ma_hoc_phan, $thoi_gian_tao, $nguoi_tao, $ma_nhom_hp, $content);
            echo $valid;
        }
    }

    public function getAnnounce()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_nhom_hp = $_POST["ma_nhom_hp"];
            $result = $this->notificationModel->getAnnounce($ma_nhom_hp);
            echo json_encode($result);
        }
    }

    public function getDetail()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_tb = $_POST["ma_tb"];
            $result = $this->notificationModel->getDetail($ma_tb);
            echo json_encode($result);
        }
    }

    public function getListAnnounce()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $user_id = $_SESSION['user_id'];
            $result = $this->notificationModel->getAll($user_id);
            echo json_encode($result);
        }
    }

    public function deleteAnnounce()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("thong_bao", "delete")) {
            $ma_tb = $_POST["ma_tb"];
            $result = $this->notificationModel->deleteAnnounce($ma_tb);
            echo json_encode($result);
        }
    }

    public function updateAnnounce()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("thong_bao", "update")) {
            $ma_tb = $_POST["ma_tb"];
            $noi_dung_tb = $_POST["noi_dung_tb"];
            $ma_nhom_hp = $_POST["ma_nhom_hp"];
            $result = $this->notificationModel->updateAnnounce($ma_tb, $noi_dung_tb, $ma_nhom_hp);
            echo json_encode($result);
        }
    }

    public function getNotifications()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $id = $_SESSION["user_id"];
            $result = $this->notificationModel->getNotifications($id);
            echo json_encode($result);
        }
    }
}
