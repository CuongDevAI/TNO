<?php
class HomeController extends ControllerCore
{

    function default()
    {
        $this->view("./pages/landing_page", [
            "Title" => "TN Online - Hệ thống trắc nghiệm trực tuyến",
            "Script" => "landing_page",
            "Plugin" => [
                "jq-appear" => 1,
                "slick" => 1
            ]
        ]);
    }
}
