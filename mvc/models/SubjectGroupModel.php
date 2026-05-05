<?php
class SubjectGroupModel extends DbCore
{
    public function create($ten_nhom_hp, $ghi_chu, $nam_hoc, $hoc_ky, $giang_vien, $ma_hoc_phan)
    {
        $valid = true;
        $ma_moi = substr(md5(mt_rand()), 0, 7);
        $sql = "INSERT INTO `nhom_hoc_phan`(`ten_nhom_hp`, `ghi_chu`, `ma_moi`,`nam_hoc`, `hoc_ky`, `giang_vien`, `ma_hoc_phan`) VALUES ('$ten_nhom_hp','$ghi_chu','$ma_moi','$nam_hoc','$hoc_ky','$giang_vien','$ma_hoc_phan')";
        $result = mysqli_query($this->con, $sql);
        if (!$result) {
            $valid = false;
        }
        return $valid;
    }

    public function update($ma_nhom_hp, $ten_nhom_hp, $ghi_chu, $nam_hoc, $hoc_ky, $ma_hoc_phan)
    {
        $valid = true;
        $sql = "UPDATE `nhom_hoc_phan` SET `ten_nhom_hp`='$ten_nhom_hp',`ghi_chu`='$ghi_chu',`nam_hoc`='$nam_hoc',`hoc_ky`='$hoc_ky',`ma_hoc_phan`='$ma_hoc_phan' WHERE `ma_nhom_hp`='$ma_nhom_hp'";
        $result = mysqli_query($this->con, $sql);
        if (!$result) {
            $valid = false;
        }
        return $valid;
    }

    public function delete($ma_nhom_hp)
    {
        $valid = true;
        $sql = "UPDATE `nhom_hoc_phan` SET `trang_thai`='0' WHERE `ma_nhom_hp`='$ma_nhom_hp'";
        $result = mysqli_query($this->con, $sql);
        if (!$result) {
            $valid = false;
        }
        return $valid;
    }

    // Ẩn || Hiện nhóm
    public function hide($ma_nhom_hp, $gia_tri)
    {
        $valid = true;
        $sql = "UPDATE `nhom_hoc_phan` SET `hien_thi`=' $gia_tri' WHERE `ma_nhom_hp`='$ma_nhom_hp'";
        $result = mysqli_query($this->con, $sql);
        if (!$result) {
            $valid = false;
        }
        return $valid;
    }

    public function sv_hide($ma_nhom_hp, $ma_sinh_vien, $gia_tri)
    {
        $valid = true;
        $sql = "UPDATE `chi_tiet_nhom_hoc_phan` SET `hien_thi`= '$gia_tri' WHERE `ma_nhom_hp`='$ma_nhom_hp' AND `ma_nguoi_dung`='$ma_sinh_vien'";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }

    public function getById($ma_nhom_hp)
    {
        $sql = "SELECT * FROM `nhom_hoc_phan` WHERE `ma_nhom_hp` = $ma_nhom_hp";
        $result = mysqli_query($this->con, $sql);
        return mysqli_fetch_assoc($result);
    }

    // Lấy tất cả nhóm của người tạo và gom lại theo mã môn học, năm học, học kỳ
    public function getBySubject($nguoi_tao, $hien_thi)
    {
        $sht = $hien_thi == 2 ? "" : "AND nhom_hoc_phan.hien_thi = $hien_thi";
        $sql = "SELECT hoc_phan.ma_hoc_phan, hoc_phan.ten_hoc_phan, nhom_hoc_phan.nam_hoc, nhom_hoc_phan.hoc_ky, nhom_hoc_phan.ma_nhom_hp, nhom_hoc_phan.ten_nhom_hp, nhom_hoc_phan.ghi_chu, nhom_hoc_phan.si_so, nhom_hoc_phan.hien_thi
        FROM nhom_hoc_phan, hoc_phan
        WHERE nhom_hoc_phan.ma_hoc_phan = hoc_phan.ma_hoc_phan AND nhom_hoc_phan.giang_vien = '$nguoi_tao' AND nhom_hoc_phan.trang_thai = 1 $sht";
        $result = mysqli_query($this->con, $sql);
        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        $newArray = [];
        foreach ($rows as $item) {
            $foundIndex = -1;
            foreach ($newArray as $key => $newItem) {
                if ($newItem["ma_hoc_phan"] == $item["ma_hoc_phan"] && $newItem["nam_hoc"] == $item["nam_hoc"] && $newItem["hoc_ky"] == $item["hoc_ky"]) {
                    $foundIndex = $key;
                    break;
                }
            }
            $detail_group = [
                "ma_nhom_hp" => $item["ma_nhom_hp"],
                "ten_nhom_hp" => $item["ten_nhom_hp"],
                "ghi_chu" => $item["ghi_chu"],
                "si_so" => $item["si_so"],
                "hien_thi" => $item["hien_thi"]
            ];
            if ($foundIndex == -1) {
                $newArray[] = [
                    "ma_hoc_phan" => $item["ma_hoc_phan"],
                    "ten_hoc_phan" => $item["ten_hoc_phan"],
                    "nam_hoc" => $item["nam_hoc"],
                    "hoc_ky" => $item["hoc_ky"],
                    "nhom_hoc_phan" => [$detail_group],
                ];
            } else {
                $newArray[$foundIndex]['nhom_hoc_phan'][] = $detail_group;
            }
        }
        return $newArray;
    }

    // Cập nhật mã mời
    public function updateInvitedCode($ma_nhom_hp)
    {
        $valid = true;
        do {
            $ma_moi = substr(md5(mt_rand()), 0, 7);
            $check = $this->getIdFromInvitedCode($ma_moi);
        } while ($check != null);
        $sql = "UPDATE `nhom_hoc_phan` SET `ma_moi`='$ma_moi' WHERE `ma_nhom_hp` = '$ma_nhom_hp'";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }

    // Lấy mã mời 
    public function getInvitedCode($ma_nhom_hp)
    {
        $sql = "SELECT ma_moi FROM nhom_hoc_phan WHERE ma_nhom_hp = '$ma_nhom_hp'";
        $result = mysqli_query($this->con, $sql);
        return mysqli_fetch_assoc($result);
    }

    // Lấy mã nhóm từ mã mời
    public function getIdFromInvitedCode($ma_moi)
    {
        $sql = "SELECT `ma_nhom_hp` FROM `nhom_hoc_phan` WHERE `ma_moi` = '$ma_moi'";
        $result = mysqli_query($this->con, $sql);
        return mysqli_fetch_assoc($result);
    }

    // Thêm sinh viên vào nhóm
    public function join($ma_nhom_hp, $ma_nguoi_dung)
    {
        $valid = true;
        $checkSql = "SELECT * FROM `chi_tiet_nhom_hoc_phan` WHERE `ma_nhom_hp` = '$ma_nhom_hp' AND `ma_nguoi_dung` = '$ma_nguoi_dung'";
        $checkResult = mysqli_query($this->con, $checkSql);

        if (mysqli_num_rows($checkResult) == 0) {
            $insertSql = "INSERT INTO `chi_tiet_nhom_hoc_phan`(`ma_nhom_hp`, `ma_nguoi_dung`) VALUES ('$ma_nhom_hp','$ma_nguoi_dung')";
            $insertResult = mysqli_query($this->con, $insertSql);

            if (!$insertResult) $valid = false;
        } else {
            $valid = false;
        }
        return $valid;
    }


    // Thoát khỏi nhóm 
    public function SVDelete($ma_nhom_hp, $ma_nguoi_dung)
    {
        $valid = true;
        $sql = "DELETE FROM `chi_tiet_nhom_hoc_phan` WHERE `ma_nhom_hp` = '$ma_nhom_hp' AND `ma_nguoi_dung` = '$ma_nguoi_dung'";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }

    // Lấy các nhóm mà sinh viên tham gia
    public function getAllGroup_User($user_id, $hien_thi)
    {
        $sql = "SELECT hoc_phan.ma_hoc_phan,hoc_phan.ten_hoc_phan,nhom_hoc_phan.ma_nhom_hp, nhom_hoc_phan.ten_nhom_hp, nam_hoc, hoc_ky ,nguoi_dung.ho_ten, nguoi_dung.avatar,chi_tiet_nhom_hoc_phan.hien_thi
        FROM chi_tiet_nhom_hoc_phan, nhom_hoc_phan, nguoi_dung, hoc_phan
        WHERE chi_tiet_nhom_hoc_phan.ma_nhom_hp = nhom_hoc_phan.ma_nhom_hp AND nguoi_dung.id = nhom_hoc_phan.giang_vien AND hoc_phan.ma_hoc_phan = nhom_hoc_phan.ma_hoc_phan AND chi_tiet_nhom_hoc_phan.ma_nguoi_dung = $user_id
        AND chi_tiet_nhom_hoc_phan.hien_thi = $hien_thi AND nhom_hoc_phan.trang_thai != 0";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    // Lấy chi tiết một nhóm mà sinh viên tham gia
    public function getDetailGroup($ma_nhom_hp)
    {
        $sql = "SELECT hoc_phan.ma_hoc_phan,hoc_phan.ten_hoc_phan,nhom_hoc_phan.ma_nhom_hp, nhom_hoc_phan.ten_nhom_hp, nam_hoc, hoc_ky, nhom_hoc_phan.giang_vien, nguoi_dung.ho_ten, nguoi_dung.avatar
        FROM nhom_hoc_phan, nguoi_dung, hoc_phan
        WHERE nguoi_dung.id = nhom_hoc_phan.giang_vien AND hoc_phan.ma_hoc_phan = nhom_hoc_phan.ma_hoc_phan AND nhom_hoc_phan.ma_nhom_hp = $ma_nhom_hp";
        $result = mysqli_query($this->con, $sql);
        return mysqli_fetch_assoc($result);
    }

    // Lấy danh sách bạn học chung nhóm
    public function getSvList($ma_nhom_hp)
    {
        $sql = "SELECT id, avatar, ho_ten, email, gioi_tinh, ngay_sinh FROM chi_tiet_nhom_hoc_phan, nguoi_dung WHERE ma_nguoi_dung = id AND chi_tiet_nhom_hoc_phan.ma_nhom_hp = $ma_nhom_hp";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    // hàm update sỉ số sinh viên trong nhóm
    public function updateSiso($ma_nhom_hp)
    {
        $valid = true;
        $sql = "UPDATE `nhom_hoc_phan` SET `si_so`= (SELECT count(*) FROM `chi_tiet_nhom_hoc_phan` where ma_nhom_hp = $ma_nhom_hp ) WHERE `ma_nhom_hp` = $ma_nhom_hp";
        $result = mysqli_query($this->con, $sql);
        if (!$result) {
            $valid = false;
        }
        return $valid;
    }

    // Hàm cập nhật sỉ số khi sv tham gia bằng mã mời
    public function updateSiso1($ma_moi)
    {
        $result = $this->getIdFromInvitedCode($ma_moi);
        $ma_nhom_hp = $result['ma_nhom_hp'];
        $valid = $this->updateSiso($ma_nhom_hp);
        return $valid;
    }

    // Hàm lấy sinh viên ra từ nhóm
    public function getStudentByGroup($group)
    {
        $sql = "SELECT ng.id,ng.ho_ten,ng.email,ng.ngay_tham_gia,ng.ngay_sinh,ng.gioi_tinh FROM chi_tiet_nhom_hoc_phan ctn JOIN nguoi_dung ng ON ctn.ma_nguoi_dung=ng.id WHERE ctn.ma_nhom_hp = $group";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function kickUser($ma_nhom_hp, $ma_sinh_vien)
    {
        $valid = true;
        $sql = "DELETE FROM `chi_tiet_nhom_hoc_phan` WHERE `ma_nguoi_dung` = $ma_sinh_vien AND `ma_nhom_hp` = $ma_nhom_hp";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }

    public function addSV($ma_sinh_vien, $ho_ten, $password)
    {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO `nguoi_dung`(`id`,`ho_ten`,`mat_khau`,`trang_thai`, `ma_nhom_quyen`) VALUES ('$ma_sinh_vien','$ho_ten','$password','1', '100')";
        $check = true;
        $result = mysqli_query($this->con, $sql);
        if (!$result) {
            $check = false;
        }
        return $check;
    }

    public function checkAcc($ma_sinh_vien, $ma_nhom_hp)
    {
        // Kiểm tra sinh viên đã có trong nhóm chưa
        $sql_checkGroup = "SELECT * FROM chi_tiet_nhom_hoc_phan WHERE ma_nhom_hp='$ma_nhom_hp' AND ma_nguoi_dung='$ma_sinh_vien'";
        $result_checkGroup = mysqli_query($this->con, $sql_checkGroup);
        if (mysqli_num_rows($result_checkGroup) > 0) {
            return "0"; // Đã có trong nhóm
        }

        // Kiểm tra sinh viên đã có trong hệ thống chưa
        $sql_checkNguoiDung = "SELECT * FROM nguoi_dung WHERE id='$ma_sinh_vien'";
        $result_checkNguoiDung = mysqli_query($this->con, $sql_checkNguoiDung);
        if (mysqli_num_rows($result_checkNguoiDung) > 0) {
            return "-1"; // Có trong hệ thống nhưng chưa có trong nhóm
        }

        return "1"; // Chưa có trong hệ thống
    }


    // hiển thị sĩ số
    public function getGroupSize($id)
    {
        $sql = "SELECT si_so from nhom_hoc_phan where ma_nhom_hp = $id";
        $result = mysqli_query($this->con, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['si_so'];
    }

    public function getQuerySortByName($filter, $input, $args, $order)
    {
        $query = "SELECT ND.id, avatar, ho_ten, email, gioi_tinh, ngay_sinh, SUBSTRING_INDEX(ho_ten, ' ', -1) AS firstname FROM chi_tiet_nhom_hoc_phan CTN, nguoi_dung ND WHERE CTN.ma_nguoi_dung = ND.id AND CTN.ma_nhom_hp = " . $args['ma_nhom_hp'];
        if ($input) {
            $query .= " AND (ND.ho_ten LIKE N'%" . $input . "%' OR CTN.ma_nguoi_dung LIKE N'%" . $input . "%')";
        }
        $query .= " ORDER BY firstname $order";
        return $query;
    }

    public function getQuery($filter, $input, $args)
    {
        $query = "SELECT ND.id, avatar, ho_ten, email, gioi_tinh, ngay_sinh FROM chi_tiet_nhom_hoc_phan CTN, nguoi_dung ND WHERE CTN.ma_nguoi_dung = ND.id AND CTN.ma_nhom_hp = " . $args['ma_nhom_hp'];
        if ($input) {
            $query .= " AND (ND.ho_ten LIKE N'%" . $input . "%' OR CTN.ma_nguoi_dung LIKE N'%" . $input . "%')";
        }
        if (isset($args["custom"]["function"])) {
            $function = $args["custom"]["function"];
            switch ($function) {
                case "sort":
                    $column = $args["custom"]["column"];
                    $order = $args["custom"]["order"];
                    switch ($column) {
                        case "id":
                            $query .= " ORDER BY $column $order";
                            break;
                        case "ho_ten":
                            $query = $this->getQuerySortByName($filter, $input, $args, $order);
                            break;
                        default:
                    }
                    break;
                default:
            }
        }
        return $query;
    }
}
