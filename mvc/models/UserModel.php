<?php
class UserModel extends DbCore
{

    public function create($id, $email, $fullname, $password, $ngay_sinh, $gioi_tinh, $role, $trang_thai)
    {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO `nguoi_dung`(`id`, `email`,`ho_ten`, `gioi_tinh`,`ngay_sinh`,`mat_khau`,`trang_thai`, `ma_nhom_quyen`) VALUES ('$id','$email','$fullname','$gioi_tinh','$ngay_sinh','$password',$trang_thai, $role)";
        $check = true;
        $result = mysqli_query($this->con, $sql);
        if (!$result) {
            $check = false;
        }
        return $check;
    }

    public function delete($id)
    {
        $check = true;
        $sql = "DELETE FROM `nguoi_dung` WHERE `id`='$id'";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $check = false;
        return $check;
    }

    // update dữ liệu
    public function update($id, $email, $fullname, $password, $ngay_sinh, $gioi_tinh, $role, $trang_thai)
    {
        $querypass = '';
        if ($password != '') {
            $passwordd = password_hash($password, PASSWORD_DEFAULT);
            $querypass = ", `mat_khau`='$passwordd'";
        }
        $sql = "UPDATE `nguoi_dung` SET `email`='$email', `ho_ten`='$fullname',`gioi_tinh`='$gioi_tinh',`ngay_sinh`='$ngay_sinh',`trang_thai`='$trang_thai',`ma_nhom_quyen`='$role' $querypass WHERE `id`='$id'";
        $check = true;
        $result = mysqli_query($this->con, $sql);
        if (!$result) $check = false;
        return $check;
    }

    // Update Profile
    public function updateProfile($fullname, $gioi_tinh, $ngay_sinh, $email, $id)
    {
        $sql = "UPDATE `nguoi_dung` SET `email` = '$email',`ho_ten`='$fullname',`gioi_tinh`='$gioi_tinh',`ngay_sinh`='$ngay_sinh'WHERE `id`='$id'";
        $check = true;
        $result = mysqli_query($this->con, $sql);
        if (!$result) $check = false;
        return $check;
    }

    // Update avatar
    public function uploadFile($id, $tmpName, $imageExtension, $validImageExtension, $name)
    {
        $check = true;

        if (!in_array($imageExtension, $validImageExtension)) {
            $check = false; // Kiểm tra định dạng ảnh hợp lệ
        } else {
            $newImageName = $name . "-" . uniqid(); // Tạo tên mới cho ảnh
            $newImageName .= '.' . $imageExtension; // .= nối chuỗi php

            move_uploaded_file($tmpName, './style/media/avatars/' . $newImageName); // Tải lên ảnh
            $sql = "UPDATE `nguoi_dung` SET `avatar`='$newImageName' WHERE `id`='$id'";
            mysqli_query($this->con, $sql); // Cập nhật đường dẫn ảnh vào cơ sở dữ liệu
            $check = true;
        }
        return $check; // Trả về kết quả
    }

    // hiển thị ra toàn bộ thông tin của tất cả người dùng
    public function getAll()
    {
        $sql = "SELECT nguoi_dung.*, nhom_quyen.`ten_nhom_quyen`
        FROM nguoi_dung, nhom_quyen
        WHERE nguoi_dung.`ma_nhom_quyen` = nhom_quyen.`ma_nhom_quyen`";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row; // lưu thông tin vào mảng
        }
        return $rows;
    }

    // Lấy thông tin người dùng thông qua id
    public function getById($id)
    {
        $sql = "SELECT * FROM `nguoi_dung` WHERE `id` = '$id'";
        $result = mysqli_query($this->con, $sql);
        return mysqli_fetch_assoc($result);
    }

    // Lấy thông tin email và OTP của người dùng dựa trên email.
    public function getByEmail($email)
    {
        $sql = "SELECT email,otp FROM `nguoi_dung` WHERE `email` = '$email'";
        $result = mysqli_query($this->con, $sql);
        if ($result) {
            return mysqli_fetch_assoc($result);
        } else {
            return false;
        }
    }

    // Phương thức này kiểm tra xem có bản ghi nào trong bảng nguoi_dung với email và OTP tương ứng hay không.
    public function checkOpt($email, $opt)
    {
        $sql = "SELECT email,otp FROM `nguoi_dung` WHERE `email` = '$email' AND `otp` = '$opt'";
        $result = mysqli_query($this->con, $sql);
        return $result->num_rows;
    }


    // Đổi mật khẩu
    public function changePassword($id, $password)
    {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE `nguoi_dung` SET `mat_khau`='$password' WHERE `id` = '$id'";
        $check = true;
        $result = mysqli_query($this->con, $sql);
        if (!$result) $check = false;
        return $check;
    }

    // đổi mật khẩu email
    public function changePasswordEmail($email, $password)
    {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE `nguoi_dung` SET `mat_khau`='$password' WHERE `email` = '$email'";
        $check = true;
        $result = mysqli_query($this->con, $sql);
        if (!$result) $check = false;
        return $check;
    }

    // kiểm tra mật khẩu
    // Sử dụng hàm password_verify() để so sánh mật khẩu nhập vào với mật khẩu đã được băm (hashed) trong cơ sở dữ liệu
    public function checkPassword($ma_sinh_vien, $password)
    {
        $user = $this->getById($ma_sinh_vien);
        $result = password_verify($password, $user['mat_khau']);
        return $result;
    }

    // Kiểm tra đăng nhập
    public function checkLogin($ma_sinh_vien, $password)
    {
        $user = $this->getById($ma_sinh_vien);
        if ($user == '') {
            return json_encode(["message" => "Tài khoản không tồn tại !", "valid" => "false"]);
        } else if ($user['trang_thai'] == 0) {
            return json_encode(["message" => "Tài khoản đã bị khóa !", "valid" => "false"]);
        } else {
            $result = password_verify($password, $user['mat_khau']);
            if ($result) {
                $token = time() . password_hash($ma_sinh_vien, PASSWORD_DEFAULT); //tạo token
                $resultToken = $this->updateToken($ma_sinh_vien, $token);
                if ($resultToken) {
                    setcookie("token", $token, time() + 7 * 24 * 3600, "/"); //lưu token 7 ngày 
                    return json_encode(["message" => "Đăng nhập thành công !", "valid" => "true"]);
                } else {
                    return json_encode(["message" => "Đăng nhập không thành công !", "valid" => "false"]);
                }
            } else {
                return json_encode(["message" => "Sai mật khẩu !", "valid" => "false"]);
            }
        }
    }

    public function updateToken($ma_sinh_vien, $token)
    {
        $valid = true;
        $sql = "UPDATE `nguoi_dung` SET `token`='$token' WHERE `id` = '$ma_sinh_vien'";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }

    // xác thực token
    public function validateToken($token)
    {
        $sql = "SELECT * FROM `nguoi_dung` WHERE `token` = '$token'";
        $result = mysqli_query($this->con, $sql);
        if (mysqli_num_rows($result) > 0) { //Nếu có ít nhất một bản ghi được tìm thấy
            $row = mysqli_fetch_assoc($result); //Lấy Thông Tin Người Dùng
            $_SESSION['user_id'] = $row['id'];  //Thiết Lập Biến Phiên: Lưu thông tin người dùng vào biến phiên
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['user_name'] = $row['ho_ten'];
            $_SESSION['avatar'] = $row['avatar'];
            $_SESSION['user_role'] = $this->getRole($row['ma_nhom_quyen']);  //Lấy vai trò của người dùng thông qua phương thức getRole.
            return true;
        }
        return false;
    }

    // Lấy danh sách chức năng và hành động tương ứng cho một nhóm quyền cụ thể từ cơ sở dữ liệu.
    public function getRole($ma_nhom_quyen)
    {
        $sql = "SELECT chuc_nang, hanh_dong FROM phan_quyen WHERE ma_nhom_quyen = '$ma_nhom_quyen'";
        $result = mysqli_query($this->con, $sql);
        $rows = array();  //Khởi tạo một mảng $rows để lưu trữ kết quả từ truy vấn
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        $roles = array();
        foreach ($rows as $item) {  //Tạo một mảng $roles để nhóm các hành động theo chức năng
            $chuc_nang = $item['chuc_nang'];     //key = chức năng - hành động = value
            $hanh_dong = $item['hanh_dong'];
            if (!isset($roles[$chuc_nang])) { // nếu chức năng không tồn tại trong mảng role
                $roles[$chuc_nang] = array($hanh_dong);  // khởi tạo một mảng mới cho nó và thêm $hanh_dong.
            } else {
                array_push($roles[$chuc_nang], $hanh_dong); // thêm hành động vào mảng đã tồn tại
            }
        }
        return $roles;  //Phương thức trả về mảng $roles, chứa danh sách các chức năng và hành động tương ứng.
    }

    // đăng xuất
    public function logout()
    {
        setcookie("token", "", time() - 10, '/'); //time() - 20: Điều này đặt thời gian hết hạn của cookie vào 20 giây trước thời điểm hiện tại.
        $id = $_SESSION['user_id']; //Lấy ID của người dùng từ biến phiên
        $sql = "UPDATE `nguoi_dung` SET `token`= NULL WHERE `id` = '$id'"; //Cập nhật bảng nguoi_dung để xóa token của người dùng (đặt giá trị token thành NULL).
        session_destroy(); //Kết thúc phiên làm việc của người dùng, xóa tất cả dữ liệu liên quan đến phiên đó.
        $result = mysqli_query($this->con, $sql);
        return $result;
    }

    public function updateOpt($email, $otp)
    {
        $sql = "UPDATE `nguoi_dung` SET `otp`= $otp WHERE `email`='$email'";
        $result = mysqli_query($this->con, $sql);
        return $result;
    }

    // 
    function addFile($data, $pass)
    {
        $successCount = 0;
        $failureCount = 0;

        foreach ($data as $user) {
            $fullname = $user['fullname'];
            $email = $user['email'];
            $ma_sinh_vien = $user['ma_sinh_vien'];
            $gioi_tinh = $user['gioi_tinh'];
            $ngay_sinh = $user['ngay_sinh'];
            $password = password_hash($pass, PASSWORD_DEFAULT);
            $trang_thai = $user['trang_thai'];
            $nhom_quyen = $user['nhom_quyen'];

            // Kiểm tra nếu người dùng đã tồn tại
            if ($this->checkUser($ma_sinh_vien, $email)) {
                $failureCount++;
                continue;
            }

            $sql = "INSERT INTO `nguoi_dung`(`id`, `email`, `ho_ten`, `mat_khau`, `trang_thai`, `ma_nhom_quyen`, `gioi_tinh`, `ngay_sinh`) VALUES ('$ma_sinh_vien','$email','$fullname','$password','$trang_thai','$nhom_quyen','$gioi_tinh', '$ngay_sinh')";
            $result = mysqli_query($this->con, $sql);

            if ($result) {
                $successCount++;
            } else {
                $failureCount++;
            }
        }

        return ['success' => $successCount, 'failure' => $failureCount];
    }

    // lọc và tìm kiếm
    public function getQuery($filter, $input) //$filter: Mảng chứa các điều kiện lọc. $input: Chuỗi tìm kiếm để lọc người dùng. 
    {
        $query = "SELECT ND.*, NQ.ten_nhom_quyen FROM nguoi_dung ND, nhom_quyen NQ WHERE ND.ma_nhom_quyen = NQ.ma_nhom_quyen"; // NQ: nhóm quyền - ND: người dùng 
        if (isset($filter['role'])) { //lọc theo vai trò
            $query .= " AND ND.ma_nhom_quyen = " . $filter['role'];
        }
        if ($input) { // tìm kiếm theo  họ tên hoặc id
            $query .= " AND (ND.ho_ten LIKE '%$input%' OR ND.id LIKE '%$input%')";
        }
        $query = $query . " ORDER BY id ASC"; //Cuối cùng, câu lệnh sẽ được sắp xếp theo trường id theo thứ tự tăng dần
        return $query;
    }

    //Kiểm tra xem người dùng có tồn tại không dựa trên mã số sinh viên (ma_sinh_vien) hoặc email.
    public function checkUser($ma_sinh_vien, $email)
    {
        $sql = "SELECT * FROM `nguoi_dung` WHERE `id` = $ma_sinh_vien OR `email` = '$email'";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    //Lấy địa chỉ email của người dùng theo ID.
    public function checkEmail($id)
    {
        $sql = "SELECT * FROM nguoi_dung where id = '$id'";
        $result = mysqli_query($this->con, $sql);
        $data = mysqli_fetch_assoc($result);
        return $data['email'];
    }

    // kiểm tra emial có tồn tại k
    public function checkEmailExist($email)
    {
        $sql = "SELECT * FROM nguoi_dung where email = '$email'";
        $result = mysqli_query($this->con, $sql);
        $row = $result->num_rows;
        return $row;
    }

    //Cập nhật địa chỉ email của người dùng dựa trên ID.
    public function updateEmail($id, $email)
    {
        $sql = "UPDATE `nguoi_dung` SET `email`='$email' WHERE `id`='$id'";
        $result = mysqli_query($this->con, $sql);
        return $result;
    }

    //Lấy tất cả các vai trò (nhóm quyền) có trạng thái hoạt động.
    public function getAllRoles()
    {
        $sql = "SELECT * FROM nhom_quyen WHERE trang_thai = 1";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }
}
