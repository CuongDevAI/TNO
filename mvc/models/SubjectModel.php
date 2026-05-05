<?php
class SubjectModel extends DbCore
{
    public function create($ma_hoc_phan, $ten_hoc_phan, $so_tin_chi, $so_tiet_ly_thuyet, $so_tiet_thuc_hanh)
    {
        $valid = true;
        $sql = "INSERT INTO `hoc_phan`(`ma_hoc_phan`, `ten_hoc_phan`, `so_tin_chi`, `so_tiet_ly_thuyet`, `so_tiet_thuc_hanh`, `trang_thai`) VALUES ('$ma_hoc_phan','$ten_hoc_phan','$so_tin_chi','$so_tiet_ly_thuyet','$so_tiet_thuc_hanh', 1)";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }

    public function update($id, $ma_hoc_phan, $ten_hoc_phan, $so_tin_chi, $so_tiet_ly_thuyet, $so_tiet_thuc_hanh)
    {
        $valid = true;
        $sql = "UPDATE `hoc_phan` SET `ma_hoc_phan`='$ma_hoc_phan',`ten_hoc_phan`='$ten_hoc_phan',`so_tin_chi`='$so_tin_chi',`so_tiet_ly_thuyet`='$so_tiet_ly_thuyet',`so_tiet_thuc_hanh`='$so_tiet_thuc_hanh' WHERE `ma_hoc_phan`='$id'";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }

    public function delete($ma_hoc_phan)
    {
        $valid = true;
        $sql = "UPDATE `hoc_phan` SET `trang_thai`= 0 WHERE `ma_hoc_phan`='$ma_hoc_phan'";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }

    public function getAll()
    {
        $sql = "SELECT * FROM `hoc_phan` WHERE `trang_thai` = 1";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM `hoc_phan` WHERE `ma_hoc_phan` = '$id'";
        $result = mysqli_query($this->con, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function search($input)
    {
        $sql = "SELECT * FROM `hoc_phan` WHERE `ma_hoc_phan` LIKE '%$input%' OR `ten_hoc_phan` LIKE N'%$input%';";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getAllSubjectAssignment($userid)
    {
        $sql = "SELECT hoc_phan.* FROM phan_cong, hoc_phan WHERE ma_nguoi_dung = '$userid' AND hoc_phan.ma_hoc_phan = phan_cong.ma_hoc_phan AND hoc_phan.trang_thai = 1";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getQuery($filter, $input, $args)
    {
        $query = "SELECT * FROM `hoc_phan` WHERE `trang_thai` = 1";
        if ($input) {
            $query .= " AND (`hoc_phan`.`ten_hoc_phan` LIKE N'%" . $input . "%' OR `hoc_phan`.`ma_hoc_phan` LIKE '%" . $input . "%')";
        }
        return $query;
    }

    public function checkSubject($ma_hoc_phan)
    {
        $sql = "SELECT * FROM `hoc_phan` WHERE `ma_hoc_phan` = $ma_hoc_phan";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }
}
