<?php
class StudentController extends ControllerCore
{

    public $subjectGroupModel;
    public $testModel;
    public $userModel;

    public function __construct()
    {
        $this->subjectGroupModel = $this->model("SubjectGroupModel");
        $this->testModel = $this->model("TestModel");
        $this->userModel = $this->model("UserModel");
        parent::__construct();
        require_once "./mvc/core/PaginationCore.php";
        require_once "./mvc/core/AuthCore.php";
    }

    public function group()
    {
        if (AuthCore::checkPermission("sv_hoc_phan", "join")) {
            $this->view("layouts/main_layout", [
                "Page" => "studentGroup_view",
                "Title" => "Nhóm học phần",
                "Script" => "studentGroup_view",
                "Plugin" => [
                    "jquery-validate" => 1,
                    "notify" => 1,
                    "datepicker" => 1,
                    "flatpickr" => 1,
                    "sweetalert2" => 1,
                    "select" => 1,
                ]
            ]);
        } else {
            $this->view("layouts/single_layout", ["Page" => "error/page_403", "Title" => "Lỗi !"]);
        }
    }

    public function test()
    {
        if (AuthCore::checkPermission("sv_thi", "join")) {
            $this->view("layouts/main_layout", [
                "Page" => "studentTest_view",
                "Title" => "Kì thi",
                "Script" => "studentTest_view",
                "user_id" => $_SESSION['user_id'],
                "Plugin" => [
                    "pagination" => [],
                ],
            ]);
        } else {
            $this->view("layouts/single_layout", ["Page" => "error/page_403", "Title" => "Lỗi !"]);
        }
    }

    // /client/test pagination
    public function getQuery($filter, $input, $args)
    {
        AuthCore::checkAuthentication();
        $query = $this->testModel->getQuery($filter, $input, $args);
        return $query;
    }

    public function joinGroup()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("sv_hoc_phan", "join")) {
            $ma_moi = $_POST['ma_moi'];
            $ma_nguoi_dung = $_SESSION['user_id'];
            $result_ma_nhom_hp = $this->subjectGroupModel->getIdFromInvitedCode($ma_moi);
            if ($result_ma_nhom_hp != null) {
                $ma_nhom_hp = $result_ma_nhom_hp['ma_nhom_hp'];
                $result = $this->subjectGroupModel->join($ma_nhom_hp, $ma_nguoi_dung);
                if ($result) {
                    echo json_encode($this->subjectGroupModel->getDetailGroup($ma_nhom_hp));
                } else echo json_encode(1);
            } else echo json_encode(0);
        }
    }

    public function loadDataGroups()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_nguoi_dung = $_SESSION['user_id'];
            $hien_thi = $_POST['hien_thi'];
            $result = $this->subjectGroupModel->getAllGroup_User($ma_nguoi_dung, $hien_thi);
            echo json_encode($result);
        }
    }

    public function getFriendList()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_nguoi_dung = $_SESSION['user_id'];
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $result = $this->subjectGroupModel->getSvList($ma_nhom_hp);
            $index = -1;
            $i = 0;
            while ($i <= count($result) && $index == -1) {
                if ($result[$i]['id'] == $ma_nguoi_dung) {
                    $index = $i;
                } else $i++;
            }
            array_splice($result, $index, 1);
            echo json_encode($result);
        }
    }

    public function hide()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("sv_hoc_phan", "join")) {
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $gia_tri = $_POST['gia_tri'];
            $ma_nguoi_dung = $_SESSION['user_id'];
            $result = $this->subjectGroupModel->sv_hide($ma_nhom_hp, $ma_nguoi_dung, $gia_tri);
            echo $result;
        } else echo json_encode(false);
    }

    public function delete()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("sv_hoc_phan", "join")) {
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $ma_nguoi_dung = $_SESSION['user_id'];
            $result = $this->subjectGroupModel->SVDelete($ma_nhom_hp, $ma_nguoi_dung);
            echo $result;
        } else echo json_encode(false);
    }
}
