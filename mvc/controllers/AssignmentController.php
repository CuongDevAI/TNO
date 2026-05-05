<?php
class AssignmentController extends ControllerCore
{
    public $assignmentModel;

    function __construct()
    {
        $this->assignmentModel = $this->model("AssignmentModel");
        parent::__construct();
        require_once "./mvc/core/PaginationCore.php";
        require_once "./mvc/core/AuthCore.php";
    }

    function default()
    {
        if(AuthCore::checkPermission("phan_cong","view")) {
            $this->view("layouts/main_layout", [
                "Page" => "assignment_management",
                "Title" => "Quản lí phân công",
                "Plugin" => [
                    "ckeditor" => 1,
                    "select" => 1,
                    "notify" => 1,
                    "sweetalert2" => 1,
                    "jquery-validate" => 1,
                    "pagination" => ["main-page-pagination", "modal-add-assignment-pagination"],
                ],
                "Script" => "assignment_management"
            ]);
        } else $this->view("layouts/single_layout", ["Page" => "error/page_403","Title" => "Lỗi !"]);
    }

    function getGiangVien(){
        AuthCore::checkAuthentication();
        if($_SERVER["REQUEST_METHOD"] == "GET"){
            $result = $this->assignmentModel->getGiangVien();
            echo json_encode($result);
        }
    }

    function getHocPhan(){
        AuthCore::checkAuthentication();
        if($_SERVER["REQUEST_METHOD"] == "GET"){
            $result = $this->assignmentModel->getHocPhan();
            echo json_encode($result);
        }
    }

    function getAssignment(){
        AuthCore::checkAuthentication();
        if($_SERVER["REQUEST_METHOD"] == "GET"){
            $result = $this->assignmentModel->getAssignment();
            echo json_encode($result);
        }
    }

    function addAssignment(){
        AuthCore::checkAuthentication();
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $ma_giang_vien = $_POST['ma_giang_vien'];
            $list_subject = $_POST['listSubject'];
            $result = $this->assignmentModel->addAssignment($ma_giang_vien,$list_subject);
            echo $result;
        }
    }

    function delete(){
        AuthCore::checkAuthentication();
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $id = $_POST['id'];
            $ma_hoc_phan = $_POST['ma_hoc_phan'];
            $result = $this->assignmentModel->delete($ma_hoc_phan,$id);
            echo $result;
        }
    }

    function deleteAll(){
        AuthCore::checkAuthentication();
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $id = $_POST['id'];
            $result = $this->assignmentModel->deleteAll($id);
        }
    }

    function getAssignmentByUser(){
        AuthCore::checkAuthentication();
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $id = $_POST['id'];
            $result = $this->assignmentModel->getAssignmentByUser($id);
            echo json_encode($result);
        }
    }

    public function getQuery($filter, $input, $args) {
        AuthCore::checkAuthentication();
        $query = $this->assignmentModel->getQuery($filter, $input, $args);
        return $query;
    }
}