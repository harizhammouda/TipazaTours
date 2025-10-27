<?php
// TipazaTours/app/controllers/ProfileController.php

class ProfileController extends BaseController {
    public function index() {
        // تأكد من أن المستخدم مسجل دخوله
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }

        $bookingModel = new Booking();
        $userBookings = $bookingModel->getUserBookings($_SESSION['user_id']);

        $this->view('profile/index', [
            'bookings' => $userBookings
        ]);
    }
}
?>