<?php
class Booking extends Controller {
    private $trainModel;
    private $bookingModel;

    public function __construct() {
        parent::__construct();
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . 'auth/login');
            exit;
        }
        $this->trainModel = $this->model('Train');
        $this->bookingModel = $this->model('BookingModel');
    }

    public function search() {
        $schedules = [];
        $search_date = ''; // empty = show all

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $search_date = $_POST['travel_date'] ?? '';
        }

        // If no date selected → show ALL available trains (your request!)
        if ($search_date === '') {
            $schedules = $this->trainModel->getSchedules(); // no date param
        } else {
            $schedules = $this->trainModel->getSchedules($search_date);
        }

        require '../app/views/layout/header.php';
        $this->view('booking/search', [
            'schedules' => $schedules,
            'search_date' => $search_date
        ]);
        require '../app/views/layout/footer.php';
    }

    public function book($schedule_id = null) {
        if (!$schedule_id) {
            header('Location: ' . BASE_URL . 'booking/search');
            exit;
        }

        $schedule = $this->trainModel->getSchedule($schedule_id);

        if (!$schedule || $schedule->available_seats <= 0) {
            $_SESSION['error'] = "Schedule not available";
            header('Location: ' . BASE_URL . 'booking/search');
            exit;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $num_seats = (int)($_POST['num_seats'] ?? 0);

            if ($num_seats < 1 || $num_seats > $schedule->available_seats) {
                $error = "Invalid number of seats. Max: " . $schedule->available_seats;
            } else {
                $total_price = $num_seats * $schedule->price;
                $reference = 'DPK' . strtoupper(substr(uniqid(), -6));

                if ($this->trainModel->updateAvailableSeats($schedule_id, -$num_seats)) {
                    $booking_id = $this->bookingModel->createBooking(
                        $_SESSION['user_id'],
                        $schedule_id,
                        $num_seats,
                        $total_price,
                        $reference
                    );

                    if ($booking_id) {
                        header('Location: ' . BASE_URL . 'booking/payment/' . $booking_id);
                        exit;
                    } else {
                        $error = "Booking failed. Try again.";
                        // Rollback seats
                        $this->trainModel->updateAvailableSeats($schedule_id, +$num_seats);
                    }
                } else {
                    $error = "Not enough seats available.";
                }
            }
        }

        require '../app/views/layout/header.php';
        $this->view('booking/book', [
            'schedule' => $schedule,
            'error' => $error
        ]);
        require '../app/views/layout/footer.php';
    }

    public function payment($booking_id) {
        $details = $this->bookingModel->getBookingDetails($booking_id);

        if (!$details || $details->user_id != $_SESSION['user_id']) {
            die("Access denied");
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->bookingModel->completePayment($booking_id);
            header('Location: ' . BASE_URL . 'booking/success/' . $booking_id);
            exit;
        }

        require '../app/views/layout/header.php';
        $this->view('booking/payment', ['details' => $details]);
        require '../app/views/layout/footer.php';
    }

    public function success($booking_id) {
        $details = $this->bookingModel->getBookingDetails($booking_id);

        if (!$details || $details->user_id != $_SESSION['user_id']) {
            die("Access denied");
        }

        require '../app/views/layout/header.php';
        $this->view('booking/success', ['details' => $details]);
        require '../app/views/layout/footer.php';
    }

    public function mybookings() {
        $bookings = $this->bookingModel->getByUser($_SESSION['user_id']);

        require '../app/views/layout/header.php';
        $this->view('booking/mybookings', ['bookings' => $bookings]);
        require '../app/views/layout/footer.php';
    }
}
?>