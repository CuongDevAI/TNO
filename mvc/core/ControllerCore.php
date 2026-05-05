<?php

class ControllerCore{
    public function __construct()
    {
        require_once "./mvc/core/AppCore.php";
        require_once "./mvc/core/PaginationCore.php";
    }

    public function model($model){
        require_once "./mvc/models/".$model.".php";
        return new $model;
    }

    public function view($view, $data=[]){
        require_once "./mvc/views/".$view.".php";
    }
    
    public function pagination() {
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if (isset($_POST["args"])) {  //Kiểm tra xem có tồn tại trường "args" trong dữ liệu POST hay không.
                $args = json_decode($_POST["args"], true); // Nếu có, nó sẽ giải mã chuỗi JSON thành mảng PHP với json_decode, cho phép truy cập các tham số được gửi từ phía khách hàng.
            }
            $pagination = new PaginationCore($args["model"]);
            $pagination->getData($args);
            unset($pagination);
        }
    }

    public function getTotalPages() {
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if (isset($_POST["args"])) {
                $args = json_decode($_POST["args"], true);
            }
            $pagination = new PaginationCore($args["model"]);
            $pagination->getTotal($args);
            unset($pagination);
        }
    }
}
