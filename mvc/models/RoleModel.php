<?php
class RoleModel extends DbCore {
    public function create($ten_nhom_quyen,$phan_quyen)
    {
        $valid = true;
        $sql = "INSERT INTO `nhom_quyen`(`ma_nhom_quyen`, `ten_nhom_quyen`) VALUES (NULL,'$ten_nhom_quyen')";
        $result = mysqli_query($this->con, $sql);
        if(!$result) {
            $valid = false;
        } else {
            $ma_nhom_quyen = mysqli_insert_id($this->con);
            foreach($phan_quyen as $ct) {
                $hanh_dong = $ct['action'];
                $chuc_nang = $ct['name'];
                $sql = "INSERT INTO `phan_quyen`(`ma_nhom_quyen`, `chuc_nang`, `hanh_dong`) VALUES ('$ma_nhom_quyen','$chuc_nang','$hanh_dong')";
                $result = mysqli_query($this->con, $sql);
                if(!$result) return false;
            }
        }
        return $valid;
    }

    public function update($ma_nhom_quyen,$ten_nhom_quyen,$phan_quyen)
    {
        $valid = true;
        $sql = "UPDATE `nhom_quyen` SET `ten_nhom_quyen`='$ten_nhom_quyen' WHERE `ma_nhom_quyen` = '$ma_nhom_quyen'";
        $result = mysqli_query($this->con, $sql);
        if(!$result) {
            $valid = false;
        } else {
            $sql_del = "DELETE FROM `phan_quyen` WHERE `ma_nhom_quyen`= $ma_nhom_quyen";
            $result = mysqli_query($this->con, $sql_del);
            if($result) {
                foreach($phan_quyen as $ct) {
                    $hanh_dong = $ct['action'];
                    $chuc_nang = $ct['name'];
                    $sql = "INSERT INTO `phan_quyen`(`ma_nhom_quyen`, `chuc_nang`, `hanh_dong`) VALUES ('$ma_nhom_quyen','$chuc_nang','$hanh_dong')";
                    $result = mysqli_query($this->con, $sql);
                    if(!$result) return false;
                }
            }
        }
        return $result;
    }

    public function delete($ma_nhom_quyen)
    {
        $valid = true;
        $sql = "UPDATE `nhom_quyen` SET `trang_thai`='0' WHERE `ma_nhom_quyen`= $ma_nhom_quyen";
        $result = mysqli_query($this->con, $sql);
        if(!$result) $valid = false;
        return $valid;
    }

    public function getAll()
    { 
        $sql = "SELECT * FROM `nhom_quyen` WHERE trang_thai = 1";
        $result = mysqli_query($this->con,$sql);
        $rows = array();
        while($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getAllSl()
    {
        $sql = "SELECT nhom_quyen.ma_nhom_quyen, nhom_quyen.ten_nhom_quyen, COUNT(id) AS so_luong FROM nhom_quyen LEFT JOIN nguoi_dung ON nhom_quyen.ma_nhom_quyen = nguoi_dung.ma_nhom_quyen
        WHERE nhom_quyen.trang_thai = 1
        GROUP BY nhom_quyen.ma_nhom_quyen";
        $result = mysqli_query($this->con,$sql);
        $rows = array();
        while($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getById($ma_nhom_quyen)
    {
        $query_name = "SELECT ten_nhom_quyen FROM nhom_quyen WHERE ma_nhom_quyen = $ma_nhom_quyen";
        $query_detail = "SELECT chuc_nang,hanh_dong FROM nhom_quyen, phan_quyen WHERE nhom_quyen.ma_nhom_quyen = phan_quyen.ma_nhom_quyen AND nhom_quyen.ma_nhom_quyen = $ma_nhom_quyen";
        $result_name = mysqli_query($this->con,$query_name);
        $result_detail = mysqli_query($this->con,$query_detail);
        $result = array();
        $result['name'] = mysqli_fetch_assoc($result_name)['ten_nhom_quyen'];
        $result['detail'] = array();
        while($row = mysqli_fetch_assoc($result_detail)) {
            $result['detail'][] = $row;
        }
        return $result;
    }

}
?>