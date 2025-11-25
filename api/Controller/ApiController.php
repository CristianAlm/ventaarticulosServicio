<?php

abstract class ApiController {

    protected $view;
    protected $data;

    public function __construct() {
        $this->view = new ApiView();
        $this->data = file_get_contents("php://input");
    }

    public function getJsonData() {
        return json_decode($this->data);
    }
}
