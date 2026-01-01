<?php
class BookingModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function createBooking($user_id, $schedule_id, $num_seats, $total_price, $reference) {
        // Start transaction
        $this->db->beginTransaction();

        try {
            // Insert booking
            $sql = "INSERT INTO bookings 
                    (booking_reference, user_id, schedule_id, num_of_seats, total_price) 
                    VALUES (:ref, :user, :sched, :seats, :price)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':ref' => $reference,
                ':user' => $user_id,
                ':sched' => $schedule_id,
                ':seats' => $num_seats,
                ':price' => $total_price
            ]);

            $booking_id = $this->db->lastInsertId();

            // Insert pending payment
            $sql2 = "INSERT INTO payments (booking_id, amount, payment_method, payment_status) 
                     VALUES (:bid, :amount, 'manual_transfer', 'pending')";
            $stmt2 = $this->db->prepare($sql2);
            $stmt2->execute([
                ':bid' => $booking_id,
                ':amount' => $total_price
            ]);

            $this->db->commit();
            return $booking_id;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function completePayment($booking_id) {
        $this->db->beginTransaction();
        try {
            // Update payment
            $sql = "UPDATE payments SET payment_status = 'completed', transaction_date = NOW() 
                    WHERE booking_id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $booking_id]);

            // Confirm booking
            $sql2 = "UPDATE bookings SET booking_status = 'confirmed' WHERE booking_id = :id";
            $stmt2 = $this->db->prepare($sql2);
            $stmt2->execute([':id' => $booking_id]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
public function getByUser($user_id) {
    $sql = "SELECT 
                b.*,
                b.booking_reference,
                b.num_of_seats,
                b.total_price,
                b.booking_status,
                s.departure_time,
                s.departure_station,
                s.destination_station,
                s.price AS schedule_price,
                t.train_number,
                t.name,
                p.payment_status
            FROM bookings b
            JOIN schedules s ON b.schedule_id = s.schedule_id
            JOIN trains t ON s.train_id = t.train_id
            LEFT JOIN payments p ON b.booking_id = p.booking_id
            WHERE b.user_id = :user
            ORDER BY b.booking_date DESC";

    $stmt = $this->db->prepare($sql);
    $stmt->bindParam(':user', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_OBJ);
}

public function getBookingDetails($booking_id) {
    $sql = "SELECT 
                b.*,
                s.departure_time,
                s.departure_station,
                s.destination_station,
                s.arrival_time,
                s.price,
                t.train_number,
                t.name,
                u.full_name,
                u.email,
                p.payment_status
            FROM bookings b
            JOIN schedules s ON b.schedule_id = s.schedule_id
            JOIN trains t ON s.train_id = t.train_id
            JOIN users u ON b.user_id = u.user_id
            LEFT JOIN payments p ON b.booking_id = p.booking_id
            WHERE b.booking_id = :id";

    $stmt = $this->db->prepare($sql);
    $stmt->bindParam(':id', $booking_id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_OBJ);
}
}
?>