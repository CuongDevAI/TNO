<?php
class ChapterModel extends DbCore {
    public function getAll($ma_hoc_phan)
    {
        $sql = "SELECT * FROM `chuong` WHERE ma_hoc_phan = '$ma_hoc_phan' AND `trang_thai` = 1";
        $result = mysqli_query($this->con,$sql);
        $rows = array();
        while($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }
    
    public function insert($ma_hoc_phan,$ten_chuong) 
    {
        $valid = true;
        $sql = "INSERT INTO `chuong`(`ma_hoc_phan`,`ten_chuong`,`trang_thai`) VALUES ('$ma_hoc_phan','$ten_chuong',1)";
        $result = mysqli_query($this->con,$sql);
        if(!$result) $valid = false;
        return $valid;
    }   

    public function delete($ma_chuong)
    {
        $valid = true;
        $sql = "UPDATE `chuong` SET `trang_thai`= 0 WHERE `ma_chuong` = '$ma_chuong'";
        $result = mysqli_query($this->con, $sql);
        if(!$result) $valid = false;
        return $valid;
    }

    public function update($ma_chuong,$ten_chuong) 
    {
        $valid = true;
        $sql = "UPDATE `chuong` SET `ten_chuong`='$ten_chuong' WHERE `ma_chuong` = '$ma_chuong'";
        $result = mysqli_query($this->con,$sql);
        if(!$result) $valid = false;
        return $valid;
    } 
}