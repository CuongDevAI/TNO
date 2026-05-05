<?php
class ResultTestModel extends DbCore
{
    public function start($ma_de_thi, $ma_nguoi_dung)
    {
        $valid = true;
        $sql = "INSERT INTO `ket_qua_thi`(`ma_de_thi`, `ma_nguoi_dung`) VALUES ('$ma_de_thi','$ma_nguoi_dung')";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }

    public function updateChangeTab($ma_de_thi, $ma_nguoi_dung)
    {
        $so_lan_chuyen_tab = $this->getChangeTab($ma_de_thi, $ma_nguoi_dung)['so_lan_chuyen_tab'];
        $sql = "UPDATE `ket_qua_thi` SET `so_lan_chuyen_tab`='$so_lan_chuyen_tab' WHERE `ma_de_thi`='$ma_de_thi' AND `ma_nguoi_dung`='$ma_nguoi_dung'";
        $valid = true;
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }

    public function getChangeTab($ma_de_thi, $ma_nguoi_dung)
    {
        $sql = "SELECT `so_lan_chuyen_tab` FROM `ket_qua_thi` WHERE `ma_de_thi`='$ma_de_thi' AND `ma_nguoi_dung`='$ma_nguoi_dung'";
        $result = mysqli_query($this->con, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function getMaKQ($ma_de_thi, $ma_nguoi_dung)
    {
        $sql = "SELECT * FROM `ket_qua_thi` WHERE `ma_de_thi` = '$ma_de_thi' AND `ma_nguoi_dung` = '$ma_nguoi_dung'";
        $result = mysqli_query($this->con, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function so_cau_dung($listCauTraLoi)
    {
        $so_cau_dung = 0;
        foreach ($listCauTraLoi as $tl) {
            $ma_cau_hoi = $tl['ma_cau_hoi'];
            $cau_tra_loi = $tl['cau_tra_loi'];
            $sql = "SELECT * FROM cau_tra_loi ctl WHERE ctl.ma_cau_hoi = '$ma_cau_hoi' AND ctl.ma_cau_tl = '$cau_tra_loi' AND ctl.la_dap_an = 1";
            $result = mysqli_query($this->con, $sql);
            if (mysqli_num_rows($result) > 0) $so_cau_dung++;
        }
        return $so_cau_dung;
    }

    public function submit($ma_de_thi, $nguoi_dung, $listCauTraLoi, $thoi_gian_thi)
    {
        $sql_ket_qua_thi = "SELECT * FROM ket_qua_thi WHERE ma_de_thi = '$ma_de_thi' AND ma_nguoi_dung = '$nguoi_dung'";
        $result_ket_qua_thi = mysqli_query($this->con, $sql_ket_qua_thi);
        $data = mysqli_fetch_assoc($result_ket_qua_thi);
        $thoi_gian_vao_lam = strtotime($data['thoi_gian_vao_thi']);
        $thoi_gian_lam_bai = strtotime($thoi_gian_thi) - $thoi_gian_vao_lam;
        $valid = true;
        $so_cau_dung = $this->so_cau_dung($listCauTraLoi);
        $so_cau = count($listCauTraLoi);
        $diem = round((10 / $so_cau * $so_cau_dung), 2);
        $sql = "UPDATE `ket_qua_thi` SET `diem_thi`='$diem',`thoi_gian_lam_bai`='$thoi_gian_lam_bai',`so_cau_dung`='$so_cau_dung' WHERE ma_nguoi_dung = '$nguoi_dung' and ma_de_thi = '$ma_de_thi'";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        $ma_kq = $data['ma_kq'];
        foreach ($listCauTraLoi as $ct) {
            $ma_cau_hoi = $ct['ma_cau_hoi'];
            $cau_tra_loi = $ct['cau_tra_loi'];
            $sql = "UPDATE `chi_tiet_ket_qua` SET `dap_an_chon`='$cau_tra_loi' WHERE `ma_kq`='$ma_kq' AND `ma_cau_hoi`='$ma_cau_hoi'";
            $insertCt = mysqli_query($this->con, $sql);
            if (!$insertCt) $valid = false;
        }
        return $valid;
    }

    public function tookTheExam($ma_de_thi)
    {
        $sql = "select * from ket_qua_thi kq join nguoi_dung nd on kq.ma_nguoi_dung = nd.id where kq.ma_de_thi = '$ma_de_thi'";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getExamineeByGroup($ma_de_thi, $ma_nhom_hp)
    {
        $sql = "SELECT KQ.*, email, ho_ten, avatar FROM ket_qua_thi KQ, nguoi_dung ND, chi_tiet_nhom_hoc_phan CTN WHERE KQ.ma_nguoi_dung = ND.id AND CTN.ma_nguoi_dung = ND.id AND KQ.ma_de_thi = $ma_de_thi AND CTN.ma_nhom_hp = $ma_nhom_hp";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    // Lấy ra điểm tất cả đề thi của nhóm học phần để xuất file Excel
    public function getMarkOfAllTest($ma_nhom_hp)
    {
        // Lấy danh sách đề thi
        $sql_giao_de_thi = "SELECT de_thi.ma_de_thi,ten_de_thi FROM giao_de_thi,de_thi WHERE ma_nhom_hp = $ma_nhom_hp AND giao_de_thi.ma_de_thi = de_thi.ma_de_thi";
        $result_giao_de_thi = mysqli_query($this->con, $sql_giao_de_thi);
        $arr_de_thi = array();
        while ($row = mysqli_fetch_assoc($result_giao_de_thi)) {
            $arr_de_thi[] = $row;
        }

        // Lấy danh sách sinh viên
        $sql_sinhvien = "SELECT id,ho_ten FROM nguoi_dung, chi_tiet_nhom_hoc_phan WHERE nguoi_dung.id = chi_tiet_nhom_hoc_phan.ma_nguoi_dung AND chi_tiet_nhom_hoc_phan.ma_nhom_hp = $ma_nhom_hp";
        $result_sinhvien = mysqli_query($this->con, $sql_sinhvien);
        $arr_sinhvien = array();
        while ($row = mysqli_fetch_assoc($result_sinhvien)) {
            $arr_sinhvien[] = $row;
        }

        // Lấy bảng điểm
        $arr_ket_qua_thi = array();
        foreach ($arr_de_thi as $de_thi) {
            $arr_ket_qua_thi[$de_thi['ma_de_thi']] = $this->getMarkOfOneTest($ma_nhom_hp, $de_thi['ma_de_thi']);
        }

        // Xử lý header 
        $header = array("Mã sinh viên", "Tên sinh viên");
        foreach ($arr_de_thi as $de_thi) $header[] = $de_thi['ten_de_thi'];

        // Xử lý mảng
        $arr_result = array($header);
        for ($i = 0; $i < count($arr_sinhvien); $i++) {
            $row = array($arr_sinhvien[$i]['id'], $arr_sinhvien[$i]['ho_ten']);
            for ($j = 0; $j < count($arr_de_thi); $j++) {
                array_push($row, $arr_ket_qua_thi[$arr_de_thi[$j]['ma_de_thi']][$i]['diem_thi']);
            }
            $arr_result[] = $row;
        }

        return $arr_result;
    }

    public function getMarkOfOneTest($ma_nhom_hp, $ma_de_thi)
    {
        $sql = "SELECT DISTINCT giao_de_thi.ma_de_thi,chi_tiet_nhom_hoc_phan.ma_nguoi_dung,ket_qua_thi.diem_thi
        FROM giao_de_thi, chi_tiet_nhom_hoc_phan LEFT JOIN ket_qua_thi ON chi_tiet_nhom_hoc_phan.ma_nguoi_dung = ket_qua_thi.ma_nguoi_dung AND ket_qua_thi.ma_de_thi = $ma_de_thi 
        WHERE giao_de_thi.ma_nhom_hp = chi_tiet_nhom_hoc_phan.ma_nhom_hp AND giao_de_thi.ma_nhom_hp = $ma_nhom_hp AND giao_de_thi.ma_de_thi = $ma_de_thi";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    // Lấy thông tin đề thi, kết quả của sinh viên để xuất file PDF
    public function getInfoPrintPdf($ma_kq)
    {
        $sql = "SELECT DISTINCT ket_qua_thi.ma_de_thi, ten_de_thi, ten_hoc_phan, ma_hoc_phan, thoi_gian_thi, ma_nguoi_dung, ho_ten, so_cau_dung,(so_cau_de + so_cau_tb + so_cau_kho) AS tong_so_cau_hoi , diem_thi
        FROM chi_tiet_ket_qua, ket_qua_thi, de_thi, hoc_phan, nguoi_dung
        WHERE chi_tiet_ket_qua.ma_kq = '$ma_kq' AND chi_tiet_ket_qua.ma_kq = ket_qua_thi.ma_kq AND ket_qua_thi.ma_nguoi_dung = nguoi_dung.id AND ket_qua_thi.ma_de_thi = de_thi.ma_de_thi AND de_thi.hoc_phan_thi = hoc_phan.ma_hoc_phan";
        $result = mysqli_query($this->con, $sql);
        return mysqli_fetch_assoc($result);
    }

    // Lấy điểm để thống kê 
    public function getStatictical($ma_de_thi, $ma_nhom_hp)
    {
        $nhomm = $ma_nhom_hp != 0 ? "AND chi_tiet_nhom_hoc_phan.ma_nhom_hp = $ma_nhom_hp" : "";
        $sql = "SELECT chi_tiet_nhom_hoc_phan.ma_nguoi_dung, ket_qua_thi.ma_nguoi_dung AS mand_kq, ma_kq, ket_qua_thi.ma_de_thi, diem_thi
        FROM chi_tiet_nhom_hoc_phan
        JOIN giao_de_thi ON chi_tiet_nhom_hoc_phan.ma_nhom_hp = giao_de_thi.ma_nhom_hp
        LEFT JOIN ket_qua_thi ON ket_qua_thi.ma_nguoi_dung = chi_tiet_nhom_hoc_phan.ma_nguoi_dung AND ket_qua_thi.ma_de_thi = '$ma_de_thi'
        WHERE giao_de_thi.ma_de_thi = '$ma_de_thi' $nhomm";
        $result = mysqli_query($this->con, $sql);
        $diem_thi = array_fill(0, 10, 0);
        $tong_diem = 0;
        $so_luong = 0;
        $max = 0;
        $chua_nop = 0;
        $khong_thi = 0;
        while ($row = mysqli_fetch_assoc($result)) {
            if ($row['diem_thi'] != null) {
                $tong_diem += $row['diem_thi'];
                $so_luong++;
                $index = ceil($row['diem_thi']) > 0 ? ceil($row['diem_thi']) - 1 : 0;
                $diem_thi[$index]++;
                if ($row['diem_thi'] > $max) $max = $row['diem_thi'];
            } else {
                if ($row['mand_kq'] != null) $chua_nop++;
                else $khong_thi++;
            }
        }
        $rs = array(
            "diem_trung_binh" => $so_luong != 0 ? round($tong_diem / $so_luong, 2) : 0,
            "da_nop_bai" => $so_luong,
            "chua_nop_bai" => $chua_nop,
            "khong_thi" => $khong_thi,
            "diem_cao_nhat" => $max,
            "thong_ke_diem" => $diem_thi
        );
        return $rs;
    }

    public function getQueryAddColumnFirstname($original_query, $filter, $input, $args, $order)
    {
        $from_index = strpos($original_query, "FROM");
        $select_string = substr($original_query, 0, $from_index) . ", SUBSTRING_INDEX(ho_ten, ' ', -1) AS firstname";
        $from_string = substr($original_query, $from_index);
        $query = "$select_string $from_string";
        return $query;
    }

    public function getListAbsentFromTest($filter, $input, $args)
    {
        if (is_array($args['ma_nhom_hp'])) {
            $listGroup = implode(", ", $args['ma_nhom_hp']);
        } else {
            $listGroup = $args['ma_nhom_hp'];
        }
        $query = "SELECT KQ.ma_kq, KQ.ma_de_thi, CTN.ma_nguoi_dung, KQ.diem_thi, 
             KQ.thoi_gian_vao_thi, KQ.thoi_gian_lam_bai, KQ.so_cau_dung, 
             KQ.so_lan_chuyen_tab, KQ.so_lan_thoat, email, ho_ten, avatar 
             FROM chi_tiet_nhom_hoc_phan CTN 
             JOIN nguoi_dung ND ON ND.id = CTN.ma_nguoi_dung 
             LEFT JOIN ket_qua_thi KQ ON CTN.ma_nguoi_dung = KQ.ma_nguoi_dung 
             AND KQ.ma_de_thi = " . $args['ma_de_thi'] . " 
             WHERE KQ.ma_de_thi IS NULL AND CTN.ma_nhom_hp IN ($listGroup)";
        return $query;
    }

    public function getQueryAll($filter, $input, $args)
    {
        $absent_query = $this->getListAbsentFromTest($filter, $input, $args);
        $query = "SELECT DISTINCT KQ.ma_kq, KQ.ma_de_thi, KQ.ma_nguoi_dung, KQ.diem_thi, 
             KQ.thoi_gian_vao_thi, KQ.thoi_gian_lam_bai, KQ.so_cau_dung, 
             KQ.so_lan_chuyen_tab, KQ.so_lan_thoat, email, ho_ten, avatar 
             FROM ket_qua_thi KQ, nguoi_dung ND, chi_tiet_nhom_hoc_phan CTN 
             WHERE KQ.ma_nguoi_dung = ND.id AND CTN.ma_nguoi_dung = ND.id 
             AND KQ.ma_de_thi = " . $args['ma_de_thi'];
        if (is_array($args['ma_nhom_hp'])) {
            $list = implode(", ", $args['ma_nhom_hp']);
            $query .= " AND CTN.ma_nhom_hp IN ($list)";
        } else {
            $query .= " AND CTN.ma_nhom_hp = " . $args['ma_nhom_hp'];
        }
        $present_query = $query;
        $query = "($present_query) UNION ($absent_query)";

        $order_by = "ORDER BY ma_nguoi_dung ASC";
        if (isset($args["custom"]["function"])) {
            $function = $args["custom"]["function"];
            switch ($function) {
                case "sort":
                    $column = $args["custom"]["column"];
                    $order = $args["custom"]["order"];
                    switch ($column) {
                        case "ma_nguoi_dung":
                        case "diem_thi":
                        case "thoi_gian_vao_thi":
                        case "thoi_gian_lam_bai":
                        case "so_lan_chuyen_tab":
                        case "so_lan_thoat":
                            $order_by = "ORDER BY $column $order";
                            break;
                        case "ho_ten":
                            $present_query = $this->getQueryAddColumnFirstname($present_query, $filter, $input, $args, $order);
                            $absent_query = $this->getQueryAddColumnFirstname($absent_query, $filter, $input, $args, $order);
                            $query = "($present_query) UNION ($absent_query)";
                            $order_by = "ORDER BY firstname $order";
                            break;
                        default:
                    }
                    break;
                default:
            }
        }
        if ($input) {
            $query = "SELECT * FROM ($query) AS combined_results 
                 WHERE (ho_ten LIKE N'%" . $input . "%' OR ma_nguoi_dung LIKE '%" . $input . "%')";
        }
        $query .= " $order_by";
        return $query;
    }
    // Tìm kiếm & phân trang & sắp xếp
    public function getQuery($filter, $input, $args)
    {
        if ($filter == "all") {
            return $this->getQueryAll($filter, $input, $args);
        }
        if ($filter == "absent") {
            $query = $this->getListAbsentFromTest($filter, $input, $args);
        } else {
            $query = "SELECT DISTINCT KQ.*, email, ho_ten, avatar FROM ket_qua_thi KQ, nguoi_dung ND, chi_tiet_nhom_hoc_phan CTN WHERE KQ.ma_nguoi_dung = ND.id AND CTN.ma_nguoi_dung = ND.id AND KQ.ma_de_thi = " . $args['ma_de_thi'];
            switch ($filter) {
                case "present":
                    $query .= " AND diem_thi IS NOT NULL";
                    break;
                case "interrupted":
                    $query .= " AND ISNULL(diem_thi)";
                    break;
                default:
            }
            if (is_array($args['ma_nhom_hp'])) {
                $list = implode(", ", $args['ma_nhom_hp']);
                $query .= " AND CTN.ma_nhom_hp IN ($list)";
            } else {
                $query .= " AND CTN.ma_nhom_hp = " . $args['ma_nhom_hp'];
            }
        }
        if ($input) {
            $query .= " AND (ho_ten LIKE N'%$" . $input . "%' OR CTN.ma_nguoi_dung LIKE '%" . $input . "%')";
        }
        if (isset($args["custom"]["function"])) {
            $function = $args["custom"]["function"];
            switch ($function) {
                case "sort":
                    $column = $args["custom"]["column"];
                    $order = $args["custom"]["order"];
                    switch ($column) {
                        case "ma_nguoi_dung":
                        case "diem_thi":
                        case "thoi_gian_vao_thi":
                        case "thoi_gian_lam_bai":
                        case "so_lan_chuyen_tab":
                            $query .= " ORDER BY $column $order";
                            break;
                        case "ho_ten":
                            $query = $this->getQueryAddColumnFirstname($query, $filter, $input, $args, $order);
                            $query .= " ORDER BY firstname $order";
                            break;
                        default:
                    }
                    break;
                default:
            }
        } else {
            $query .= " ORDER BY ma_nguoi_dung ASC";
        }
        return $query;
    }

    public function getTestScoreGroup($ma_de_thi, $ma_nhom_hp)
    {
        $sql = "SELECT ds.ma_nguoi_dung,ds.ho_ten,kqt.diem_thi,kqt.thoi_gian_vao_thi,kqt.thoi_gian_lam_bai,kqt.so_cau_dung,kqt.so_lan_chuyen_tab FROM (SELECT ctn.ma_nguoi_dung,nd.ho_ten FROM chi_tiet_nhom_hoc_phan ctn JOIN nguoi_dung nd ON ctn.ma_nguoi_dung=nd.id WHERE ctn.ma_nhom_hp=$ma_nhom_hp) ds LEFT JOIN 
        (SELECT kq.ma_nguoi_dung,kq.diem_thi,kq.thoi_gian_vao_thi,kq.thoi_gian_lam_bai,kq.so_cau_dung,kq.so_lan_chuyen_tab FROM ket_qua_thi kq JOIN giao_de_thi gdt ON kq.ma_de_thi=gdt.ma_de_thi WHERE gdt.ma_de_thi=$ma_de_thi AND gdt.ma_nhom_hp=$ma_nhom_hp) kqt ON ds.ma_nguoi_dung=kqt.ma_nguoi_dung";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getTestAll($ma_de_thi, $ds)
    {
        $list = implode(", ", $ds);
        $sql = "(SELECT KQ.ma_kq, KQ.ma_de_thi, CTN.ma_nguoi_dung, KQ.diem_thi, 
             KQ.thoi_gian_vao_thi, KQ.thoi_gian_lam_bai, KQ.so_cau_dung, 
             KQ.so_lan_chuyen_tab, KQ.so_lan_thoat, email, ho_ten, avatar 
             FROM chi_tiet_nhom_hoc_phan CTN 
             JOIN nguoi_dung ND ON ND.id = CTN.ma_nguoi_dung 
             LEFT JOIN ket_qua_thi KQ ON CTN.ma_nguoi_dung = KQ.ma_nguoi_dung 
             AND KQ.ma_de_thi = $ma_de_thi 
             WHERE KQ.ma_de_thi IS NULL AND CTN.ma_nhom_hp IN ($list))
            UNION
            (SELECT KQ.ma_kq, KQ.ma_de_thi, KQ.ma_nguoi_dung, KQ.diem_thi, 
             KQ.thoi_gian_vao_thi, KQ.thoi_gian_lam_bai, KQ.so_cau_dung, 
             KQ.so_lan_chuyen_tab, KQ.so_lan_thoat, email, ho_ten, avatar 
             FROM ket_qua_thi KQ, nguoi_dung ND, chi_tiet_nhom_hoc_phan CTN 
             WHERE KQ.ma_nguoi_dung = ND.id AND CTN.ma_nguoi_dung = ND.id 
             AND KQ.ma_de_thi = $ma_de_thi AND CTN.ma_nhom_hp IN ($list))
            ORDER BY ma_nguoi_dung ASC";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function chuyentab($ma_de_thi, $id)
    {
        $sql_de_thi = "SELECT * FROM ket_qua_thi WHERE ma_de_thi='$ma_de_thi' AND ma_nguoi_dung='$id'";
        $result = mysqli_query($this->con, $sql_de_thi);
        $data_de_thi = mysqli_fetch_assoc($result);
        $solan = $data_de_thi['so_lan_chuyen_tab'];
        $solan++;
        $sql_update = "UPDATE ket_qua_thi SET so_lan_chuyen_tab = '$solan' WHERE ma_de_thi='$ma_de_thi' AND ma_nguoi_dung='$id'";
        $result_update = mysqli_query($this->con, $sql_update);
        $sql_check = "SELECT * FROM de_thi where ma_de_thi = '$ma_de_thi'";
        $result_check = mysqli_query($this->con, $sql_check);
        $data_check = mysqli_fetch_assoc($result_check);
        return $data_check['nop_bai_chuyen_tab'];
    }

    public function slThoat($ma_de_thi, $id)
    {
        $sql_de_thi = "SELECT * FROM ket_qua_thi WHERE ma_de_thi='$ma_de_thi' AND ma_nguoi_dung='$id'";
        $result = mysqli_query($this->con, $sql_de_thi);
        $data_de_thi = mysqli_fetch_assoc($result);

        // Kiểm tra nếu dữ liệu tồn tại
        if ($data_de_thi) {
            $solan = $data_de_thi['so_lan_thoat'];
            $solan++;
            $sql_update = "UPDATE ket_qua_thi SET so_lan_thoat = '$solan' WHERE ma_de_thi='$ma_de_thi' AND ma_nguoi_dung='$id'";
            mysqli_query($this->con, $sql_update);
        }
    }
}
