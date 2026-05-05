<?php

class AppCore
{
    protected $controller = "HomeController"; // Controller mặc định
    protected $action = "default";           // Action mặc định
    protected $params = [];                  // Mảng tham số

    function __construct()
    {
        $arr = $this->UrlProcess();

        // Controller
        if ($arr != NULL) {
            // Thêm hậu tố "Controller" vào tên controller từ URL
            $controllerName = ucfirst($arr[0]) . "Controller";
            if (file_exists("./mvc/controllers/" . $controllerName . ".php")) {
                $this->controller = $controllerName; // Gán controller nếu tồn tại
                unset($arr[0]);
            } else {
                $this->controller = 'MyErrorController'; // Fallback sang controller lỗi
            }
        }

        // Load và khởi tạo controller
        require_once "./mvc/controllers/" . $this->controller . ".php";
        $this->controller = new $this->controller;

        // Action
        if (isset($arr[1])) {
            if (method_exists($this->controller, $arr[1])) {
                $this->action = $arr[1];
            } else {
                // Hiển thị trang lỗi
                $this->controller = 'MyErrorController';
                require_once "./mvc/controllers/" . $this->controller . ".php";
                $this->controller = new $this->controller;
            }
            unset($arr[1]);
        }

        // Params
        $this->params = $arr ? array_values($arr) : [];

        // Gọi action
        try {
            call_user_func_array([$this->controller, $this->action], $this->params);
        } catch (ArgumentCountError $e) {
            $this->controller = 'MyErrorController';
            require_once "./mvc/controllers/" . $this->controller . ".php";
            $this->controller = new $this->controller;
            $this->action = 'default';
            call_user_func_array([$this->controller, $this->action], []);
        }
    }

    function UrlProcess()
    {
        if (isset($_GET["url"])) {
            return explode("/", filter_var(trim($_GET["url"], "/")));
        }
    }
}