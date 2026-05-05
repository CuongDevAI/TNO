<?php
class NotificationModel extends DbCore
{

    public function create($ma_hoc_phan, $thoi_gian_tao, $nguoi_tao, $nhom_hoc_phan, $content)
    {
        $sql = "INSERT INTO `thong_bao`(`noi_dung_tb`,`thoi_gian_tao`,`nguoi_tao`) VALUES ('$content','$thoi_gian_tao','$nguoi_tao')";
        $result = mysqli_query($this->con, $sql);
        if ($result) {
            $ma_tb = mysqli_insert_id($this->con);
            // Một thông báo gửi cho nhiều nhóm 
            $result = $this->sendAnnouncement($ma_tb, $nhom_hoc_phan);
            return $ma_tb;
        } else return false;
    }

    public function getById($ma_tb)
    {
        $sql = "SELECT * FROM thong_bao WHERE ma_tb = '$ma_tb'";
        $result = mysqli_query($this->con, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function sendAnnouncement($ma_tb, $nhom_hoc_phan)
    {
        $valid = true;
        foreach ($nhom_hoc_phan as $ma_nhom_hp) {
            $sql = "INSERT INTO `chi_tiet_thong_bao`(`ma_tb`, `ma_nhom_hp`) VALUES ('$ma_tb','$ma_nhom_hp')";
            $result = mysqli_query($this->con, $sql);
            if (!$result) $valid = false;
        }
        return $valid;
    }

    public function getAnnounce($ma_nhom_hp)
    {
        $sql = "SELECT DISTINCT `thong_bao`.`ma_tb`, `noi_dung_tb`, `nguoi_dung`.`avatar` ,`thoi_gian_tao`, `ho_ten`
        FROM `thong_bao`,`chi_tiet_thong_bao`,`chi_tiet_nhom_hoc_phan`,`nguoi_dung` 
        WHERE `thong_bao`.`ma_tb` = `chi_tiet_thong_bao`.`ma_tb` AND `chi_tiet_thong_bao`.`ma_nhom_hp` = `chi_tiet_nhom_hoc_phan`.`ma_nhom_hp` AND `thong_bao`.`nguoi_tao` = `nguoi_dung`.`id`
        AND `chi_tiet_thong_bao`.`ma_nhom_hp` = $ma_nhom_hp ORDER BY thoi_gian_tao DESC";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getAll($user_id)
    {
        $sql = "SELECT `chi_tiet_thong_bao`.`ma_tb`,`ten_nhom_hp`,`noi_dung_tb`, `ten_hoc_phan` ,`nam_hoc`, `hoc_ky`, `thoi_gian_tao`
        FROM `thong_bao`, `chi_tiet_thong_bao`,`nhom_hoc_phan`,`hoc_phan` 
        WHERE `thong_bao`.`ma_tb` = `chi_tiet_thong_bao`.`ma_tb` AND `chi_tiet_thong_bao`.`ma_nhom_hp` = `nhom_hoc_phan`.`ma_nhom_hp` AND `nhom_hoc_phan`.`ma_hoc_phan` = `hoc_phan`.`ma_hoc_phan`
        AND `thong_bao`.`nguoi_tao` = $user_id ORDER BY thoi_gian_tao DESC";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $ma_tb = $row['ma_tb'];
            $index = array_search($ma_tb, array_column($rows, 'ma_tb'));
            if ($index === false) {
                $item = [
                    "ma_tb" => $ma_tb,
                    "noi_dung_tb" => $row['noi_dung_tb'],
                    "ten_hoc_phan" => $row['ten_hoc_phan'],
                    "nam_hoc" => $row['nam_hoc'],
                    "hoc_ky" => $row['hoc_ky'],
                    "thoi_gian_tao" => $row['thoi_gian_tao'],
                    "nhom_hoc_phan" => [$row['ten_nhom_hp']]
                ];
                array_push($rows, $item);
            } else {
                array_push($rows[$index]["nhom_hoc_phan"], $row['ten_nhom_hp']);
            }
        }
        return $rows;
    }

    public function deleteAnnounce($ma_tb)
    {
        $result = $this->deleteDetailAnnounce($ma_tb);
        if ($result) {
            $sql = "DELETE FROM `thong_bao` WHERE `ma_tb` = $ma_tb";
            $result = mysqli_query($this->con, $sql);
            return true;
        } else return false;
    }


    // Xóa thông báo trong bảng thong_bao
    public function deleteDetailAnnounce($ma_tb)
    {
        $valid = true;
        $sql = "DELETE FROM `chi_tiet_thong_bao` WHERE `ma_tb` = $ma_tb";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }

    public function getDetail($ma_tb)
    {
        $sql_announce = "SELECT `thong_bao`.`ma_tb`,`noi_dung_tb`, `ten_hoc_phan` ,`nam_hoc`, `hoc_ky` 
        FROM `thong_bao`, `chi_tiet_thong_bao`,`nhom_hoc_phan`,`hoc_phan` 
        WHERE `thong_bao`.`ma_tb` = `chi_tiet_thong_bao`.`ma_tb` AND `chi_tiet_thong_bao`.`ma_nhom_hp` = `nhom_hoc_phan`.`ma_nhom_hp` AND `nhom_hoc_phan`.`ma_hoc_phan` = `hoc_phan`.`ma_hoc_phan`
        AND `thong_bao`.`ma_tb` = $ma_tb";
        $result_announce = mysqli_query($this->con, $sql_announce);
        $thong_bao = mysqli_fetch_assoc($result_announce);
        if ($thong_bao != null) {
            $sql_sendAnnounce = "SELECT `ma_nhom_hp` FROM `chi_tiet_thong_bao` WHERE `ma_tb` = $ma_tb";
            $result_sendAnnounce = mysqli_query($this->con, $sql_sendAnnounce);
            $thong_bao['nhom_hoc_phan'] = array();
            while ($row = mysqli_fetch_assoc($result_sendAnnounce)) {
                $thong_bao['nhom_hoc_phan'][] = $row['ma_nhom_hp'];
            }
        }
        return $thong_bao;
    }

    public function updateAnnounce($ma_tb, $noi_dung_tb, $nhom_hoc_phan)
    {
        $valid = true;
        $sql = "UPDATE `thong_bao` SET `noi_dung_tb`='$noi_dung_tb' WHERE `ma_tb` = $ma_tb";
        $result = mysqli_query($this->con, $sql);
        if ($result) {
            $this->deleteDetailAnnounce($ma_tb);
            $this->sendAnnouncement($ma_tb, $nhom_hoc_phan);
        } else $valid = false;
        return $valid;
    }

    public function getNotifications($id)
    {
        $sql = "SELECT `ten_nhom_hp`,`avatar`,`ho_ten`,`noi_dung_tb`, `thoi_gian_tao` ,`chi_tiet_nhom_hoc_phan`.`ma_nhom_hp` , hoc_phan.ma_hoc_phan, hoc_phan.ten_hoc_phan
        FROM `thong_bao`,`chi_tiet_thong_bao`,`chi_tiet_nhom_hoc_phan`, `nguoi_dung`,`nhom_hoc_phan` ,`hoc_phan`
        WHERE `thong_bao`.`ma_tb` = `chi_tiet_thong_bao`.`ma_tb` AND `chi_tiet_thong_bao`.`ma_nhom_hp` = `chi_tiet_nhom_hoc_phan`.`ma_nhom_hp` 
        AND `thong_bao`.`nguoi_tao` = `nguoi_dung`.`id` 
        AND `chi_tiet_nhom_hoc_phan`.`ma_nhom_hp` = `nhom_hoc_phan`.`ma_nhom_hp`
        AND `hoc_phan`.`ma_hoc_phan` = `nhom_hoc_phan`.`ma_hoc_phan`
        AND `chi_tiet_nhom_hoc_phan`.`ma_nguoi_dung` = $id
        ORDER BY thoi_gian_tao DESC LIMIT 0, 5";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getQuery($filter, $input, $args)
    {
        $query = "SELECT TB.*, ten_hoc_phan, nam_hoc, hoc_ky, GROUP_CONCAT(N.ten_nhom_hp SEPARATOR ', ') AS nhom_hoc_phan FROM thong_bao TB, chi_tiet_thong_bao CTTB, nhom_hoc_phan N, hoc_phan MH WHERE TB.ma_tb = CTTB.ma_tb AND CTTB.ma_nhom_hp = N.ma_nhom_hp AND N.ma_hoc_phan = MH.ma_hoc_phan AND TB.nguoi_tao = " . $args['id'];
        if ($input) {
            $query .= " AND noi_dung_tb LIKE N'%" . $input . "%'";
        }
        $query .= " GROUP BY TB.ma_tb ORDER BY thoi_gian_tao DESC";
        return $query;
    }
}
