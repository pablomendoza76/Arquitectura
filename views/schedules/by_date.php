<?php
/**
 * Vista: Horarios por Fecha
 *
 * CLIENTE: Esta vista muestra los horarios agrupados por fecha
 */

require_once __DIR__ . '/../layouts/header.php';
?>

<h2>📅 Horarios del Día</h2>

<!-- Selector de fecha -->
<div style="margin-bottom: 1.5rem; text-align: center;">
    <form method="GET" action="/index.php" style="display: inline-block;">
        <input type="hidden" name="controller" value="schedule">
        <input type="hidden" name="action" value="byDate">
        <label for="date" style="margin-right: 10px;">Seleccionar fecha:</label>
        <input type="date" id="date" name="date" value="<?php echo $_GET['date'] ?? date('Y-m-d'); ?>" onchange="this.form.submit()" style="padding: 0.5rem; border: 1px solid var(--border-color); border-radius: 4px;">
    </form>
</div>

<!-- Lista de Horarios del Día -->
<table class="table">
    <thead>
        <tr>
            <th>Hora</th>
            <th>Clase</th>
            <th>Instructor</th>
            <th>Miembros Inscritos</th>
            <th>Capacidad</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $selectedDate = $_GET['date'] ?? date('Y-m-d');
        $classesForDate = [];

        // Agrupar horarios por clase y hora
        foreach ($schedules as $schedule) {
            $key = $schedule['class_id'] . '_' . $schedule['schedule_time'];
            if (!isset($classesForDate[$key])) {
                $classesForDate[$key] = [
                    'class_name' => $schedule['class_name'],
                    'instructor' => $schedule['instructor'],
                    'schedule_time' => $schedule['schedule_time'],
                    'members' => [],
                    'capacity' => 20 // Esto debería venir de la tabla classes
                ];
            }
            if ($schedule['status'] == 'confirmed') {
                $classesForDate[$key]['members'][] = $schedule['member_name'];
            }
        }

        if (empty($classesForDate)): ?>
            <tr>
                <td colspan="6" class="text-center">No hay clases programadas para esta fecha</td>
            </tr>
        <?php else: ?>
            <?php foreach ($classesForDate as $classData): ?>
                <tr>
                    <td><?php echo htmlspecialchars(date('H:i', strtotime($classData['schedule_time']))); ?></td>
                    <td><?php echo htmlspecialchars($classData['class_name']); ?></td>
                    <td><?php echo htmlspecialchars($classData['instructor']); ?></td>
                    <td>
                        <?php if (empty($classData['members'])): ?>
                            <span style="color: #6c757d; font-style: italic;">Sin miembros inscritos</span>
                        <?php else: ?>
                            <ul style="list-style: none; padding: 0; margin: 0;">
                                <?php foreach ($classData['members'] as $member): ?>
                                    <li style="padding: 2px 0;"><?php echo htmlspecialchars($member); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </td>
                    <td><?php echo count($classData['members']) . ' / ' . $classData['capacity']; ?></td>
                    <td>
                        <?php if (count($classData['members']) >= $classData['capacity']): ?>
                            <span class="badge" style="background-color: #fee2e2; color: #991b1b;">Completa</span>
                        <?php elseif (count($classData['members']) > 0): ?>
                            <span class="badge badge-success">Disponible</span>
                        <?php else: ?>
                            <span class="badge" style="background-color: #fef3c7; color: #92400e;">Vacía</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div class="actions">
    <a href="/index.php?controller=schedule&action=index" class="btn btn-secondary">← Volver a Todos</a>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>