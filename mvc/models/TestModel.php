<?php
require_once "AnswerModel.php";
class TestModel extends DbCore
{
    public function create($hoc_phan_thi, $nguoi_tao, $ten_de_thi, $thoi_gian_thi, $thoi_gian_bat_dau, $thoi_gian_ket_thuc, $hien_thi_bai_lam, $xem_diem_thi, $xem_dap_an, $dao_cau_hoi, $dao_dap_an, $nop_bai_chuyen_tab, $loai_de, $so_cau_de, $so_cau_tb, $so_cau_kho, $chuong, $nhom_hoc_phan)
    {
        $sql = "INSERT INTO `de_thi`(`hoc_phan_thi`, `nguoi_tao`, `ten_de_thi`, `thoi_gian_thi`, `thoi_gian_bat_dau`, `thoi_gian_ket_thuc`, `hien_thi_bai_lam`, `xem_diem_thi`, `xem_dap_an`, `dao_cau_hoi`, `dao_dap_an`, `nop_bai_chuyen_tab`, `loai_de`, `so_cau_de`, `so_cau_tb`, `so_cau_kho`) VALUES ('$hoc_phan_thi','$nguoi_tao','$ten_de_thi','$thoi_gian_thi','$thoi_gian_bat_dau','$thoi_gian_ket_thuc','$hien_thi_bai_lam','$xem_diem_thi','$xem_dap_an','$dao_cau_hoi','$dao_dap_an','$nop_bai_chuyen_tab','$loai_de','$so_cau_de','$so_cau_tb','$so_cau_kho')";
        $result = mysqli_query($this->con, $sql);
        if ($result) {
            $ma_de_thi = mysqli_insert_id($this->con);
            // Một đề thi giao cho nhiều nhóm
            $result = $this->create_giao_de_thi($ma_de_thi, $nhom_hoc_phan);
            // Một đề thi thì có nhiều chương
            $result = $this->create_chuongde_thi($ma_de_thi, $chuong);
            return $ma_de_thi;
        } else return false;
    }

    // 
    public function create_de_thi_auto($ma_de_thi, $hoc_phan, $chuong, $so_cau_de, $so_cau_tb, $so_cau_kho)
    {
        $valid = true;
        $sql_caude = "SELECT * FROM cau_hoi ch join hoc_phan hp on ch.ma_hoc_phan = hp.ma_hoc_phan where ch.ma_hoc_phan = $hoc_phan and ch.do_kho = 1 and ";
        $sql_cautb = "SELECT * FROM cau_hoi ch join hoc_phan hp on ch.ma_hoc_phan = hp.ma_hoc_phan where ch.ma_hoc_phan = $hoc_phan and ch.do_kho = 2 and ";
        $sql_caukho = "SELECT * FROM cau_hoi ch join hoc_phan hp on ch.ma_hoc_phan = hp.ma_hoc_phan where ch.ma_hoc_phan = $hoc_phan and ch.do_kho = 3 and ";
        $countChuong = count($chuong) - 1;
        $detailChuong = "(";
        $i = 0;
        while ($i < $countChuong) {
            $detailChuong .= "ch.ma_chuong='$chuong[$i]' or ";
            $i++;
        }
        $detailChuong .= "ch.ma_chuong=$chuong[$countChuong])";

        $sql_caude = $sql_caude . $detailChuong . " order by rand() limit $so_cau_de";
        $sql_cautb = $sql_cautb . $detailChuong . " order by rand() limit $so_cau_tb";
        $sql_caukho = $sql_caukho . $detailChuong . " order by rand() limit $so_cau_kho";

        $result_cd = mysqli_query($this->con, $sql_caude);
        $result_tb = mysqli_query($this->con, $sql_cautb);
        $result_ck = mysqli_query($this->con, $sql_caukho);

        $data_cd = array();

        while ($row = mysqli_fetch_assoc($result_cd)) {
            $data_cd[] = $row;
        }
        while ($row = mysqli_fetch_assoc($result_tb)) {
            $data_cd[] = $row;
        }
        while ($row = mysqli_fetch_assoc($result_ck)) {
            $data_cd[] = $row;
        }
        shuffle($data_cd);
        return $data_cd;
    }

    public function create_chuongde_thi($ma_de_thi, $chuong)
    {
        $valid = true;
        foreach ($chuong as $ma_chuong) {
            $sql = "INSERT INTO `de_thi_tu_dong`(`ma_de_thi`, `ma_chuong`) VALUES ('$ma_de_thi','$ma_chuong')";
            $result = mysqli_query($this->con, $sql);
            if (!$result) $valid = false;
        }
        return $valid;
    }

    public function update_chuongde_thi($ma_de_thi, $chuong)
    {
        $valid = true;
        $sql = "DELETE FROM `de_thi_tu_dong` WHERE `ma_de_thi`='$ma_de_thi'";
        $result_del = mysqli_query($this->con, $sql);
        if ($result_del) $result_update = $this->create_chuongde_thi($ma_de_thi, $chuong);
        else $valid = false;
        return $valid;
    }

    public function create_giao_de_thi($ma_de_thi, $nhom_hoc_phan)
    {
        $valid = true;
        foreach ($nhom_hoc_phan as $ma_nhom_hp) {
            $sql = "INSERT INTO `giao_de_thi`(`ma_de_thi`, `ma_nhom_hp`) VALUES ('$ma_de_thi','$ma_nhom_hp')";
            $result = mysqli_query($this->con, $sql);
            if (!$result) $valid = false;
        }
        return $valid;
    }

    public function update_giao_de_thi($ma_de_thi, $nhom_hoc_phan)
    {
        $valid = true;
        $sql = "DELETE FROM `giao_de_thi` WHERE `ma_de_thi`='$ma_de_thi'";
        $result_del = mysqli_query($this->con, $sql);
        if ($result_del) $result_update = $this->create_giao_de_thi($ma_de_thi, $nhom_hoc_phan);
        else $valid = false;
        return $valid;
    }

    public function update($ma_de_thi, $hoc_phan_thi, $ten_de_thi, $thoi_gian_thi, $thoi_gian_bat_dau, $thoi_gian_ket_thuc, $hien_thi_bai_lam, $xem_diem_thi, $xem_dap_an, $dao_cau_hoi, $dao_dap_an, $nop_bai_chuyen_tab, $loai_de, $so_cau_de, $so_cau_tb, $so_cau_kho, $chuong, $nhom_hoc_phan)
    {
        $valid = true;
        $sql = "UPDATE `de_thi` SET `hoc_phan_thi`='$hoc_phan_thi',`ten_de_thi`='$ten_de_thi',`thoi_gian_thi`='$thoi_gian_thi',`thoi_gian_bat_dau`='$thoi_gian_bat_dau',`thoi_gian_ket_thuc`='$thoi_gian_ket_thuc',`hien_thi_bai_lam`='$hien_thi_bai_lam',`xem_diem_thi`='$xem_diem_thi',`xem_dap_an`='$xem_dap_an',`dao_cau_hoi`='$dao_cau_hoi',`dao_dap_an`='$dao_dap_an',`nop_bai_chuyen_tab`='$nop_bai_chuyen_tab',`loai_de`='$loai_de',`so_cau_de`='$so_cau_de',`so_cau_tb`='$so_cau_tb',`so_cau_kho`='$so_cau_kho' WHERE `ma_de_thi`='$ma_de_thi'";
        $result = mysqli_query($this->con, $sql);
        if ($result) {
            // Một đề thi giao cho nhiều nhóm
            $result = $this->update_giao_de_thi($ma_de_thi, $nhom_hoc_phan);
            // Một đề thi thì có nhiều chương
            $result = $this->update_chuongde_thi($ma_de_thi, $chuong);
        } else $valid = false;
        return $valid;
    }

    public function delete($ma_de_thi)
    {
        $valid = true;
        $sql = "UPDATE `de_thi` SET `trang_thai`= 0 WHERE `ma_de_thi` = $ma_de_thi";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }

    // Lấy đề thi mà người dùng tạo
    public function getAll($nguoi_tao)
    {
        $sql = "SELECT de_thi.ma_de_thi, ten_de_thi, hoc_phan.ten_hoc_phan, thoi_gian_bat_dau, thoi_gian_ket_thuc, nhom_hoc_phan.ten_nhom_hp, nam_hoc, hoc_ky
        FROM de_thi, hoc_phan, giao_de_thi, nhom_hoc_phan
        WHERE de_thi.hoc_phan_thi = hoc_phan.ma_hoc_phan AND de_thi.ma_de_thi = giao_de_thi.ma_de_thi AND nhom_hoc_phan.ma_nhom_hp = giao_de_thi.ma_nhom_hp AND nguoi_tao = $nguoi_tao AND de_thi.trang_thai = 1
        ORDER BY de_thi.ma_de_thi DESC";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $ma_de_thi = $row['ma_de_thi'];
            $index = array_search($ma_de_thi, array_column($rows, 'ma_de_thi'));
            if ($index === false) {
                $item = [
                    "ma_de_thi" => $ma_de_thi,
                    "ten_de_thi" => $row['ten_de_thi'],
                    "thoi_gian_bat_dau" => date_format(date_create($row['thoi_gian_bat_dau']), "H:i d/m/Y"),
                    "thoi_gian_ket_thuc" => date_format(date_create($row['thoi_gian_ket_thuc']), "H:i d/m/Y"),
                    "ten_hoc_phan" => $row['ten_hoc_phan'],
                    "nam_hoc" => $row['nam_hoc'],
                    "hoc_ky" => $row['hoc_ky'],
                    "nhom_hoc_phan" => [$row['ten_nhom_hp']]
                ];
                array_push($rows, $item);
            } else {
                array_push($rows[$index]["nhom_hoc_phan"], $row['ten_nhom_hp']);
            }
        }
        return $rows;
    }

    // Lấy chi tiết đề thi
    public function getById($ma_de_thi)
    {
        $sql_de_thi = "SELECT de_thi.*, hoc_phan.ten_hoc_phan FROM de_thi, hoc_phan WHERE ma_de_thi = $ma_de_thi AND de_thi.hoc_phan_thi = hoc_phan.ma_hoc_phan";
        $result_de_thi = mysqli_query($this->con, $sql_de_thi);
        $de_thi = mysqli_fetch_assoc($result_de_thi);
        if ($de_thi != null) {
            $sql_giao_de_thi = "SELECT ma_nhom_hp FROM giao_de_thi WHERE ma_de_thi = $ma_de_thi";
            $sql_de_thi_tu_dong = "SELECT ma_chuong FROM de_thi_tu_dong WHERE ma_de_thi = $ma_de_thi";
            $result_giao_de_thi = mysqli_query($this->con, $sql_giao_de_thi);
            $result_de_thi_tu_dong = mysqli_query($this->con, $sql_de_thi_tu_dong);
            $de_thi['chuong'] = array();
            while ($row = mysqli_fetch_assoc($result_de_thi_tu_dong)) {
                $de_thi['chuong'][] = $row['ma_chuong'];
            }
            $de_thi['nhom_hoc_phan'] = array();
            while ($row = mysqli_fetch_assoc($result_giao_de_thi)) {
                $de_thi['nhom_hoc_phan'][] = $row['ma_nhom_hp'];
            }
        }
        return $de_thi;
    }

    // Lấy thông tin cơ bản của đề thi ()
    public function getInfoTestBasic($ma_de_thi)
    {
        $sql_de_thi = "SELECT de_thi.ma_de_thi, de_thi.ten_de_thi, de_thi.thoi_gian_tao,de_thi.loai_de,de_thi.nguoi_tao,hoc_phan.ma_hoc_phan, hoc_phan.ten_hoc_phan FROM de_thi, hoc_phan WHERE ma_de_thi = $ma_de_thi AND de_thi.hoc_phan_thi = hoc_phan.ma_hoc_phan";
        $result_de_thi = mysqli_query($this->con, $sql_de_thi);
        $de_thi = mysqli_fetch_assoc($result_de_thi);
        if ($de_thi != null) {
            $sql_giao_de_thi = "SELECT giao_de_thi.ma_nhom_hp, nhom_hoc_phan.ten_nhom_hp FROM giao_de_thi, nhom_hoc_phan WHERE ma_de_thi = $ma_de_thi AND giao_de_thi.ma_nhom_hp = nhom_hoc_phan.ma_nhom_hp";
            $result_giao_de_thi = mysqli_query($this->con, $sql_giao_de_thi);
            $de_thi['nhom_hoc_phan'] = array();
            while ($row = mysqli_fetch_assoc($result_giao_de_thi)) {
                $de_thi['nhom_hoc_phan'][] = $row;
            }
        }
        return $de_thi;
    }

    // Lấy đề thi của nhóm học phần
    public function getListTestGroup($ma_nhom_hp)
    {
        $sql = "SELECT de_thi.ma_de_thi, de_thi.ten_de_thi, de_thi.thoi_gian_bat_dau, de_thi.thoi_gian_ket_thuc
        FROM giao_de_thi, de_thi
        WHERE ma_nhom_hp = '$ma_nhom_hp' AND trang_thai = 1 AND giao_de_thi.ma_de_thi = de_thi.ma_de_thi ORDER BY de_thi.ma_de_thi DESC";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $row['thoi_gian_bat_dau'] = date_format(date_create($row['thoi_gian_bat_dau']), "H:i d/m/Y");
            $row['thoi_gian_ket_thuc'] = date_format(date_create($row['thoi_gian_ket_thuc']), "H:i d/m/Y");
            $rows[] = $row;
        }
        return $rows;
    }

    // Lấy câu hỏi của đề thi
    public function getQuestionOfTest($ma_de_thi)
    {
        $sql_de_thi = "select * from de_thi where ma_de_thi = '$ma_de_thi'";
        $data_de_thi = mysqli_fetch_assoc(mysqli_query($this->con, $sql_de_thi));
        $question = array();
        if ($data_de_thi['loai_de'] == 0) {
            $question = $this->getQuestionOfTestManual($ma_de_thi);
        } else {
            $question = $this->getQuestionTestAuto($ma_de_thi);
        }
        $ma_kq = $this->getMaDe($ma_de_thi, $_SESSION['user_id']);
        foreach ($question as $data) {
            $ma_cau_hoi = $data['ma_cau_hoi'];
            $sql = "INSERT INTO `chi_tiet_ket_qua`(`ma_kq`, `ma_cau_hoi`) VALUES ('$ma_kq','$ma_cau_hoi')";
            $question = mysqli_query($this->con, $sql);
        }

        return $question;
    }

    public function getQuestionByUser($ma_de_thi, $user)
    {
        $sql_ket_qua = "SELECT * FROM ket_qua_thi where ma_de_thi = '$ma_de_thi' and ma_nguoi_dung = '$user'";
        $result_ket_qua = mysqli_query($this->con, $sql_ket_qua);
        $data_ket_qua = mysqli_fetch_assoc($result_ket_qua);
        $ket_qua_thi = $data_ket_qua['ma_kq'];
        $sql_question = "SELECT * FROM chi_tiet_ket_qua ctkq JOIN cau_hoi ch on ctkq.ma_cau_hoi = ch.ma_cau_hoi WHERE ma_kq = '$ket_qua_thi'";
        $data_question = mysqli_query($this->con, $sql_question);
        $ctlmodel = new AnswerModel();
        $sql_de_thi = "SELECT * FROM de_thi where ma_de_thi='$ma_de_thi'";
        $result_de_thi = mysqli_query($this->con, query: $sql_de_thi);
        $data_de_thi = mysqli_fetch_assoc($result_de_thi);
        $dao_dap_an = $data_de_thi['dao_dap_an'];
        $rows = array();
        foreach ($data_question as $row) {
            if ($dao_dap_an == 1) {
                $arrDapAn = $ctlmodel->getAllWithoutAnswer($row['ma_cau_hoi']);
                shuffle($arrDapAn);
                $row['cau_tra_loi'] = $arrDapAn;
            } else {
                $row['cau_tra_loi'] = $ctlmodel->getAllWithoutAnswer($row['ma_cau_hoi']);
            }
            $rows[] = $row;
        }
        $dao_cau_hoi = $data_de_thi['dao_cau_hoi'];
        if ($dao_cau_hoi == 1) {
            shuffle($rows);
        }
        return $rows;
    }

    public function getMaDe($ma_de_thi, $user)
    {
        $sql = "SELECT * FROM `ket_qua_thi` WHERE ma_de_thi = '$ma_de_thi' and ma_nguoi_dung = '$user'";
        $result = mysqli_query($this->con, $sql);
        $data = mysqli_fetch_assoc($result);
        return $data['ma_kq'];
    }


    public function getQuestionTestAuto($ma_de_thi)
    {
        $sql_de_thi = "select * from de_thi where ma_de_thi = '$ma_de_thi'";
        $data_de_thi = mysqli_fetch_assoc(mysqli_query($this->con, $sql_de_thi));
        $so_cau_de = $data_de_thi['so_cau_de'];
        $so_cau_tb = $data_de_thi['so_cau_tb'];
        $so_cau_kho = $data_de_thi['so_cau_kho'];
        $sql_cd = "select ch.ma_cau_hoi,ch.noi_dung_ch,ch.do_kho from de_thi_tu_dong dttd join cau_hoi ch on dttd.ma_chuong=ch.ma_chuong where ch.do_kho = 1 and dttd.ma_de_thi = '$ma_de_thi' order by rand() limit $so_cau_de";
        $sql_ctb = "select ch.ma_cau_hoi,ch.noi_dung_ch,ch.do_kho from de_thi_tu_dong dttd join cau_hoi ch on dttd.ma_chuong=ch.ma_chuong where ch.do_kho = 2 and dttd.ma_de_thi = '$ma_de_thi' order by rand() limit $so_cau_tb";
        $sql_ck = "select ch.ma_cau_hoi,ch.noi_dung_ch,ch.do_kho from de_thi_tu_dong dttd join cau_hoi ch on dttd.ma_chuong=ch.ma_chuong where ch.do_kho = 3 and dttd.ma_de_thi = '$ma_de_thi' order by rand() limit $so_cau_kho";
        $result_cd = mysqli_query($this->con, $sql_cd);
        $result_tb = mysqli_query($this->con, $sql_ctb);
        $result_ck = mysqli_query($this->con, $sql_ck);
        $result = array();
        while ($row = mysqli_fetch_assoc($result_cd)) {
            $result[] = $row;
        }
        while ($row = mysqli_fetch_assoc($result_tb)) {
            $result[] = $row;
        }
        while ($row = mysqli_fetch_assoc($result_ck)) {
            $result[] = $row;
        }
        shuffle($result);
        $rows = array();

        $ctlmodel = new AnswerModel();

        foreach ($result as $row) {
            $row['cau_tra_loi'] = $ctlmodel->getAllWithoutAnswer($row['ma_cau_hoi']);
            $rows[] = $row;
        }
        return $rows;
    }

    public function getNameGroup($ma_nhom_hp)
    {
        $sql = "SELECT * FROM `nhom_hoc_phan` WHERE ma_nhom_hp=$ma_nhom_hp";
        $result = mysqli_query($this->con, $sql);
        $nameGroup = mysqli_fetch_assoc($result)['ten_nhom_hp'];
        return $nameGroup;
    }

    // Tạo đề thủ công
    public function getQuestionOfTestManual($ma_de_thi)
    {
        $sql = "SELECT CTDT.ma_cau_hoi, noi_dung_ch, do_kho, thu_tu FROM de_thi_thu_cong CTDT, cau_hoi CH WHERE CTDT.ma_cau_hoi = CH.ma_cau_hoi AND CTDT.ma_de_thi = $ma_de_thi ORDER BY thu_tu ASC";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        $ctlmodel = new AnswerModel();
        while ($row = mysqli_fetch_assoc($result)) {
            $row['cau_tra_loi'] = $ctlmodel->getAllWithoutAnswer($row['ma_cau_hoi']);
            $rows[] = $row;
        }
        return $rows;
    }

    // Lấy chi tiết đề thi của sinh viên
    public function getResultDetail($ma_kq)
    {
        $sql = "SELECT cau_hoi.ma_cau_hoi,cau_hoi.noi_dung_ch,cau_hoi.do_kho,chi_tiet_ket_qua.dap_an_chon FROM chi_tiet_ket_qua, cau_hoi WHERE ma_kq= '$ma_kq' AND chi_tiet_ket_qua.ma_cau_hoi = cau_hoi.ma_cau_hoi";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        $ctlmodel = new AnswerModel();
        while ($row = mysqli_fetch_assoc($result)) {
            $row['cau_tra_loi'] = $ctlmodel->getAll($row['ma_cau_hoi']);
            $rows[] = $row;
        }
        return $rows;
    }

    // Lấy thời gian kết thúc đề thi
    public function getTimeTest($de_thi, $nguoi_dung)
    {
        $sql = "Select * from ket_qua_thi where ma_de_thi = '$de_thi' and ma_nguoi_dung = '$nguoi_dung'";
        $sql_de_thi = "select * from de_thi where ma_de_thi = '$de_thi'";
        $result_de_thi = mysqli_query($this->con, $sql_de_thi);
        $result = mysqli_query($this->con, $sql);
        if ($result) {
            $data = mysqli_fetch_assoc($result);
            $data_de_thi = mysqli_fetch_assoc($result_de_thi);
            date_default_timezone_set('Asia/Ho_Chi_Minh');
            $thoi_gian_ket_thuc = date("Y-m-d H:i:s", strtotime($data['thoi_gian_vao_thi']) + ($data_de_thi['thoi_gian_thi'] * 60));
            return $thoi_gian_ket_thuc;
        }
        return false;
    }

    public function getTimeEndTest($de_thi)
    {
        $sql_de_thi = "select * from de_thi where ma_de_thi = '$de_thi'";
        $result_de_thi = mysqli_query($this->con, $sql_de_thi);
        $data_de_thi = mysqli_fetch_assoc($result_de_thi);
        $thoi_gian_ket_thuc = date("Y-m-d H:i:s", strtotime($data_de_thi['thoi_gian_ket_thuc']));
        return $thoi_gian_ket_thuc;
    }

    public function getGroupsTakeTests($tests)
    {
        $string = implode(', ', $tests);
        $sql = "SELECT GDT.*, ten_nhom_hp, nam_hoc, hoc_ky FROM giao_de_thi GDT, nhom_hoc_phan N WHERE GDT.ma_nhom_hp = N.ma_nhom_hp AND ma_de_thi IN ($string)";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function checkStudentAllowed($ma_nguoi_dung, $ma_de_thi)
    {
        $valid = true;
        $sql = "SELECT *
        FROM giao_de_thi, chi_tiet_nhom_hoc_phan
        WHERE giao_de_thi.ma_de_thi = '$ma_de_thi' AND giao_de_thi.ma_nhom_hp = chi_tiet_nhom_hoc_phan.ma_nhom_hp AND chi_tiet_nhom_hoc_phan.ma_nguoi_dung = '$ma_nguoi_dung'";
        $result = mysqli_query($this->con, $sql);
        if (!mysqli_fetch_assoc($result)) $valid = false;
        return $valid;
    }

    public function getQuery($filter, $input, $args)
    {
        $query = "";
        if (isset($args["custom"]["function"])) {
            $func = $args["custom"]["function"];
            switch ($func) {
                case "getUserTestSchedule":
                    // Lấy danh sách lịch thi đã được giao của người dùng
                    $query = "SELECT T1.*, diem_thi FROM (SELECT DT.ma_de_thi, ten_de_thi, thoi_gian_bat_dau, thoi_gian_ket_thuc, CTN.ma_nhom_hp, ten_nhom_hp, ten_hoc_phan, nam_hoc, hoc_ky FROM chi_tiet_nhom_hoc_phan CTN, giao_de_thi GDT, de_thi DT, hoc_phan MH, nhom_hoc_phan N WHERE N.trang_thai != 0 AND N.ma_nhom_hp = CTN.ma_nhom_hp AND CTN.ma_nhom_hp = GDT.ma_nhom_hp AND DT.ma_de_thi = GDT.ma_de_thi AND MH.ma_hoc_phan = DT.hoc_phan_thi AND DT.trang_thai = 1 AND ma_nguoi_dung = '" . $args['ma_nguoi_dung'] . "') T1 LEFT JOIN (SELECT DISTINCT DT.ma_de_thi, diem_thi FROM chi_tiet_nhom_hoc_phan CTN, giao_de_thi GDT, de_thi DT, hoc_phan MH, nhom_hoc_phan N, ket_qua_thi KQ WHERE N.ma_nhom_hp = CTN.ma_nhom_hp AND CTN.ma_nhom_hp = GDT.ma_nhom_hp AND DT.ma_de_thi = GDT.ma_de_thi AND MH.ma_hoc_phan = DT.hoc_phan_thi AND KQ.ma_de_thi = DT.ma_de_thi AND DT.trang_thai = 1 AND KQ.ma_nguoi_dung = '" . $args['ma_nguoi_dung'] . "') T2 ON T1.ma_de_thi = T2.ma_de_thi WHERE 1";
                    if (isset($filter)) {
                        switch ($filter) {
                            case "0";
                                $query .= " AND CURRENT_TIMESTAMP() BETWEEN thoi_gian_bat_dau AND thoi_gian_ket_thuc AND diem_thi IS NULL";
                                break;
                            case "1";
                                $query .= " AND CURRENT_TIMESTAMP() > thoi_gian_ket_thuc AND diem_thi IS NULL";
                                break;
                            case "2";
                                $query .= " AND CURRENT_TIMESTAMP() < thoi_gian_bat_dau";
                                break;
                            case "3";
                                $query .= " AND diem_thi IS NOT NULL";
                                break;
                            default:
                        }
                    }
                    if ($input) {
                        $query .= " AND (ten_de_thi LIKE N'%$input%' OR ten_hoc_phan LIKE N'%$input%' OR ten_nhom_hp LIKE N'$input%')";
                    }
                    $query .= " ORDER BY ma_de_thi DESC";
                    break;
                case "getAllCreatedTest":
                    // Lấy danh sách các đề thi đã tạo của giảng viên
                    $query = "SELECT DT.ma_de_thi, ten_de_thi, ten_hoc_phan, thoi_gian_bat_dau, thoi_gian_ket_thuc, GROUP_CONCAT(N.ten_nhom_hp SEPARATOR ', ') AS nhom_hoc_phan, nam_hoc, hoc_ky FROM de_thi DT, hoc_phan MH, giao_de_thi GDT, nhom_hoc_phan N WHERE DT.hoc_phan_thi = MH.ma_hoc_phan AND DT.ma_de_thi = GDT.ma_de_thi AND N.ma_nhom_hp = GDT.ma_nhom_hp AND nguoi_tao = '" . $args['id'] . "' AND DT.trang_thai = 1";
                    if (isset($filter)) {
                        switch ($filter) {
                            case "0";
                                $query .= " AND CURRENT_TIMESTAMP() < thoi_gian_bat_dau";
                                break;
                            case "1";
                                $query .= " AND CURRENT_TIMESTAMP() BETWEEN thoi_gian_bat_dau AND thoi_gian_ket_thuc";
                                break;
                            case "2";
                                $query .= " AND CURRENT_TIMESTAMP() > thoi_gian_ket_thuc";
                                break;
                            default:
                        }
                    }
                    if ($input) {
                        $query .= " AND (ten_de_thi LIKE N'%$input%' OR ten_hoc_phan LIKE N'%$input%' OR ten_nhom_hp LIKE N'$input%')";
                    }
                    $query .= " GROUP BY DT.ma_de_thi ORDER BY DT.ma_de_thi DESC";
                    break;
                case "getQuestionsForTest":
                    $query = "SELECT cau_hoi.*, noi_dung_ch AS noi_dung_chplaintext FROM cau_hoi,phan_cong WHERE cau_hoi.ma_hoc_phan = phan_cong.ma_hoc_phan AND trang_thai = 1 AND phan_cong.ma_nguoi_dung = " . $args['id'] . " AND cau_hoi.ma_hoc_phan = " . $args['ma_hoc_phan'];
                    if (isset($filter['ma_chuong'])) {
                        $query .= " AND ma_chuong = " . $filter['ma_chuong'];
                    }
                    if (isset($filter['do_kho'])) {
                        $query .= " AND do_kho = " . $filter['do_kho'];
                    }
                    if ($input) {
                        $input_entity_encode = htmlentities($input);
                        $query .= " AND (noi_dung_ch LIKE N'%" . $input . "%' OR noi_dung_ch LIKE N'%" . $input_entity_encode . "%')";
                    }
                    break;
                default:
            }
        }
        return $query;
    }

    public function getTestsGroupWithUserResult($ma_nhom_hp, $ma_nguoi_dung)
    {
        $sql = "SELECT T1.*, diem_thi FROM (SELECT DT.ma_de_thi, ten_de_thi, thoi_gian_bat_dau, thoi_gian_ket_thuc FROM de_thi DT, giao_de_thi GDT WHERE DT.ma_de_thi = GDT.ma_de_thi AND DT.trang_thai = 1 AND ma_nhom_hp = $ma_nhom_hp) T1 LEFT JOIN (SELECT KQ.ma_de_thi, diem_thi FROM ket_qua_thi KQ, giao_de_thi GDT WHERE KQ.ma_de_thi = GDT.ma_de_thi AND ma_nguoi_dung = '$ma_nguoi_dung' AND GDT.ma_nhom_hp = $ma_nhom_hp) T2 ON T1.ma_de_thi = T2.ma_de_thi ORDER BY ma_de_thi DESC";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }
}
