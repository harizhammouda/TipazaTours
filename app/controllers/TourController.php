<?php
// TipazaTours/app/controllers/TourController.php

require_once ROOT_PATH . '/app/controllers/BaseController.php';
require_once ROOT_PATH . '/app/models/Tour.php';

class TourController extends BaseController {
    private $tourModel;

    public function __construct() {
        $this->tourModel = new Tour();
    }

    public function index() {
        $tours = $this->tourModel->getAll();
        $this->view('tours/index', ['tours' => $tours]); // تحميل view 'tours/index.php' وتمرير الجولات
    }

    public function show($id) {
        $tour = $this->tourModel->findById($id);
        if ($tour) {
            $this->view('tours/show', ['tour' => $tour]); // تحميل view 'tours/show.php'
        } else {
            http_response_code(404);
            echo "Tour not found.";
        }
    }
}
?>