<?php
class AnswerModel extends DbCore
{
    public function create($ma_cau_hoi, $noi_dung_tl, $la_dap_an)
    {
        $valid = true;
        $sql = "INSERT INTO `cau_tra_loi`(`ma_cau_tl`,`ma_cau_hoi`, `noi_dung_tl`, `la_dap_an`) VALUES (NULL,$ma_cau_hoi,'$noi_dung_tl','$la_dap_an')";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }

    public function update($ma_cau_tl, $ma_cau_hoi, $noi_dung_tl, $la_dap_an)
    {
        $valid = true;
        $sql = "UPDATE `cau_tra_loi` SET `ma_cau_hoi`=$ma_cau_hoi,`noi_dung_tl`='$noi_dung_tl',`la_dap_an`='$la_dap_an' WHERE `ma_cau_tl`='$ma_cau_tl'";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }

    public function delete($ma_cau_tl)
    {
        $valid = true;
        $sql = "DELETE FROM `cau_tra_loi` WHERE `ma_cau_tl` = $ma_cau_tl";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }

    public function getAll($ma_cau_hoi)
    {
        $sql = "SELECT * FROM `cau_tra_loi` WHERE `ma_cau_hoi` = $ma_cau_hoi";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getAllWithoutAnswer($ma_cau_hoi)
    {
        $sql = "SELECT `ma_cau_tl`, `noi_dung_tl` FROM `cau_tra_loi` WHERE `ma_cau_hoi` = $ma_cau_hoi";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getById($ma_cau_tl)
    {
        $sql = "SELECT * FROM `cau_tra_loi` WHERE `ma_cau_tl` = $ma_cau_tl";
        $result = mysqli_query($this->con, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function deletebyanswer($ma_cau_hoi)
    {
        $valid = true;
        $sql = "DELETE FROM `cau_tra_loi` WHERE `ma_cau_hoi` = $ma_cau_hoi";
        $result = mysqli_query($this->con, $sql);
        if (!$result) $valid = false;
        return $valid;
    }

    public function getAnswersForMultipleQuestions($arr_question_id)
    {
        $list = implode(", ", $arr_question_id);
        $sql = "SELECT * FROM cau_tra_loi WHERE ma_cau_hoi IN ($list)";
        $result = mysqli_query($this->con, $sql);
        $rows = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }
}
