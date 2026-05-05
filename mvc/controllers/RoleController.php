<?php
require_once "./mvc/core/AuthCore.php";
class RoleController extends ControllerCore{
    public $RoleModel;

    public function __construct()
    {
        $this->RoleModel = $this->model("RoleModel");
        parent::__construct();
    }

    public function default()
    {
        if(AuthCore::checkPermission("nhom_quyen","view")) {
            $this->view("layouts/main_layout",[
                "Page" => "role_management",
                "Title" => "Quản lí nhóm quyền",
                "Plugin" => [
                    "sweetalert2" => 1,
                    "notify" => 1,
                    "jquery-validate" => 1,
                ],
                "Script" => "role_management"
            ]); 
        } else $this->view("layouts/single_layout", ["Page" => "error/page_403","Title" => "Lỗi !"]);
    }

    public function add()
    {
        if($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("nhom_quyen","create")) {
            $name = $_POST['name'];
            $roles = $_POST['roles'];
            $result = $this->RoleModel->create($name,$roles);
            echo $result;
        }
    }

    // Hiển thị bên nhóm quyền
    public function getAllSl()
    {
        $result = $this->RoleModel->getAllSl();
        echo json_encode($result);
    }

    // Hiển thị bên user
    public function getAll()
    {
        $result = $this->RoleModel->getAll();
        echo json_encode($result);
    }

    public function getDetail()
    {
        if($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("nhom_quyen","view")) {
            $result = $this->RoleModel->getById($_POST['ma_nhom_quyen']);
            echo json_encode($result);
        }
    }

    public function edit()
    {
        if($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("nhom_quyen","update")) {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $roles = $_POST['roles'];
            $result = $this->RoleModel->update($id,$name,$roles);
            echo $result;
        }
    }

    public function delete(){
        if($_SERVER["REQUEST_METHOD"] == "POST"  && AuthCore::checkPermission("nhom_quyen","delete")){
            $id = $_POST['id'];
            echo $this->RoleModel->delete($id);
        }
    }
}
?>