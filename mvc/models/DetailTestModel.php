<?php
class DetailTestModel extends DbCore
{
    public function create($ma_de_thi, $ma_cau_hoi, $thu_tu)
    {
        $valid = true;
        $sql = "INSERT INTO `de_thi_thu_cong`(`ma_de_thi`, `ma_cau_hoi`, `thu_tu`) VALUES ('$ma_de_thi','$ma_cau_hoi','$thu_tu')";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }

    public function createMultiple($ma_de_thi, $cau_hoi)
    {
        $valid = true;
        $result = $this->delete($ma_de_thi);
        if ($result) {
            foreach ($cau_hoi as $key => $ma_cau_hoi) {
                $result = $this->create($ma_de_thi, $ma_cau_hoi['ma_cau_hoi'], $key + 1);
                if (!$result) {
                    $valid = false;
                    break;
                }
            }
        } else $valid = false;
        return $valid;
    }

    public function delete($ma_de_thi)
    {
        $valid = true;
        $sql = "DELETE FROM `de_thi_thu_cong` WHERE `ma_de_thi` = '$ma_de_thi'";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }
}
