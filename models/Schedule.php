<?php
/**
 * Modelo de Horarios (Schedules)
 * 
 * Este modelo maneja el acceso a datos para la gestión de horarios.
 * Permite asignar miembros a clases en fechas y horas específicas.
 */

require_once __DIR__ . '/../config/database.php';

class Schedule {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Obtiene todos los horarios con información de miembros y clases
     */
    public function getAll() {
        $query = "SELECT s.*, m.name as member_name, m.email as member_email, 
                         c.name as class_name, c.instructor, c.schedule_time as class_time
                  FROM schedules s
                  JOIN members m ON s.member_id = m.id
                  JOIN classes c ON s.class_id = c.id
                  ORDER BY s.schedule_date DESC, s.schedule_time DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Obtiene un horario por ID
     */
    public function getById($id) {
        $query = "SELECT s.*, m.name as member_name, m.email as member_email, 
                         c.name as class_name, c.instructor, c.schedule_time as class_time
                  FROM schedules s
                  JOIN members m ON s.member_id = m.id
                  JOIN classes c ON s.class_id = c.id
                  WHERE s.id = ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Obtiene horarios por fecha
     */
    public function getByDate($date) {
        $query = "SELECT s.*, m.name as member_name, m.email as member_email, 
                         c.name as class_name, c.instructor, c.schedule_time as class_time
                  FROM schedules s
                  JOIN members m ON s.member_id = m.id
                  JOIN classes c ON s.class_id = c.id
                  WHERE s.schedule_date = ?
                  ORDER BY s.schedule_time ASC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Obtiene horarios por miembro
     */
    public function getByMember($memberId) {
        $query = "SELECT s.*, c.name as class_name, c.instructor, c.schedule_time as class_time
                  FROM schedules s
                  JOIN classes c ON s.class_id = c.id
                  WHERE s.member_id = ? AND s.status = 'confirmed'
                  ORDER BY s.schedule_date DESC, s.schedule_time DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$memberId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Crea un nuevo horario
     */
    public function create($data) {
        $query = "INSERT INTO schedules (member_id, class_id, schedule_date, schedule_time, status, notes) 
                  VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            $data['member_id'],
            $data['class_id'],
            $data['schedule_date'],
            $data['schedule_time'],
            $data['status'] ?? 'confirmed',
            $data['notes'] ?? null
        ]);
    }
    
    /**
     * Actualiza un horario
     */
    public function update($id, $data) {
        $query = "UPDATE schedules SET 
                  member_id = ?, class_id = ?, schedule_date = ?, schedule_time = ?, 
                  status = ?, notes = ?
                  WHERE id = ?";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute([
            $data['member_id'],
            $data['class_id'],
            $data['schedule_date'],
            $data['schedule_time'],
            $data['status'],
            $data['notes'] ?? null,
            $id
        ]);
    }
    
    /**
     * Elimina un horario
     */
    public function delete($id) {
        $query = "DELETE FROM schedules WHERE id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
    
    /**
     * Verifica si un horario está disponible (no excede capacidad)
     */
    public function isScheduleAvailable($classId, $date, $time) {
        // Obtener capacidad de la clase
        $query = "SELECT capacity FROM classes WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$classId]);
        $class = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$class) return false;
        
        // Contar horarios confirmados para esa clase, fecha y hora
        $query = "SELECT COUNT(*) as count FROM schedules 
                  WHERE class_id = ? AND schedule_date = ? AND schedule_time = ? AND status = 'confirmed'";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$classId, $date, $time]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result['count'] < $class['capacity'];
    }
    
    /**
     * Obtiene miembros disponibles para un horario
     */
    public function getAvailableMembers($classId, $date, $time) {
        $query = "SELECT m.id, m.name, m.email 
                  FROM members m
                  WHERE m.status = 'active'
                  AND m.id NOT IN (
                      SELECT s.member_id FROM schedules s 
                      WHERE s.class_id = ? AND s.schedule_date = ? AND s.schedule_time = ? AND s.status = 'confirmed'
                  )
                  ORDER BY m.name";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$classId, $date, $time]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}