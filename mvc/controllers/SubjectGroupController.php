<?php
require_once './vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Shared\Date;


class SubjectGroupController extends ControllerCore
{
    public $subjectGroupModel;

    function __construct()
    {
        $this->subjectGroupModel = $this->model("SubjectGroupModel");
        parent::__construct();
        require_once "./mvc/core/PaginationCore.php";
        require_once "./mvc/core/AuthCore.php";
    }

    public function default()
    {
        if (AuthCore::checkPermission("nhom_hoc_phan", "view")) {
            $this->view("layouts/main_layout", [
                "Page" => "subjectGroup_management",
                "Title" => "Quản lý nhóm học phần",
                "Script" => "subjectGroup_management",
                "Plugin" => [
                    "sweetalert2" => 1,
                    "select" => 1,
                    "jquery-validate" => 1,
                    "notify" => 1
                ]
            ]);
        } else
            $this->view("layouts/single_layout", ["Page" => "error/page_403", "Title" => "Lỗi !"]);
    }

    public function detail($ma_nhom_hp)
    {
        $chi_tiet_nhom_hoc_phan = $this->subjectGroupModel->getDetailGroup($ma_nhom_hp);
        if (AuthCore::checkPermission("nhom_hoc_phan", "view") && $_SESSION['user_id'] == $chi_tiet_nhom_hoc_phan['giang_vien']) {
            $this->view("layouts/main_layout", [
                "Page" => "detailGroup_management",
                "Title" => "Chi tiết nhóm học phần",
                "Plugin" => [
                    "datepicker" => 1,
                    "flatpickr" => 1,
                    "sweetalert2" => 1,
                    "jquery-validate" => 1,
                    "notify" => 1,
                    "pagination" => [],
                ],
                "Script" => "detailGroup_management",
                "Detail" => $chi_tiet_nhom_hoc_phan
            ]);
        } else
            $this->view("layouts/single_layout", ["Page" => "error/page_403", "Title" => "Lỗi !"]);
    }

    public function loadData()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            $hien_thi = $_POST['hien_thi'];
            $user_id = $_SESSION['user_id'];
            $result = $this->subjectGroupModel->getBySubject($user_id, $hien_thi);
            echo json_encode($result);
        } else
            echo json_encode(false);
    }

    public function add()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("nhom_hoc_phan", "create")) {
            $ten_nhom_hp = $_POST['ten_nhom_hp'];
            $ghi_chu = $_POST['ghi_chu'];
            $hoc_phan = $_POST['hoc_phan'];
            $nam_hoc = $_POST['nam_hoc'];
            $hoc_ky = $_POST['hoc_ky'];
            $giang_vien = $_SESSION['user_id'];
            $result = $this->subjectGroupModel->create($ten_nhom_hp, $ghi_chu, $nam_hoc, $hoc_ky, $giang_vien, $hoc_phan);
            echo $result;
        } else
            echo json_encode(false);
    }

    public function delete()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("nhom_hoc_phan", "delete")) {
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $result = $this->subjectGroupModel->delete($ma_nhom_hp);
            echo $result;
        } else
            echo json_encode(false);
    }

    public function update()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("nhom_hoc_phan", "update")) {
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $ten_nhom_hp = $_POST['ten_nhom_hp'];
            $ghi_chu = $_POST['ghi_chu'];
            $hoc_phan = $_POST['hoc_phan'];
            $nam_hoc = $_POST['nam_hoc'];
            $hoc_ky = $_POST['hoc_ky'];
            $result = $this->subjectGroupModel->update($ma_nhom_hp, $ten_nhom_hp, $ghi_chu, $nam_hoc, $hoc_ky, $hoc_phan);
            echo json_encode($result);
        } else
            echo json_encode(false);
    }

    public function hide()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("nhom_hoc_phan", "create")) {
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $gia_tri = $_POST['gia_tri'];
            $result = $this->subjectGroupModel->hide($ma_nhom_hp, $gia_tri);
            echo $result;
        } else
            echo json_encode(false);
    }

    public function getDetail()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("nhom_hoc_phan", "create")) {
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $result = $this->subjectGroupModel->getById($ma_nhom_hp);
            echo json_encode($result);
        } else
            echo json_encode(false);
    }


    public function updateInvitedCode()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("nhom_hoc_phan", "create")) {
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $result = $this->subjectGroupModel->updateInvitedCode($ma_nhom_hp);
            echo $result;
        }
    }

    public function getInvitedCode()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("nhom_hoc_phan", "view")) {
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $result = $this->subjectGroupModel->getInvitedCode($ma_nhom_hp);
            echo $result['ma_moi'];
        }
    }

    public function getSvList()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $result = $this->subjectGroupModel->getSvList($ma_nhom_hp);
            echo json_encode($result);
        }
    }

    // add excel 
    public function addExcel()
    {
        AuthCore::checkAuthentication();

        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            echo json_encode(['error' => 'Phương thức không hợp lệ']);
            return;
        }

        if (empty($_POST['ma_nhom_hp']) || empty($_POST['user_password'])) {
            echo json_encode(['error' => 'Thiếu thông tin mã nhóm hoặc mật khẩu']);
            return;
        }

        $ma_nhom_hp = $_POST['ma_nhom_hp'];
        $default_password = $_POST['user_password'];
        $file = $_FILES['fileToUpload'];

        // Kiểm tra file
        if ($file['error'] != UPLOAD_ERR_OK) {
            echo json_encode(['error' => 'Lỗi khi tải lên file']);
            return;
        }

        // Kiểm tra định dạng file
        $allowed_extensions = ['xlsx', 'xls', 'csv'];
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($file_extension, $allowed_extensions)) {
            echo json_encode(['error' => 'File không đúng định dạng, chỉ chấp nhận .xlsx, .xls hoặc .csv']);
            return;
        }

        // Đọc file Excel
        try {
            $spreadsheet = IOFactory::load($file['tmp_name']);
            $sheet = $spreadsheet->getActiveSheet();
            $highestRow = $sheet->getHighestRow();

            $addedCount = 0;
            $skippedCount = 0;
            $errors = [];

            // Bắt đầu từ dòng 2 (bỏ qua tiêu đề)
            for ($row = 3; $row <= $highestRow; $row++) {
                $ma_sinh_vien = trim($sheet->getCell('B' . $row)->getValue());

                // Bỏ qua nếu mã sinh viên rỗng
                if (empty($ma_sinh_vien)) {
                    $errors[] = "Dòng $row: Mã sinh viên rỗng, bỏ qua.";
                    continue;
                }

                // Kiểm tra trạng thái tài khoản
                $checkResult = $this->subjectGroupModel->checkAcc($ma_sinh_vien, $ma_nhom_hp);

                if ($checkResult === "0") {
                    // Đã có trong nhóm, bỏ qua
                    $skippedCount++;
                    continue;
                } elseif ($checkResult === "-1") {
                    // Có trong hệ thống nhưng chưa có trong nhóm, thêm vào nhóm
                    $result = $this->subjectGroupModel->join($ma_nhom_hp, $ma_sinh_vien);
                    if ($result) {
                        $addedCount++;
                    } else {
                        $errors[] = "Dòng $row: Lỗi thêm sinh viên $ma_sinh_vien vào nhóm.";
                    }
                } else {
                    // Chưa có trong hệ thống, tạo tài khoản mới và thêm vào nhóm
                    $ho = trim($sheet->getCell('C' . $row)->getValue());
                    $ten = trim($sheet->getCell('D' . $row)->getValue());
                    $ho_ten = trim("$ho $ten"); // Ghép họ và tên
                    $result = $this->subjectGroupModel->addSV($ma_sinh_vien, $ho_ten, $default_password);

                    if ($result) {
                        $joinResult = $this->subjectGroupModel->join($ma_nhom_hp, $ma_sinh_vien);
                        if ($joinResult) {
                            $addedCount++;
                        } else {
                            $errors[] = "Dòng $row: Lỗi thêm sinh viên $ma_sinh_vien vào nhóm sau khi tạo tài khoản.";
                        }
                    } else {
                        $errors[] = "Dòng $row: Lỗi tạo tài khoản cho sinh viên $ma_sinh_vien.";
                    }
                }
            }

            // Cập nhật sĩ số nhóm
            $this->subjectGroupModel->updateSiso($ma_nhom_hp);

            // Trả về phản hồi
            echo json_encode([
                'success' => true,
                'message' => "Đã thêm $addedCount sinh viên, bỏ qua $skippedCount sinh viên đã có trong nhóm.",
                'updatedCount' => $addedCount,
                'skippedCount' => $skippedCount,
                'errors' => $errors
            ]);
        } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
            echo json_encode(['error' => 'Lỗi đọc file Excel: ' . $e->getMessage()]);
        } catch (\Exception $e) {
            echo json_encode(['error' => 'Lỗi xử lý: ' . $e->getMessage()]);
        }
    }

    public function addSV()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $ma_sinh_vien = $_POST['ma_sinh_vien'];
            $ho_ten = $_POST['ho_ten'];
            $password = $_POST['password'];
            $result = $this->subjectGroupModel->addSV($ma_sinh_vien, $ho_ten, $password);
            $joinGroup = $this->subjectGroupModel->join($ma_nhom_hp, $ma_sinh_vien);
            echo $joinGroup;
        }
    }

    public function addSvGroup()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $ma_sinh_vien = $_POST['ma_sinh_vien'];
            $joinGroup = $this->subjectGroupModel->join($ma_nhom_hp, $ma_sinh_vien);
            echo ($joinGroup);
        }
    }


    public function checkAcc()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $ma_sinh_vien = $_POST['ma_sinh_vien'];
            $result = $this->subjectGroupModel->checkAcc($ma_sinh_vien, $ma_nhom_hp);
            echo $result;
        }
    }


    public function exportExcelStudentS()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $result = $this->subjectGroupModel->getStudentByGroup($ma_nhom_hp);

            // Khởi tạo đối tượng
            $spreadsheet = new Spreadsheet();
            // Chọn trang cần ghi
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle("Danh sách kết quả");

            // Đặt chiều rộng cho các cột
            $sheet->getColumnDimension('A')->setWidth(15);
            $sheet->getColumnDimension('B')->setWidth(30);
            $sheet->getColumnDimension('C')->setWidth(30);
            $sheet->getColumnDimension('D')->setWidth(20);
            $sheet->getColumnDimension('E')->setWidth(20);
            $sheet->getColumnDimension('F')->setWidth(20);

            // Thiết lập tiêu đề
            $sheet->setCellValue('A1', 'MSSV');
            $sheet->setCellValue('B1', 'Họ và tên');
            $sheet->setCellValue('C1', 'Email');
            $sheet->setCellValue('D1', 'Ngày tham gia');
            $sheet->setCellValue('E1', 'Ngày Sinh');
            $sheet->setCellValue('F1', 'Giới tính');

            // Thiết lập kiểu cho hàng tiêu đề
            $sheet->getStyle('A1:F1')->getFont()->setBold(true);
            $sheet->getStyle('A1:F1')->getFont()->getColor()->setARGB(Color::COLOR_WHITE);
            $sheet->getStyle('A1:F1')->getFill()->setFillType(Fill::FILL_SOLID);
            $sheet->getStyle('A1:F1')->getFill()->getStartColor()->setARGB('33FF33');
            $sheet->getStyle('A1:F1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Thêm dữ liệu vào từng ô
            $numRow = 2;
            foreach ($result as $row) {
                $sheet->setCellValue('A' . $numRow, $row["id"]);
                $sheet->setCellValue('B' . $numRow, $row["ho_ten"]);
                $sheet->setCellValue('C' . $numRow, $row["email"]);
                $sheet->setCellValue('D' . $numRow, $row["ngay_tham_gia"]);
                $sheet->setCellValue('E' . $numRow, $row["ngay_sinh"]);
                $sheet->setCellValue('F' . $numRow, $row["gioi_tinh"] == 0 ? "Nữ" : ($row["gioi_tinh"] == 1 ? "Nam" : "Null"));

                $sheet->getStyle("A" . $numRow . ":F" . $numRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $numRow++;
            }

            // Xuất file
            $writer = new Xlsx($spreadsheet);
            ob_start();
            $writer->save('php://output');
            $xlsData = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => TRUE,
                'file' => "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64," . base64_encode($xlsData)
            );

            die(json_encode($response));
        }
    }

    public function getGroupSize()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $result = $this->subjectGroupModel->getGroupSize($ma_nhom_hp);
            echo $result;
        }
    }

    public function kickUser()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $ma_sinh_vien = $_POST['ma_nguoi_dung'];
            $result = $this->subjectGroupModel->kickUser($ma_nhom_hp, $ma_sinh_vien);
            echo $result;
        }
    }
}
