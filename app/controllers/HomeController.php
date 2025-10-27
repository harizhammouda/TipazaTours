<?php
// TipazaTours/app/controllers/HomeController.php

require_once ROOT_PATH . '/app/controllers/BaseController.php';

class HomeController extends BaseController {
    public function index() {
        $this->view('home/index'); // تحميل view 'home/index.php'
    }

    public function about() {
        $this->view('home/about'); // تحميل view 'home/about.php'
    }
}
?>