<?php
require_once "./mvc/core/AuthCore.php";
require_once "./mvc/core/PaginationCore.php";
require_once './vendor/autoload.php';


use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class UserController extends ControllerCore
{
    public $user;

    public function __construct()
    {
        $this->user = $this->model("UserModel");
        parent::__construct();
    }

    public function default()
    {
        if (AuthCore::checkPermission("nguoi_dung", "view")) {
            $this->view("layouts/main_layout", [
                "Page" => "user_management",
                "Title" => "Quản lý người dùng",
                "Script" => "user_management",
                "Plugin" => [
                    "sweetalert2" => 1,
                    "datepicker" => 1,
                    "flatpickr" => 1,
                    "notify" => 1,
                    "jquery-validate" => 1,
                    "select" => 1,
                    "pagination" => [],
                ],
                "Roles" => $this->user->getAllRoles(),
            ]);
        } else $this->view("layouts/single_layout", ["Page" => "error/page_403", "Title" => "Lỗi !"]);
    }

    public function add()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $id = $_POST['ma_sinh_vien'];
            $email = $_POST['email'];
            $ho_ten = $_POST['ho_ten'];
            $ngay_sinh = $_POST['ngay_sinh'];
            $gioi_tinh = $_POST['gioi_tinh'];
            $password = $_POST['password'];
            $nhom_quyen = $_POST['role'];
            $trang_thai = $_POST['status'];
            $result = $this->user->create($id, $email, $ho_ten, $password, $ngay_sinh, $gioi_tinh, $nhom_quyen, $trang_thai);
            echo $result;
        }
    }

    public function checkUser()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $id = $_POST['ma_sinh_vien'];
            $email = $_POST['email'];
            $result = $this->user->checkUser($id, $email);
            echo json_encode($result);
        }
    }

    public function getData()
    {
        $data = $this->user->getAll();
        echo json_encode($data);
    }

    public function deleteData()
    {
        if (isset($_POST['id'])) {
            $id = $_POST['id'];
            $result = $this->user->delete($id);
        }
    }

    public function update()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $id = $_POST['id'];
            $email = $_POST['email'];
            $ho_ten = $_POST['ho_ten'];
            $ngay_sinh = $_POST['ngay_sinh'];
            $gioi_tinh = $_POST['gioi_tinh'];
            $password = $_POST['password'];
            $nhom_quyen = $_POST['role'];
            $trang_thai = $_POST['status'];
            $result = $this->user->update($id, $email, $ho_ten, $password, $ngay_sinh, $gioi_tinh, $nhom_quyen, $trang_thai);
            echo $result;
        }
    }

    public function getDetail()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $result = $this->user->getById($_POST['id']);
            echo json_encode($result);
        }
    }

    public function addExcel()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $inputFileName = $_FILES["fileToUpload"]["tmp_name"];

            try {
                $spreadsheet = IOFactory::load($inputFileName);
            } catch (Exception $e) {
                die('Lỗi không thể đọc file "' . pathinfo($inputFileName, PATHINFO_BASENAME) . '": ' . $e->getMessage());
            }

            $sheet = $spreadsheet->getActiveSheet();
            $Totalrow = $sheet->getHighestRow();
            $LastColumn = $sheet->getHighestColumn();
            $TotalCol = Coordinate::columnIndexFromString($LastColumn);

            $data = [];
            for ($i = 3; $i <= $Totalrow; $i++) {
                $fullname = "";
                $email = "";
                $ma_sinh_vien = "";
                $gioi_tinh = 0;
                $ngay_sinh = null;

                for ($j = 1; $j <= $TotalCol; $j++) {
                    $cell = $sheet->getCell(Coordinate::stringFromColumnIndex($j) . $i);
                    $cellValue = $cell->getFormattedValue();

                    if ($j == 2) $ma_sinh_vien = trim($cellValue);
                    if ($j == 3) $fullname .= trim($cellValue);
                    if ($j == 4) $fullname .= ' ' . trim($cellValue);
                    if ($j == 5) $email = trim($cellValue);

                    if ($j == 6) {
                        $gt = strtolower(trim($cellValue));
                        $gioi_tinh = ($gt === 'nam') ? 1 : 0;
                    }

                    if ($j == 7) {
                        // Nếu là kiểu số nội bộ Excel
                        if (is_numeric($cellValue)) {
                            $ngay_sinh = Date::excelToDateTimeObject($cellValue)->format(format: 'Y-m-d');
                        } else {
                            // Nếu người dùng nhập kiểu dd/mm/yyyy
                            $parts = explode(separator: '/', string: $cellValue);
                            if (count($parts) === 3) {
                                $ngay_sinh = date('Y-m-d', strtotime($parts[2] . '-' . $parts[1] . '-' . $parts[0]));
                            } else {
                                $ngay_sinh = null; // hoặc gán mặc định
                            }
                        }
                    }
                }

                // Kiểm tra sự tồn tại
                if (!$this->user->checkUser($ma_sinh_vien, $email)) {
                    $data[] = [
                        'fullname' => $fullname,
                        'email' => $email,
                        'ma_sinh_vien' => $ma_sinh_vien,
                        'gioi_tinh' => $gioi_tinh,
                        'ngay_sinh' => $ngay_sinh,
                        'nhom_quyen' => 100,
                        'trang_thai' => 1,
                    ];
                }
            }

            echo json_encode($data);
        }
    }

    public function addFileExcel()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $listUser = json_decode($_POST['listuser'], true); // Giải mã dữ liệu JSON
            $password = $_POST['password'];

            // Gọi hàm thêm người dùng từ model và nhận kết quả
            $result = $this->user->addFile($listUser, $password);

            // Tạo thông báo dựa trên kết quả
            if ($result['success'] > 0) {
                echo json_encode([
                    'message' => "{$result['success']} người dùng được thêm vào. Thêm mới thành công.",
                    'valid' => true,
                ]);
            } else {
                echo json_encode([
                    'message' => "{$result['failure']} người dùng được thêm vào. Thêm mới thất bại.",
                    'valid' => false,
                ]);
            }
        } else {
            echo json_encode(['message' => 'Yêu cầu không hợp lệ', 'valid' => false]);
        }
    }
    public function getQuery($filter, $input, $args)
    {
        $query = $this->user->getQuery($filter, $input, $args);
        return $query;
    }
}
