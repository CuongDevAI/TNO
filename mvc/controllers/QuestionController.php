<?php

use PhpOffice\PhpWord\Element\AbstractContainer;
use PhpOffice\PhpWord\Element\Text;
use PhpOffice\PhpWord\IOFactory as WordIOFactory;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class QuestionController extends ControllerCore
{
    public $questionModel;
    public $answerModel;

    function __construct()
    {
        $this->questionModel = $this->model("QuestionModel");
        $this->answerModel = $this->model("AnswerModel");
        parent::__construct();
        require_once "./mvc/core/PaginationCore.php";
        require_once "./mvc/core/AuthCore.php";
    }

    function default()
    {
        if (AuthCore::checkPermission("cau_hoi", "view")) {
            $this->view("layouts/main_layout", [
                "Page" => "question_management",
                "Title" => "Quản lí câu hỏi",
                "Plugin" => [
                    "ckeditor" => 1,
                    "select" => 1,
                    "notify" => 1,
                    "sweetalert2" => 1,
                    "pagination" => [],
                    "jquery-validate" => 1,
                ],
                "Script" => "question_management",
                "user_id" => $_SESSION['user_id'],
            ]);
        } else {
            $this->view("layouts/single_layout", ["Page" => "error/page_404", "Title" => "Lỗi !"]);
        }
    }

    public function xulyDocx()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("cau_hoi", "create")) {
            require_once 'vendor/autoload.php';
            $filename = $_FILES["fileToUpload"]["tmp_name"];
            $objReader = WordIOFactory::createReader('Word2007');
            $phpWord = $objReader->load($filename);
            $text = '';

            function getWordText($element)
            {
                $result = '';
                if ($element instanceof AbstractContainer) {
                    foreach ($element->getElements() as $element) {
                        $result .= getWordText($element);
                    }
                } elseif ($element instanceof Text) {
                    $result .= $element->getText();
                }
                return $result;
            }

            foreach ($phpWord->getSections() as $section) {
                foreach ($section->getElements() as $element) {
                    $text .= trim(getWordText($element));
                    $text .= "\\n";
                }
            }

            $text = rtrim($text, "\\n");
            substr($text, -1);
            $questions = explode("\\n\\n", $text);
            $arrques = array();
            for ($i = 0; $i < count($questions); $i++) {
                $data = explode("\\n", $questions[$i]);
                $arrques[$i]['level'] = substr($data[0], 1, 1); // bắt đầu từ kí tự số 1 lấy 1 giá trị
                $arrques[$i]['question'] = substr(trim($data[0]), 4);
                $arrques[$i]['answer'] = ord(trim(substr($data[count($data) - 1], 8))) - 65 + 1; //Hàm này trả về mã ASCII của ký tự và thứ tự của đáp án
                $arrques[$i]['option'] = array();
                for ($j = 1; $j < count($data) - 1; $j++) {
                    $arrques[$i]['option'][] = trim(substr($data[$j], 3));
                }
            }
            echo json_encode($arrques);
        }
    }

    public function addExcel()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && AuthCore::checkPermission("cau_hoi", "create")) {
            require_once 'vendor/autoload.php';
            $inputFileName = $_FILES["fileToUpload"]["tmp_name"];

            try {
                $spreadsheet = IOFactory::load($inputFileName);
                $sheet = $spreadsheet->getActiveSheet();

                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();
                $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

                $data = [];
                for ($i = 2; $i <= $highestRow; $i++) {
                    // Reset mảng option cho mỗi câu hỏi
                    $options = [];

                    // Lấy các giá trị từ file Excel
                    $level = $sheet->getCell([1, $i])->getValue();       // Cột 1: Độ khó
                    $question = $sheet->getCell([2, $i])->getValue();   // Cột 2: Câu hỏi

                    // Lấy các lựa chọn (từ cột 3 đến cột 6 - A,B,C,D)
                    for ($col = 3; $col <= 6; $col++) {
                        $options[] = $sheet->getCell([$col, $i])->getValue();
                    }

                    // Lấy đáp án (cột 7)
                    $answer = $sheet->getCell([7, $i])->getValue();

                    // Xây dựng mảng dữ liệu
                    $data[] = [
                        'level' => $level,
                        'question' => $question,
                        'option' => $options,
                        'answer' => $answer
                    ];
                }

                echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            } catch (Exception $e) {
                die('Lỗi không thể đọc file: ' . $e->getMessage());
            }
        }
    }

    public function addQues()
    {
        if (AuthCore::checkPermission("cau_hoi", "create")) {
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $ma_hoc_phan = $_POST['ma_hoc_phan'];
                $ma_chuong = $_POST['ma_chuong'];
                $do_kho = $_POST['do_kho'];
                $noi_dung_ch = $_POST['noi_dung_ch'];
                $cau_tra_loi = $_POST['cau_tra_loi'];
                $nguoi_tao = $_SESSION['user_id'];
                $result = $this->questionModel->create($noi_dung_ch, $do_kho, $ma_hoc_phan, $ma_chuong, $nguoi_tao);
                $ma_cau_hoi = mysqli_insert_id($result);
                $check = '';
                foreach ($cau_tra_loi as $x) {
                    $this->answerModel->create($ma_cau_hoi, $x['content'], $x['check'] == 'true' ? 1 : 0);
                }
                echo $check;
            }
        }
    }

    public function addQuesFile()
    {
        if (AuthCore::checkPermission("cau_hoi", "create")) {
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $nguoi_tao = $_SESSION['user_id'];
                $hoc_phan = $_POST['hoc_phan'];
                $chuong = $_POST['chuong'];
                $questions = $_POST["questions"];
                foreach ($questions as $question) {
                    $level = $question['level'];
                    $noi_dung_ch = $question['question'];
                    $answer = $question['answer'];
                    $options = $question['option'];
                    $result = $this->questionModel->create($noi_dung_ch, $level, $hoc_phan, $chuong, $nguoi_tao);
                    $ma_cau_hoi = mysqli_insert_id($result);
                    $index = 1;
                    foreach ($options as $option) {
                        $check = 0;
                        if ($index == $answer) {
                            $check = 1;
                        }
                        $this->answerModel->create($ma_cau_hoi, $option, $check);
                        $index++;
                    }
                }
            }
        }
    }

    public function getQuestion()
    {
        if (AuthCore::checkPermission("cau_hoi", "view")) {
            if ($_SERVER['REQUEST_METHOD'] == 'GET') {
                $result = $this->questionModel->getAll();
                echo json_encode($result);
            }
        }
    }

    public function delete()
    {
        if (AuthCore::checkPermission("cau_hoi", "delete")) {
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $id = $_POST['ma_cau_hoi'];
                $this->questionModel->delete($id);
            }
        }
    }

    public function getQuestionById()
    {
        if (AuthCore::checkPermission("cau_hoi", "view")) {
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $id = $_POST['id'];
                $result = $this->questionModel->getById($id);
                echo json_encode($result);
            }
        }
    }

    public function getAnswerById()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $id = $_POST['id'];
            $result = $this->answerModel->getAll($id);
            echo json_encode($result);
        }
    }

    public function editQuesion()
    {
        if (AuthCore::checkPermission("cau_hoi", "update")) {
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $id = $_POST['id'];
                $this->answerModel->deletebyanswer($id);
                $ma_hoc_phan = $_POST['ma_hoc_phan'];
                $ma_chuong = $_POST['ma_chuong'];
                $do_kho = $_POST['do_kho'];
                $noi_dung_ch = $_POST['noi_dung_ch'];
                $cau_tra_loi = $_POST['cau_tra_loi'];
                $nguoi_tao = $_SESSION['user_id'];
                $result = $this->questionModel->update($id, $noi_dung_ch, $do_kho, $ma_hoc_phan, $ma_chuong, $nguoi_tao);
                $ma_cau_hoi = $id;
                foreach ($cau_tra_loi as $x) {
                    $this->answerModel->create($ma_cau_hoi, $x['content'], $x['check'] == 'true' ? 1 : 0);
                }
            }
        }
    }

    public function getTotalPage()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $content = $_POST['content'];
            $select = $_POST['selected'];
            echo $this->questionModel->getTotalPage($content);
        }
    }

    public function getQuestionBySubject()
    {
        AuthCore::checkAuthentication();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_hoc_phan = $_POST['ma_hoc_phan'];
            $ma_chuong = $_POST['ma_chuong'];
            $do_kho = $_POST['do_kho'];
            $content = $_POST['content'];
            $page = $_POST['page'];
            $result = $this->questionModel->getQuestionBySubject($ma_hoc_phan, $ma_chuong, $do_kho, $content, $page);
            echo json_encode($result);
        }
    }

    public function getTotalPageQuestionBySubject()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ma_hoc_phan = $_POST['ma_hoc_phan'];
            $ma_chuong = $_POST['ma_chuong'];
            $do_kho = $_POST['do_kho'];
            $content = $_POST['content'];
            $result = $this->questionModel->getTotalPageQuestionBySubject($ma_hoc_phan, $ma_chuong, $do_kho, $content);
            echo $result;
        }
    }

    public function getQuery($filter, $input, $args)
    {
        $result = $this->questionModel->getQuery($filter, $input, $args);
        return $result;
    }

    public function getAnswersForMultipleQuestions()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $arr_question_id = $_POST['questions'];
            $result = $this->answerModel->getAnswersForMultipleQuestions($arr_question_id);
            echo json_encode($result);
        }
    }

    public function getsoluongcauhoi()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $chuong = isset($_POST['chuong']) ? $_POST['chuong'] : array();
            $hoc_phan = $_POST['hoc_phan'];
            $do_kho = $_POST['do_kho'];
            $result = $this->questionModel->getsoluongcauhoi($chuong, $hoc_phan, $do_kho);
            echo $result;
        }
    }
}
