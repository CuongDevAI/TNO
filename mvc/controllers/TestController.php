<?php
require_once 'vendor/autoload.php';
require_once './mvc/core/AuthCore.php';

use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;

class TestController extends ControllerCore
{

    public $testModel;
    public $detailTestModel;
    public $resultTestModel;

    public function __construct()
    {
        $this->testModel = $this->model("TestModel");
        $this->detailTestModel = $this->model("DetailTestModel");
        $this->resultTestModel = $this->model("ResultTestModel");
        parent::__construct();
        require_once "./mvc/core/PaginationCore.php";
    }

    public function default()
    {
        if (AuthCore::checkPermission("de_thi", "view")) {
            $this->view("layouts/main_layout", [
                "Page" => "test_management",
                "Title" => "Quản lý kỳ thi",
                "Plugin" => [
                    "notify" => 1,
                    "sweetalert2" => 1,
                    "pagination" => [],
                ],
                "Script" => "test_management",
                "user_id" => $_SESSION['user_id'],
            ]);
        } else {
            $this->view("layouts/single_layout", ["Page" => "error/page_403", "Title" => "Lỗi !"]);
        }
    }

    public function add()
    {
        if (AuthCore::checkPermission("de_thi", "create")) {
            $this->view("layouts/main_layout", [
                "Page" => "addUpdateTest_management",
                "Title" => "Thêm mới đề thi",
                "Plugin" => [
                    "datepicker" => 1,
                    "flatpickr" => 1,
                    "select" => 1,
                    "notify" => 1,
                    "jquery-validate" => 1
                ],
                "Script" => "addUpdateTest_management",
                "Action" => "create"
            ]);
        } else {
            $this->view("layouts/single_layout", ["Page" => "error/page_403", "Title" => "Lỗi !"]);
        }
    }

    public function update($ma_de_thi)
    {
        if (filter_var($ma_de_thi, FILTER_VALIDATE_INT) !== false) {
            $de_thi = $this->testModel->getById($ma_de_thi);
            if (isset($de_thi)) {
                if (AuthCore::checkPermission("de_thi", "update") && $de_thi['nguoi_tao'] == $_SESSION['user_id']) {
                    $this->view("layouts/main_layout", [
                        "Page" => "addUpdateTest_management",
                        "Title" => "Chỉnh sửa đề thi",
                        "Plugin" => [
                            "datepicker" => 1,
                            "flatpickr" => 1,
                            "select" => 1,
                            "notify" => 1,
                            "jquery-validate" => 1
                        ],
                        "Script" => "addUpdateTest_management",
                        "Action" => "update"
                    ]);
                } else {
                    $this->view("layouts/single_layout", ["Page" => "error/page_403", "Title" => "Lỗi !"]);
                }
            } else {
                $this->view("layouts/single_layout", ["Page" => "error/page_404", "Title" => "Lỗi !"]);
            }
        } else {
            $this->view("layouts/single_layout", ["Page" => "error/page_404", "Title" => "Lỗi !"]);
        }
    }

    public function start($ma_de_thi)
    {
        if (filter_var($ma_de_thi, FILTER_VALIDATE_INT) !== false) {
            $de_thi = $this->testModel->getById($ma_de_thi);
            $check_allow = $this->testModel->checkStudentAllowed($_SESSION['user_id'], $ma_de_thi);
            if (isset($de_thi)) {
                if (AuthCore::checkPermission("sv_thi", "join") && $check_allow) {
                    $this->view("layouts/main_layout", [
                        "Page" => "studentTest_detail",
                        "Title" => "Chi tiết kỳ thi",
                        "Test" => $de_thi,
                        "Check" => $this->resultTestModel->getMaKQ($ma_de_thi, $_SESSION['user_id']),
                        "Script" => "studentTest_detail",
                        "Plugin" => [
                            "notify" => 1
                        ]
                    ]);
                } else {
                    $this->view("layouts/single_layout", ["Page" => "error/page_403", "Title" => "Lỗi !"]);
                }
            } else {
                $this->view("layouts/single_layout", ["Page" => "error/page_404", "Title" => "Lỗi !"]);
            }
        } else {
            $this->view("layouts/single_layout", ["Page" => "error/page_404", "Title" => "Lỗi !"]);
        }
    }

    public function detail($ma_de_thi)
    {
        if (filter_var($ma_de_thi, FILTER_VALIDATE_INT) !== false) {
            $de_thi = $this->testModel->getInfoTestBasic($ma_de_thi);
            if (isset($de_thi)) {
                if (AuthCore::checkPermission("de_thi", "create") && $de_thi['nguoi_tao'] == $_SESSION['user_id']) {
                    $this->view("layouts/main_layout", [
                        "Page" => "detailTest_management",
                        "Title" => "Chi tiết kỳ thi",
                        "Test" => $de_thi,
                        "Script" => "detailTest_management",
                        "Plugin" => [
                            "pagination" => [],
                            "chart" => 1
                        ]
                    ]);
                } else {
                    $this->view("layouts/single_layout", ["Page" => "error/page_403", "Title" => "Lỗi !"]);
                }
            } else {
                $this->view("layouts/single_layout", ["Page" => "error/page_404", "Title" => "Lỗi !"]);
            }
        } else {
            $this->view("layouts/single_layout", ["Page" => "error/page_404", "Title" => "Lỗi !"]);
        }
    }

    public function select($ma_de_thi)
    {
        if (filter_var($ma_de_thi, FILTER_VALIDATE_INT) !== false) {
            $check = $this->testModel->getById($ma_de_thi);
            if (isset($check)) {
                if (($check && AuthCore::checkPermission("de_thi", "create") || AuthCore::checkPermission("de_thi", "update")) && $check['loai_de'] == 0 && $check['nguoi_tao'] == $_SESSION['user_id']) {
                    $this->view('layouts/main_layout', [
                        "Page" => "addManualTest_management",
                        "Title" => "Chọn câu hỏi",
                        "Script" => "addManualTest_management",
                        "Plugin" => [
                            "notify" => 1,
                            "pagination" => [],
                        ],
                    ]);
                } else {
                    $this->view("layouts/single_layout", ["Page" => "error/page_403", "Title" => "Lỗi !"]);
                }
            } else {
                $this->view("layouts/single_layout", [
                    "Page" => "error/page_404",
                    "Title" => "Lỗi !"
                ]);
            }
        } else {
            $this->view("layouts/single_layout", ["Page" => "error/page_404", "Title" => "Lỗi !"]);
        }
    }

    // Tham gia thi
    public function taketest($ma_de_thi)
    {
        if (filter_var($ma_de_thi, FILTER_VALIDATE_INT) !== false) {
            if (AuthCore::checkPermission("sv_thi", "join")) {
                $user_id = $_SESSION['user_id'];
                $check = $this->resultTestModel->getMaKQ($ma_de_thi, $user_id);
                $infoTest = $this->testModel->getById($ma_de_thi);
                date_default_timezone_set('Asia/Ho_Chi_Minh');
                $now = new DateTime();
                $timestart = new DateTime($infoTest['thoi_gian_bat_dau']);
                $timeend = new DateTime($infoTest['thoi_gian_ket_thuc']);
                if ($now >= $timestart && $now <= $timeend && $check['diem_thi'] == '') {
                    $this->view("layouts/single_layout", [
                        "Page" => "studentTest",
                        "Title" => "Làm bài thi",
                        "ma_de_thi" => $ma_de_thi,
                        "Script" => "studentTest",
                        "Plugin" => [
                            "sweetalert2" => 1
                        ]
                    ]);
                } else {
                    header("Location: ../start/$ma_de_thi");
                }
            } else {
                $this->view("layouts/single_layout", ["Page" => "error/page_403", "Title" => "Lỗi !"]);
            }
        } else {
            $this->view("layouts/single_layout", ["Page" => "error/page_404", "Title" => "Lỗi !"]);
        }
    }

    public function delete()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("de_thi", "delete")) {
            $ma_de_thi = $_POST['ma_de_thi'];
            $result = $this->testModel->delete($ma_de_thi);
            echo json_encode($result);
        } else {
            echo json_encode(false);
        }
    }

    public function addTest()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("de_thi", "create")) {
            $ma_hoc_phan = $_POST['ma_hoc_phan'];
            $nguoi_tao = $_SESSION['user_id'];
            $ten_de_thi = $_POST['ten_de_thi'];
            $thoi_gian_thi = $_POST['thoi_gian_thi'];
            $thoi_gian_bat_dau = $_POST['thoi_gian_bat_dau'];
            $thoi_gian_ket_thuc = $_POST['thoi_gian_ket_thuc'];
            $so_cau_de = $_POST['so_cau_de'];
            $so_cau_tb = $_POST['so_cau_tb'];
            $so_cau_kho = $_POST['so_cau_kho'];
            $chuong = isset($_POST['chuong']) ? $_POST['chuong'] : array();
            $loai_de = $_POST['loai_de'];
            $xem_diem_thi = $_POST['xem_diem_thi'];
            $xem_dap_an = $_POST['xem_dap_an'];
            $hien_thi_bai_lam = $_POST['hien_thi_bai_lam'];
            $dao_cau_hoi = $_POST['dao_cau_hoi'];
            $dao_dap_an = $_POST['dao_dap_an'];
            $nop_bai_chuyen_tab = $_POST['nop_bai_chuyen_tab'];
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $result = $this->testModel->create($ma_hoc_phan, $nguoi_tao, $ten_de_thi, $thoi_gian_thi, $thoi_gian_bat_dau, $thoi_gian_ket_thuc, $hien_thi_bai_lam, $xem_diem_thi, $xem_dap_an, $dao_cau_hoi, $dao_dap_an, $nop_bai_chuyen_tab, $loai_de, $so_cau_de, $so_cau_tb, $so_cau_kho, $chuong, $ma_nhom_hp);
            echo $result;
        }
    }

    public function updateTest()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("de_thi", "update")) {
            $ma_de_thi = $_POST['ma_de_thi'];
            $ma_hoc_phan = $_POST['ma_hoc_phan'];
            $ten_de_thi = $_POST['ten_de_thi'];
            $thoi_gian_thi = $_POST['thoi_gian_thi'];
            $thoi_gian_bat_dau = $_POST['thoi_gian_bat_dau'];
            $thoi_gian_ket_thuc = $_POST['thoi_gian_ket_thuc'];
            $so_cau_de = $_POST['so_cau_de'];
            $so_cau_tb = $_POST['so_cau_tb'];
            $so_cau_kho = $_POST['so_cau_kho'];
            $chuong = $_POST['chuong'];
            $loai_de = $_POST['loai_de'];
            $xem_diem_thi = $_POST['xem_diem_thi'];
            $xem_dap_an = $_POST['xem_dap_an'];
            $hien_thi_bai_lam = $_POST['hien_thi_bai_lam'];
            $dao_cau_hoi = $_POST['dao_cau_hoi'];
            $dao_dap_an = $_POST['dao_dap_an'];
            $nop_bai_chuyen_tab = $_POST['nop_bai_chuyen_tab'];
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $result = $this->testModel->update($ma_de_thi, $ma_hoc_phan, $ten_de_thi, $thoi_gian_thi, $thoi_gian_bat_dau, $thoi_gian_ket_thuc, $hien_thi_bai_lam, $xem_diem_thi, $xem_dap_an, $dao_cau_hoi, $dao_dap_an, $nop_bai_chuyen_tab, $loai_de, $so_cau_de, $so_cau_tb, $so_cau_kho, $chuong, $ma_nhom_hp);
            echo $result;
        }
    }

    public function getDetail()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("de_thi", "view")) {
            $ma_de_thi = $_POST['ma_de_thi'];
            $result = $this->testModel->getById($ma_de_thi);
            echo json_encode($result);
        }
    }

    public function getTestGroup()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $result = $this->testModel->getListTestGroup($ma_nhom_hp);
            echo json_encode($result);
        }
    }

    public function addDetail()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_de_thi = $_POST['ma_de_thi'];
            $cau_hoi = $_POST['cau_hoi'];
            $result = $this->detailTestModel->createMultiple($ma_de_thi, $cau_hoi);
            echo json_encode($result);
        }
    }

    public function getQuestion()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_de_thi = $_POST['ma_de_thi'];
            $result = $this->testModel->getQuestionByUser($ma_de_thi, $_SESSION['user_id']);
            echo json_encode($result);
        }
    }

    public function getQuestionOfTestManual()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_de_thi = $_POST['ma_de_thi'];
            $result = $this->testModel->getQuestionOfTestManual($ma_de_thi);
            echo json_encode($result);
        }
    }

    public function getResultDetail()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_kq = $_POST['ma_kq'];
            $result = $this->testModel->getResultDetail($ma_kq);
            echo json_encode($result);
        }
    }


    public function startTest()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_de_thi = $_POST['ma_de_thi'];
            $user_id = $_SESSION['user_id'];
            $result = $this->resultTestModel->start($ma_de_thi, $user_id);
            $question = $this->testModel->getQuestionOfTest($ma_de_thi);
            echo json_encode($result);
        }
    }

    public function getTimeTest()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $de_thi = $_POST['de_thi'];
            $result = $this->testModel->getTimeTest($de_thi, $_SESSION['user_id']);
            echo $result;
        }
    }

    public function getTimeEndTest()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $de_thi = $_POST['de_thi'];
            $result = $this->testModel->getTimeEndTest($de_thi);
            echo $result;
        }
    }

    public function submit()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $listCauTraLoi = $_POST['listCauTraLoi'];
            $thoi_gian_thi = $_POST['thoi_gian_lam_bai'];
            str_replace("(Indochina Time)", "(UTC+7:00)", $thoi_gian_thi);
            $date = DateTime::createFromFormat('D M d Y H:i:s e+', $thoi_gian_thi);
            $ma_de_thi = $_POST['ma_de_thi'];
            $nguoi_dung = $_SESSION['user_id'];
            $result = $this->resultTestModel->submit($ma_de_thi, $nguoi_dung, $listCauTraLoi, $date->format('Y-m-d H:i:s'));
            echo $result;
        }
    }

    public function getDethi()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $de_thi = $_POST['ma_de_thi'];
            $result = $this->testModel->create_de_thi($de_thi);
            echo json_encode($result);
        }
    }

    public function tookTheExam()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_de_thi = $_POST['ma_de_thi'];
            $result = $this->resultTestModel->tookTheExam($ma_de_thi);
            echo json_encode($result);
        }
    }

    public function getExamineeByGroup()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_de_thi = $_POST['ma_de_thi'];
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $result = $this->resultTestModel->getExamineeByGroup($ma_de_thi, $ma_nhom_hp);
            echo json_encode($result);
        }
    }

    public function getQuery($filter, $input, $args)
    {
        $result = $this->resultTestModel->getQuery($filter, $input, $args);
        return $result;
    }

    public function getStatictical()
    {
        $ma_de_thi = $_POST['ma_de_thi'];
        $ma_nhom_hp = $_POST['ma_nhom_hp'];
        $result = $this->resultTestModel->getStatictical($ma_de_thi, $ma_nhom_hp);
        echo json_encode($result);
    }

    public function chuyentab()
    {
        $ma_de_thi = $_POST['ma_de_thi'];
        $id = $_SESSION['user_id'];
        $result = $this->resultTestModel->chuyentab($ma_de_thi, $id);
        echo $result;
    }

    public function slThoat()
    {
        $ma_de_thi = $_POST['ma_de_thi'];
        $id = $_SESSION['user_id'];
        $result = $this->resultTestModel->slThoat($ma_de_thi, $id);
        echo $result;
    }

    public function exportPdf($ma_kq)
    {
        // Khởi tạo Dompdf với các tùy chọn
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);

        // Lấy dữ liệu từ model
        $info = $this->resultTestModel->getInfoPrintPdf($ma_kq);
        $cauHoi = $this->testModel->getResultDetail($ma_kq);
        $diem = $info['diem_thi'] ?: 0;
        $so_cau_dung = $info['so_cau_dung'] ?: 0;

        // Đảm bảo dữ liệu UTF-8
        $info['ten_de_thi'] = mb_convert_encoding($info['ten_de_thi'], 'UTF-8', 'auto');
        $info['ten_hoc_phan'] = mb_convert_encoding($info['ten_hoc_phan'], 'UTF-8', 'auto');
        $info['ho_ten'] = mb_convert_encoding($info['ho_ten'], 'UTF-8', 'auto');
        foreach ($cauHoi as &$ch) {
            $ch['noi_dung_ch'] = mb_convert_encoding($ch['noi_dung_ch'], 'UTF-8', 'auto');
            foreach ($ch['cau_tra_loi'] as &$ctl) {
                $ctl['noi_dung_tl'] = mb_convert_encoding($ctl['noi_dung_tl'], 'UTF-8', 'auto');
            }
        }

        // Tạo nội dung HTML
        $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <style>
            * {padding: 0; margin: 0; box-sizing: border-box;}
            body {font-family: DejaVu Sans, sans-serif; padding: 50px;}
            table {width: 100%; border-collapse: collapse;}
            td {padding: 5px;}
            .bold {font-weight: bold;}
            .italic {font-style: italic;}
            hr {margin: 20px 0;}
        </style>
    </head>
    <body>
        <table>
            <tr>
                <td style="text-align: center;" class="bold">
                    TRƯỜNG ĐẠI MỎ ĐỊA CHẤT<br>
                    KHOA CÔNG NGHỆ THÔNG TIN<br><br><br>
                </td>
                <td style="text-align: center;">
                    <p class="bold">' . mb_strtoupper($info['ten_de_thi'], 'UTF-8') . '</p>
                    <p class="bold">Học phần: ' . htmlspecialchars($info['ten_hoc_phan'], ENT_QUOTES, 'UTF-8') . '</p>
                    <p class="bold">Mã học phần: ' . htmlspecialchars($info['ma_hoc_phan'], ENT_QUOTES, 'UTF-8') . '</p>
                    <p class="italic">Thời gian làm bài: ' . htmlspecialchars($info['thoi_gian_thi'], ENT_QUOTES, 'UTF-8') . ' phút</p>
                </td>
            </tr>
        </table>
        <table style="margin-bottom: 10px;">
            <tr>
                <td>Mã sinh viên: ' . htmlspecialchars($info['ma_nguoi_dung'], ENT_QUOTES, 'UTF-8') . '</td>
                <td>Tên thí sinh: ' . htmlspecialchars($info['ho_ten'], ENT_QUOTES, 'UTF-8') . '</td>
            </tr>
            <tr>
                <td>Số câu đúng: ' . $so_cau_dung . '/' . $info['tong_so_cau_hoi'] . '</td>
                <td>Điểm: ' . $diem . '</td>
            </tr>
        </table>
        <hr>
        <div style="margin-top: 20px;">
    ';

        // Thêm các câu hỏi và đáp án
        // Trong vòng lặp hiển thị câu hỏi và đáp án
        foreach ($cauHoi as $index => $ch) {
            $html .= '<li style="list-style: none;"><strong>Câu ' . ($index + 1) . '</strong>: ' . strip_tags($ch['noi_dung_ch']) . '<ol type="A" style="margin-left: 30px;">';
            foreach ($ch['cau_tra_loi'] as $ctl) {
                $dapAn = $ctl['la_dap_an'] == "1" ? " (Đáp án đúng)" : "";
                $dapAnChon = $ctl['ma_cau_tl'] == $ch['dap_an_chon'] ? " (Đáp án đã chọn)" : "";
                $html .= '<li>' . strip_tags($ctl['noi_dung_tl']) . $dapAnChon . $dapAn . '</li>';
            }
            $html .= '</ol></li>';
        }

        $html .= '
        </div>
        </body>
        </html>
    ';

        // Tải HTML và render PDF
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Xuất file PDF
        $output = $dompdf->output();
        echo base64_encode($output);
    }

    public function exportExcel()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_de_thi = $_POST['ma_de_thi'];
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $ds = $_POST['ds'];

            // Lấy dữ liệu điểm
            $result = $this->resultTestModel->getTestScoreGroup($ma_de_thi, $ma_nhom_hp);
            if ($ma_nhom_hp == 0) {
                $result = $this->resultTestModel->getTestAll($ma_de_thi, $ds);
            }

            // Khởi tạo đối tượng Spreadsheet mới
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle("Danh sách kết quả");

            // Thiết lập độ rộng cột
            $sheet->getColumnDimension('A')->setWidth(15);
            $sheet->getColumnDimension('B')->setWidth(30);
            $sheet->getColumnDimension('C')->setWidth(10);
            $sheet->getColumnDimension('D')->setWidth(20);
            $sheet->getColumnDimension('E')->setWidth(20);
            $sheet->getColumnDimension('F')->setWidth(20);

            // Tạo style cho header
            $headerStyle = [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '33FF33']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER
                ]
            ];

            // Đặt tiêu đề
            $sheet->setCellValue('A1', 'MSSV');
            $sheet->setCellValue('B1', 'Họ và tên');
            $sheet->setCellValue('C1', 'Điểm thi');
            $sheet->setCellValue('D1', 'Thời gian vào thi');
            $sheet->setCellValue('E1', 'Thời gian làm bài');
            $sheet->setCellValue('F1', 'Số câu đúng');
            $sheet->setCellValue('G1', 'Số lần chuyển Tab');
            $sheet->getStyle('A1:G1')->applyFromArray($headerStyle);

            // Đổ dữ liệu
            $numRow = 2;
            foreach ($result as $row) {
                $sheet->setCellValue('A' . $numRow, $row["ma_nguoi_dung"]);
                $sheet->setCellValue('B' . $numRow, $row["ho_ten"]);
                $sheet->setCellValue('C' . $numRow, $row["diem_thi"] == "" ? "0" : $row["diem_thi"]);
                $sheet->setCellValue('D' . $numRow, $row["thoi_gian_vao_thi"] == "" ? "0" : $row["thoi_gian_vao_thi"]);
                $sheet->setCellValue('E' . $numRow, $row["thoi_gian_lam_bai"] == "" ? "0" : $row["thoi_gian_lam_bai"]);
                $sheet->setCellValue('F' . $numRow, $row["so_cau_dung"] == "" ? "0" : $row["so_cau_dung"]);
                $sheet->setCellValue('G' . $numRow, $row["so_lan_chuyen_tab"] == "" ? "0" : $row["so_lan_chuyen_tab"]);

                // Căn giữa các ô
                $sheet->getStyle("A" . $numRow . ":G" . $numRow)
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $numRow++;
            }

            // Xuất file Excel
            $writer = new Xlsx($spreadsheet);
            ob_start();
            $writer->save('php://output');
            $xlsData = ob_get_contents();
            ob_end_clean();

            $response = [
                'status' => TRUE,
                'file' => "data:application/vnd.ms-excel;base64," . base64_encode($xlsData)
            ];

            die(json_encode($response));
        }
    }

    public function getMarkOfAllTest()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $result = $this->resultTestModel->getMarkOfAllTest($ma_nhom_hp);

            // Khởi tạo Spreadsheet
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle("Danh sách kết quả");

            // Thiết lập độ rộng cột
            $endCol = $this->toAlpha(count($result[0]) - 1);
            for ($x = 0; $x < count($result[0]); $x++) {
                $sheet->getColumnDimension($this->toAlpha($x))->setWidth(25);
            }

            // Tạo style cho header
            $headerStyle = [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '33FF33']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER
                ]
            ];

            // Đặt tiêu đề
            for ($x = 0; $x < count($result[0]); $x++) {
                $sheet->setCellValue($this->toAlpha($x) . "1", $result[0][$x]);
            }
            $sheet->getStyle("A1:" . $endCol . "1")->applyFromArray($headerStyle);

            // Đổ dữ liệu
            $numRow = 2;
            for ($x = 1; $x < count($result); $x++) {
                for ($y = 0; $y < count($result[$x]); $y++) {
                    $sheet->setCellValue($this->toAlpha($y) . $numRow, $result[$x][$y] == "" ? "0" : $result[$x][$y]);
                }

                // Căn giữa các ô
                $sheet->getStyle("A" . $numRow . ":" . $endCol . $numRow)
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $numRow++;
            }

            // Xuất file Excel
            $writer = new Xlsx($spreadsheet);
            ob_start();
            $writer->save('php://output');
            $xlsData = ob_get_contents();
            ob_end_clean();

            $response = [
                'status' => TRUE,
                'file' => "data:application/vnd.ms-excel;base64," . base64_encode($xlsData)
            ];

            die(json_encode($response));
        }
    }

    // Hàm chuyển số thành ký tự cột Excel (A, B, C,...)
    private function toAlpha($num)
    {
        return chr(65 + $num);
    }


    public function check()
    {
        $result = $this->resultTestModel->getMarkOfAllTest(2);
        echo "</br>";
        print_r($result);
    }

    public function getGroupsTakeTests()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $tests = $_POST["tests"];
            $result = $this->testModel->getGroupsTakeTests($tests);
            echo json_encode($result);
        }
    }

    public function getTestsGroupWithUserResult()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_nhom_hp = $_POST['ma_nhom_hp'];
            $result = $this->testModel->getTestsGroupWithUserResult($ma_nhom_hp, $_SESSION['user_id']);
            echo json_encode($result);
        }
    }
}
