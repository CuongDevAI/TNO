<?php
class AssignmentModel extends DbCore
{

    public function getGiangVien()
    {
        $sql = "SELECT nd.id,nd.ma_nhom_quyen,nd.ho_ten FROM nguoi_dung nd join phan_quyen pq on nd.ma_nhom_quyen = pq.ma_nhom_quyen where pq.chuc_nang = 'cau_hoi' OR pq.chuc_nang = 'hoc_phan' OR pq.chuc_nang='hoc_phan' OR pq.chuc_nang = 'chuong' GROUP BY nd.id";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getHocPhan()
    {
        $sql = "SELECT * FROM `hoc_phan`";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function addAssignment($giang_vien, $listSubject)
    {
        $check = true;
        $sql = "INSERT INTO `phan_cong`(`ma_hoc_phan`, `ma_nguoi_dung`) VALUES ";
        foreach ($listSubject as $key => $ma_hoc_phan) {
            $sql .= "('$ma_hoc_phan','$giang_vien')";
            if ($key != count($listSubject) - 1) {
                $sql .= ", ";
            }
        }
        $result = mysqli_query($this->con, $sql);
        if ($result) {
        } else {
            $check = false;
        }
        return $check;
    }

    public function getAssignment()
    {
        $sql = "SELECT pc.ma_hoc_phan, pc.ma_nguoi_dung, nd.ho_ten, mh.ten_hoc_phan FROM phan_cong as pc JOIN hoc_phan as mh on pc.ma_hoc_phan=mh.ma_hoc_phan JOIN nguoi_dung as nd on pc.ma_nguoi_dung=nd.id";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function delete($ma_hoc_phan, $id)
    {
        $sql = "DELETE FROM `phan_cong` WHERE ma_hoc_phan = '$ma_hoc_phan' and ma_nguoi_dung = '$id'";
        $result = mysqli_query($this->con, $sql);
        return $result;
    }

    public function deleteAll($id)
    {
        $sql = "DELETE FROM `phan_cong` WHERE ma_nguoi_dung = '$id'";
        $result = mysqli_query($this->con, $sql);
        return $result;
    }

    public function getAssignmentByUser($user)
    {
        $sql = "SELECT ma_hoc_phan FROM `phan_cong` where ma_nguoi_dung = '$user'";
        $result = mysqli_query($this->con, $sql);
        $num_rows = mysqli_num_rows($result);
        if ($num_rows == 0) {
            return [];
        }
        $row = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getQuery($filter, $input, $args)
    {
        if (isset($args["custom"]["function"])) {
            $func = $args["custom"]["function"];
            switch ($func) {
                case "hoc_phan":
                    $query = "SELECT * FROM `hoc_phan` WHERE trang_thai = 1";
                    if ($input) {
                        $query .= " AND (hoc_phan.ten_hoc_phan LIKE '%" . $input . "%' OR hoc_phan.ma_hoc_phan LIKE '%" . $input . "%')";
                    }
                    return $query;
                    break;
                default:
            }
        }
        $query = "SELECT pc.ma_hoc_phan, pc.ma_nguoi_dung, nd.ho_ten, mh.ten_hoc_phan FROM phan_cong as pc JOIN hoc_phan as mh on pc.ma_hoc_phan=mh.ma_hoc_phan JOIN nguoi_dung as nd on pc.ma_nguoi_dung=nd.id";
        if ($input) {
            $query .= " AND (mh.ten_hoc_phan LIKE N'%" . $input . "%' OR nd.ho_ten LIKE '%" . $input . "%' OR mh.ma_hoc_phan LIKE '%" . $input . "%')";
        }
        return $query;
    }
}
