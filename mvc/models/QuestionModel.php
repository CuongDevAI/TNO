<?php
class QuestionModel extends DbCore
{
    public function create($noi_dung_ch, $do_kho, $ma_hoc_phan, $ma_chuong, $nguoi_tao)
    {
        $sql = "INSERT INTO `cau_hoi`(`noi_dung_ch`, `do_kho`, `ma_hoc_phan`, `ma_chuong`, `nguoi_tao`) VALUES ('$noi_dung_ch','$do_kho','$ma_hoc_phan','$ma_chuong','$nguoi_tao')";
        $result = mysqli_query($this->con, $sql);
        return $this->con;
    }

    public function update($ma_cau_hoi, $noi_dung_ch, $do_kho, $ma_hoc_phan, $ma_chuong, $nguoi_tao)
    {
        $valid = true;
        $sql = "UPDATE `cau_hoi` SET `noi_dung_ch`='$noi_dung_ch',`do_kho`='$do_kho',`ma_hoc_phan`='$ma_hoc_phan',`ma_chuong`='$ma_chuong',`nguoi_tao`='$nguoi_tao' WHERE `ma_cau_hoi`=$ma_cau_hoi";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }

    public function delete($ma_cau_hoi)
    {
        $valid = true;
        $sql = "UPDATE `cau_hoi` SET `trang_thai`='0' WHERE `ma_cau_hoi`= $ma_cau_hoi";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }

    public function getAll()
    {
        $sql = "SELECT * FROM cau_hoi JOIN hoc_phan on  cau_hoi.ma_hoc_phan = hoc_phan.ma_hoc_phan limit 5";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getById($ma_cau_hoi)
    {
        $sql = "SELECT * FROM `cau_hoi` WHERE `ma_cau_hoi` = $ma_cau_hoi";
        $result = mysqli_query($this->con, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function getAllBySubject($ma_hoc_phan)
    {
        $sql = "SELECT * FROM `cau_hoi` WHERE `ma_hoc_phan` = $ma_hoc_phan";
        $result = mysqli_query($this->con, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function getTotalPage($content, $selected)
    {
        switch ($selected) {
            case "Tất cả":
                $sql = "SELECT * FROM cau_hoi where noi_dung_ch like '%$content%'";
                break;
            case "Môn học":
                $sql = "SELECT * FROM cau_hoi where noi_dung_ch like '%$content%'";
                break;
            case "Mức độ":
                $sql = "SELECT * FROM cau_hoi where noi_dung_ch like '%$content%'";
                break;
        }
        $result = mysqli_query($this->con, $sql);
        $count = mysqli_num_rows($result);
        $data = $count % 5 == 0 ? $count / 5 : floor($count / 5) + 1;
        echo $data;
    }

    public function getQuestionBySubject($ma_hoc_phan, $ma_chuong, $do_kho, $content, $page)
    {
        $limit = 10;
        $offset = ($page - 1) * $limit;
        $sql = "SELECT ma_cau_hoi, noi_dung_ch, do_kho, ma_chuong FROM cau_hoi WHERE ma_hoc_phan = '$ma_hoc_phan'";
        $sql .= $ma_chuong == 0 ? "" : " AND ma_chuong = $ma_chuong";
        $sql .= $do_kho == 0 ? "" : " AND do_kho = $do_kho";
        $sql .= $content == '' ? "" : " AND noi_dung_ch LIKE '%$content%'";
        $sql .= " ORDER BY ma_cau_hoi DESC limit $offset,$limit";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getTotalPageQuestionBySubject($ma_hoc_phan, $ma_chuong, $do_kho, $content)
    {
        $limit = 10;
        $sql = "SELECT ma_cau_hoi, noi_dung_ch, do_kho, ma_chuong FROM cau_hoi WHERE ma_hoc_phan = '$ma_hoc_phan' AND trang_thai='1'";
        $sql .= $ma_chuong == 0 ? "" : " AND ma_chuong = $ma_chuong";
        $sql .= $do_kho == 0 ? "" : " AND do_kho = $do_kho";
        $sql .= $content == '' ? "" : " AND noi_dung_ch LIKE '%$content%'";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return count($rows) / $limit;
    }

    public function getQueryWithInput($filter, $input, $args)
    {
        $input_entity_encode = htmlentities($input);
        $query = "SELECT cau_hoi.ma_cau_hoi, cau_hoi.noi_dung_ch, cau_hoi.do_kho, cau_hoi.ma_hoc_phan AS cau_hoi_ma_hoc_phan, cau_hoi.ma_chuong, cau_hoi.nguoi_tao, cau_hoi.trang_thai, 
                     hoc_phan.ma_hoc_phan AS hoc_phan_ma_hoc_phan, hoc_phan.ten_hoc_phan, hoc_phan.so_tin_chi, hoc_phan.so_tiet_ly_thuyet, hoc_phan.so_tiet_thuc_hanh, hoc_phan.trang_thai AS hoc_phan_trang_thai, 
                     noi_dung_ch AS stripped_noi_dung_ch 
              FROM cau_hoi 
              JOIN hoc_phan ON cau_hoi.ma_hoc_phan = hoc_phan.ma_hoc_phan 
              WHERE (noi_dung_ch LIKE N'%" . $input . "%' OR noi_dung_ch LIKE N'%" . $input_entity_encode . "%') AND cau_hoi.trang_thai='1'";
        if (isset($filter)) {
            if (isset($filter['ma_hoc_phan'])) {
                $query .= " AND hoc_phan.ma_hoc_phan = " . $filter['ma_hoc_phan'];
            }
            if (isset($filter['ma_chuong'])) {
                $query .= " AND ma_chuong = " . $filter['ma_chuong'];
            }
            if (isset($filter['do_kho']) && $filter['do_kho'] != 0) {
                $query .= " AND do_kho = " . $filter['do_kho'];
            }
        }
        return $query;
    }

    public function getQuery($filter, $input, $args)
    {
        if ($input) {
            return $this->getQueryWithInput($filter, $input, $args);
        }
        $query = "SELECT cau_hoi.ma_cau_hoi, cau_hoi.noi_dung_ch, cau_hoi.do_kho, cau_hoi.ma_hoc_phan AS cau_hoi_ma_hoc_phan, cau_hoi.ma_chuong, cau_hoi.nguoi_tao, cau_hoi.trang_thai, 
                     hoc_phan.ma_hoc_phan AS hoc_phan_ma_hoc_phan, hoc_phan.ten_hoc_phan, hoc_phan.so_tin_chi, hoc_phan.so_tiet_ly_thuyet, hoc_phan.so_tiet_thuc_hanh, hoc_phan.trang_thai AS hoc_phan_trang_thai 
              FROM cau_hoi 
              JOIN hoc_phan ON cau_hoi.ma_hoc_phan = hoc_phan.ma_hoc_phan 
              JOIN phan_cong ON phan_cong.ma_hoc_phan = cau_hoi.ma_hoc_phan 
              WHERE cau_hoi.trang_thai = 1 AND phan_cong.ma_nguoi_dung = '" . $args['id'] . "'";
        if (isset($filter)) {
            if (isset($filter['ma_hoc_phan'])) {
                $query .= " AND hoc_phan.ma_hoc_phan = " . $filter['ma_hoc_phan'];
            }
            if (isset($filter['ma_chuong'])) {
                $query .= " AND ma_chuong = " . $filter['ma_chuong'];
            }
            if (isset($filter['do_kho']) && $filter['do_kho'] != 0) {
                $query .= " AND do_kho = " . $filter['do_kho'];
            }
        }
        return $query;
    }

    public function getsoluongcauhoi($chuong, $hoc_phan, $do_kho)
    {
        $c = "";
        $mh = null;
        if (count($chuong) != 0) {
            foreach ($chuong as $key => $ma_chuong) {
                if ($key == count($chuong) - 1) {
                    $c .= "ma_chuong = $ma_chuong";
                } else {
                    $c .= "ma_chuong = $ma_chuong OR ";
                }
            }
        } else {
            $mh = "ma_hoc_phan = $hoc_phan";
        }
        $sql = "SELECT COUNT(*) as so_luong FROM cau_hoi WHERE do_kho = $do_kho AND $c $mh";
        $result = mysqli_query($this->con, $sql);
        return mysqli_fetch_assoc($result)['so_luong'];
    }
}
