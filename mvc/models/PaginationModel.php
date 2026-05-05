<?php

class PaginationModel extends DbCore
{
    public function pagination($query, $limit, $offset)
    {
        $sql = "$query LIMIT $offset, $limit";
        $result = mysqli_query($this->con, $sql);
        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getTotalPages($query, $limit)
    {
        $countSql = "SELECT COUNT(*) as total FROM ({$query}) AS sub";
        $result = mysqli_query($this->con, $countSql);
        $row = mysqli_fetch_assoc($result);
        $total_records = $row['total'];
        $total_pages = ceil($total_records / $limit);
        return $total_pages;
    }
}
