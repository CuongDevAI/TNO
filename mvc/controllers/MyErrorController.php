<?php
class MyErrorController extends ControllerCore{

    public function default()
    {
        $this->view("layouts/single_layout", [
            "Page" => "error/page_404",
            "Title" => "Lỗi !"
        ]);
    }

    public function noRole(){
        $this->view("layouts/single_layout", [
            "Page" => "error/page_403",
            "Title" => "Lỗi !"
        ]);
    }
}
?>