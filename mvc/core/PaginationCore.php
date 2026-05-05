<?php
class PaginationCore extends ControllerCore {
    public $paginationModel;
    public $queryModel;

    public function __construct($model) {
        $this->paginationModel = $this->model("PaginationModel");
        $this->queryModel = $this->model($model);
    }

    public function getData($args) {
        $limit = 5; // Số bản ghi tối đa trên mỗi trang
        $page = 1;  // Trang hiện tại
        $input = null; // Tham số đầu vào
        $filter = null; // Bộ lọc dữ liệu
        extract($args); // Lấy các biến từ mảng $args
        $offset = ($page - 1) * $limit; // bỏ qua bản ghi đã hiển thị
        $query = $this->queryModel->getQuery($filter, $input, $args);
        $result = $this->paginationModel->pagination($query, $limit, $offset);
        echo json_encode($result);
    }

    public function getTotal($args) {
        $limit = 5;
        $input = null;
        $filter = null;
        extract($args);
        $query = $this->queryModel->getQuery($filter, $input, $args);
        $result = $this->paginationModel->getTotalPages($query, $limit, $args);
        echo $result;
    }
}
?>