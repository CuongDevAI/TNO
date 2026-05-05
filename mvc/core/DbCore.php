<?php
include "./database/config.php";

class DbCore {
    public $con;
    protected $servername = host_name;
    protected $username = db_user;
    protected $password = db_password;
    protected $dbname = db_name;

    function __construct() {
        $this->con = mysqli_connect($this->servername, $this->username, $this->password, $this->dbname);

        // ✅ Kiểm tra lỗi kết nối
        if (!$this->con) {
            die("Kết nối MySQL thất bại: " . mysqli_connect_error());
        }

        // ✅ Sử dụng utf8mb4 để hỗ trợ emoji và ký tự đặc biệt
        mysqli_set_charset($this->con, "utf8mb4");
    }
}
