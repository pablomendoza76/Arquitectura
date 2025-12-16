<?php
/**
 * Controlador de Horarios
 * 
 * Este controlador maneja las peticiones HTTP del CLIENTE para la gestión de horarios.
 * Permite asignar miembros a clases en fechas y horas específicas.
 */

require_once __DIR__ . '/../models/Schedule.php';
require_once __DIR__ . '/../models/Member.php';
require_once __DIR__ . '/../models/Class.php';

class ScheduleController {
    private $scheduleModel;
    private $memberModel;
    private $classModel;
    
    public function __construct() {
        $this->scheduleModel = new Schedule();
        $this->memberModel = new Member();
        $this->classModel = new ClassModel();
    }
    
    /**
     * Lista todos los horarios
     */
    public function index() {
        $schedules = $this->scheduleModel->getAll();
        $members = $this->memberModel->getAll();
        $classes = $this->classModel->getAll();
        
        require_once __DIR__ . '/../views/schedules/index.php';
    }
    
    /**
     * Muestra formulario para crear un nuevo horario
     */
    public function create() {
        $members = $this->memberModel->getAll();
        $classes = $this->classModel->getAll();
        $errors = [];
        
        require_once __DIR__ . '/../views/schedules/create.php';
    }
    
    /**
     * Procesa la creación de un nuevo horario
     */
    public function store() {
        $errors = $this->validate($_POST);
        
        if (empty($errors)) {
            // Verificar disponibilidad
            if (!$this->scheduleModel->isScheduleAvailable(
                $_POST['class_id'], 
                $_POST['schedule_date'], 
                $_POST['schedule_time']
            )) {
                $errors[] = 'La clase está llena para este horario.';
            } else {
                $data = [
                    'member_id' => $_POST['member_id'],
                    'class_id' => $_POST['class_id'],
                    'schedule_date' => $_POST['schedule_date'],
                    'schedule_time' => $_POST['schedule_time'],
                    'status' => $_POST['status'] ?? 'confirmed',
                    'notes' => $_POST['notes'] ?? null
                ];
                
                if ($this->scheduleModel->create($data)) {
                    header('Location: /index.php?controller=schedule&action=index&success=created');
                    exit;
                } else {
                    $errors[] = 'Error al crear el horario.';
                }
            }
        }
        
        $members = $this->memberModel->getAll();
        $classes = $this->classModel->getAll();
        require_once __DIR__ . '/../views/schedules/create.php';
    }
    
    /**
     * Muestra formulario para editar un horario
     */
    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /index.php?controller=schedule&action=index&error=not_found');
            exit;
        }
        
        $schedule = $this->scheduleModel->getById($id);
        if (!$schedule) {
            header('Location: /index.php?controller=schedule&action=index&error=not_found');
            exit;
        }
        
        $members = $this->memberModel->getAll();
        $classes = $this->classModel->getAll();
        $errors = [];
        
        require_once __DIR__ . '/../views/schedules/edit.php';
    }
    
    /**
     * Procesa la actualización de un horario
     */
    public function update() {
        $id = $_POST['id'] ?? null;
        if (!$id) {
            header('Location: /index.php?controller=schedule&action=index&error=not_found');
            exit;
        }
        
        $errors = $this->validate($_POST);
        
        if (empty($errors)) {
            $data = [
                'member_id' => $_POST['member_id'],
                'class_id' => $_POST['class_id'],
                'schedule_date' => $_POST['schedule_date'],
                'schedule_time' => $_POST['schedule_time'],
                'status' => $_POST['status'],
                'notes' => $_POST['notes'] ?? null
            ];
            
            if ($this->scheduleModel->update($id, $data)) {
                header('Location: /index.php?controller=schedule&action=index&success=updated');
                exit;
            } else {
                $errors[] = 'Error al actualizar el horario.';
            }
        }
        
        $schedule = $this->scheduleModel->getById($id);
        $members = $this->memberModel->getAll();
        $classes = $this->classModel->getAll();
        require_once __DIR__ . '/../views/schedules/edit.php';
    }
    
    /**
     * Elimina un horario
     */
    public function delete() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /index.php?controller=schedule&action=index&error=not_found');
            exit;
        }
        
        if ($this->scheduleModel->delete($id)) {
            header('Location: /index.php?controller=schedule&action=index&success=deleted');
            exit;
        } else {
            header('Location: /index.php?controller=schedule&action=index&error=delete_failed');
            exit;
        }
    }
    
    /**
     * Muestra horarios por fecha
     */
    public function byDate() {
        $date = $_GET['date'] ?? date('Y-m-d');
        $schedules = $this->scheduleModel->getByDate($date);
        
        require_once __DIR__ . '/../views/schedules/by_date.php';
    }
    
    /**
     * Obtiene miembros disponibles para un horario (AJAX)
     */
    public function getAvailableMembers() {
        $classId = $_GET['class_id'] ?? null;
        $date = $_GET['date'] ?? null;
        $time = $_GET['time'] ?? null;
        
        if (!$classId || !$date || !$time) {
            echo json_encode([]);
            exit;
        }
        
        $members = $this->scheduleModel->getAvailableMembers($classId, $date, $time);
        echo json_encode($members);
        exit;
    }
    
    /**
     * Valida los datos del formulario
     */
    private function validate($data) {
        $errors = [];
        
        if (empty($data['member_id'])) {
            $errors[] = 'Debe seleccionar un miembro.';
        }
        
        if (empty($data['class_id'])) {
            $errors[] = 'Debe seleccionar una clase.';
        }
        
        if (empty($data['schedule_date'])) {
            $errors[] = 'Debe seleccionar una fecha.';
        } elseif (strtotime($data['schedule_date']) < strtotime(date('Y-m-d'))) {
            $errors[] = 'La fecha no puede ser anterior a hoy.';
        }
        
        if (empty($data['schedule_time'])) {
            $errors[] = 'Debe seleccionar una hora.';
        }
        
        if (empty($data['status'])) {
            $errors[] = 'Debe seleccionar un estado.';
        }
        
        return $errors;
    }
}