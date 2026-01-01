<?php
class Train {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }
public function getSchedules($date = null) {
    $sql = "SELECT s.*, t.train_number, t.name 
            FROM schedules s 
            JOIN trains t ON s.train_id = t.train_id 
            WHERE s.available_seats > 0";
    
    if ($date) {
        $sql .= " AND DATE(s.departure_time) = :date";
    }

    $sql .= " ORDER BY s.departure_time ASC";

    $stmt = $this->db->prepare($sql);
    if ($date) {
        $stmt->bindParam(':date', $date);
    }
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_OBJ);
}
    public function getSchedule($schedule_id) {
        $sql = "SELECT s.*, t.train_number, t.name, t.total_seats
                FROM schedules s
                JOIN trains t ON s.train_id = t.train_id
                WHERE s.schedule_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $schedule_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function updateAvailableSeats($schedule_id, $change) {
        $sql = "UPDATE schedules 
                SET available_seats = available_seats + :change 
                WHERE schedule_id = :id AND available_seats + :change >= 0";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':change', $change, PDO::PARAM_INT);
        $stmt->bindParam(':id', $schedule_id);
        return $stmt->execute();
    }
}