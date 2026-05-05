<?php
require_once "./mvc/core/AuthCore.php";
require_once './vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class SubjectController extends ControllerCore
{
    public $subjectModel;
    public $chapterModel;

    public function __construct()
    {
        $this->subjectModel = $this->model("SubjectModel");
        $this->chapterModel = $this->model("ChapterModel");
        require_once "./mvc/core/PaginationCore.php";
    }

    public function default()
    {
        if (AuthCore::checkPermission("hoc_phan", "view")) {
            $this->view("layouts/main_layout", [
                "Page" => "subject_management",
                "Title" => "Quản lý học phần",
                "Script" => "subject_management",
                "Plugin" => [
                    "sweetalert2" => 1,
                    "jquery-validate" => 1,
                    "notify" => 1,
                    "pagination" => [],
                ]
            ]);
        } else $this->view("layouts/single_layout", ["Page" => "error/page_403", "Title" => "Lỗi !"]);
    }

    public function add()
    {
        $ma_hoc_phan = $_POST['ma_hoc_phan'];
        $ten_hoc_phan = $_POST['ten_hoc_phan'];
        $so_tin_chi = $_POST['so_tin_chi'];
        $so_tiet_ly_thuyet = $_POST['so_tiet_ly_thuyet'];
        $so_tiet_thuc_hanh = $_POST['so_tiet_thuc_hanh'];
        $result = $this->subjectModel->create($ma_hoc_phan, $ten_hoc_phan, $so_tin_chi, $so_tiet_ly_thuyet, $so_tiet_thuc_hanh);
        echo $result;
    }

    public function checkSubject()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_hoc_phan = $_POST['ma_hoc_phan'];
            $result = $this->subjectModel->checkSubject($ma_hoc_phan);
            echo json_encode($result);
        }
    }

    public function update()
    {
        $id = $_POST['id'];
        $ma_hoc_phan = $_POST['ma_hoc_phan'];
        $ten_hoc_phan = $_POST['ten_hoc_phan'];
        $so_tin_chi = $_POST['so_tin_chi'];
        $so_tiet_ly_thuyet = $_POST['so_tiet_ly_thuyet'];
        $so_tiet_thuc_hanh = $_POST['so_tiet_thuc_hanh'];
        $result = $this->subjectModel->update($id, $ma_hoc_phan, $ten_hoc_phan, $so_tin_chi, $so_tiet_ly_thuyet, $so_tiet_thuc_hanh);
        echo $result;
    }

    public function delete()
    {
        $ma_hoc_phan = $_POST['ma_hoc_phan'];
        $result = $this->subjectModel->delete($ma_hoc_phan);
        echo $result;
    }

    public function getSubjectAssignment()
    {
        $id = $_SESSION['user_id'];
        $data = $this->subjectModel->getAllSubjectAssignment($id);
        echo json_encode($data);
    }

    public function getDetail()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $data = $this->subjectModel->getById($_POST['ma_hoc_phan']);
            echo json_encode($data);
        }
        echo false;
    }

    //Chapter
    public function getAllChapter()
    {
        $result = $this->chapterModel->getAll($_POST['ma_hoc_phan']);
        echo json_encode($result);
    }

    public function chapterDelete()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $result = $this->chapterModel->delete($_POST['ma_chuong']);
            echo $result;
        }
    }

    public function addChapter()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $result = $this->chapterModel->insert($_POST['ma_hoc_phan'], $_POST['ten_chuong']);
            echo $result;
        }
    }

    public function updateChapter()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $result = $this->chapterModel->update($_POST['ma_chuong'], $_POST['ten_chuong']);
            echo $result;
        }
    }

    public function search()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $result = $this->subjectModel->search($_POST['input']);
            echo json_encode($result);
        }
    }

    // THÊM QUA FILE
    public function addExcel()
    {
        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            echo json_encode(['error' => 'Phương thức không hợp lệ']);
            return;
        }

        if (empty($_FILES['fileToUpload'])) {
            echo json_encode(['error' => 'Vui lòng chọn file để tải lên']);
            return;
        }

        $file = $_FILES['fileToUpload'];

        if ($file['error'] != UPLOAD_ERR_OK) {
            echo json_encode(['error' => 'Lỗi khi tải lên file']);
            return;
        }

        $allowed_extensions = ['xlsx', 'xls', 'csv'];
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($file_extension, $allowed_extensions)) {
            echo json_encode(['error' => 'File không đúng định dạng, chỉ chấp nhận .xlsx, .xls hoặc .csv']);
            return;
        }

        try {
            $spreadsheet = IOFactory::load($file['tmp_name']);
            $sheet = $spreadsheet->getActiveSheet();
            $highestRow = $sheet->getHighestRow();
            $highestColumn = $sheet->getHighestColumn();
            $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

            $addedSubjectCount = 0;
            $addedChapterCount = 0;
            $skippedSubjectCount = 0;
            $skippedChapterCount = 0;
            $errors = [];

            for ($row = 2; $row <= $highestRow; $row++) {
                $ma_hoc_phan = trim($sheet->getCell('A' . $row)->getValue());
                $ten_hoc_phan = trim($sheet->getCell('B' . $row)->getValue());
                $so_tin_chi = trim($sheet->getCell('C' . $row)->getValue());
                $so_tiet_ly_thuyet = trim($sheet->getCell('D' . $row)->getValue());
                $so_tiet_thuc_hanh = trim($sheet->getCell('E' . $row)->getValue());

                $chapters = [];
                for ($col = 6; $col <= $highestColumnIndex; $col++) {
                    $columnLetter = Coordinate::stringFromColumnIndex($col);
                    $chapterName = trim($sheet->getCell($columnLetter . $row)->getValue());
                    if (!empty($chapterName)) {
                        $chapters[] = $chapterName;
                    }
                }

                if (empty($ma_hoc_phan) || empty($ten_hoc_phan) || empty($so_tin_chi)) {
                    $errors[] = "Dòng $row: Dữ liệu học phần không đầy đủ, bỏ qua.";
                    continue;
                }

                $checkResult = $this->subjectModel->checkSubject($ma_hoc_phan);
                if (!empty($checkResult)) {
                    $skippedSubjectCount++;
                    // Nếu học phần đã tồn tại, chỉ thêm các chương mới
                    if (!empty($chapters)) {
                        foreach ($chapters as $ten_chuong) {
                            // Kiểm tra xem chương đã tồn tại chưa (nếu cần)
                            // Nếu không cần kiểm tra, có thể thêm trực tiếp
                            $chapterResult = $this->chapterModel->insert($ma_hoc_phan, $ten_chuong);
                            if ($chapterResult) {
                                $addedChapterCount++;
                            } else {
                                $skippedChapterCount++;
                                $errors[] = "Dòng $row: Lỗi khi thêm chương '$ten_chuong' cho học phần $ma_hoc_phan.";
                            }
                        }
                    }
                    continue;
                }

                // Nếu học phần chưa tồn tại, thêm học phần và các chương
                $result = $this->subjectModel->create($ma_hoc_phan, $ten_hoc_phan, $so_tin_chi, $so_tiet_ly_thuyet, $so_tiet_thuc_hanh);
                if ($result) {
                    $addedSubjectCount++;
                    foreach ($chapters as $ten_chuong) {
                        $chapterResult = $this->chapterModel->insert($ma_hoc_phan, $ten_chuong);
                        if ($chapterResult) {
                            $addedChapterCount++;
                        } else {
                            $errors[] = "Dòng $row: Lỗi khi thêm chương '$ten_chuong' cho học phần $ma_hoc_phan.";
                        }
                    }
                } else {
                    $errors[] = "Dòng $row: Lỗi khi thêm học phần $ma_hoc_phan.";
                }
            }

            echo json_encode([
                'success' => true,
                'message' => "Đã thêm $addedSubjectCount học phần mới và $addedChapterCount chương vào các học phần có sẵn.",
                'addedSubjectCount' => $addedSubjectCount,
                'addedChapterCount' => $addedChapterCount,
                'skippedSubjectCount' => $skippedSubjectCount,
                'skippedChapterCount' => $skippedChapterCount,
                'errors' => $errors
            ]);
        } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
            echo json_encode(['error' => 'Lỗi đọc file Excel: ' . $e->getMessage()]);
        } catch (\Exception $e) {
            echo json_encode(['error' => 'Lỗi xử lý: ' . $e->getMessage()]);
        }
    }
    public function getQuery($filter, $input, $args)
    {
        $result = $this->subjectModel->getQuery($filter, $input, $args);
        return $result;
    }
}
