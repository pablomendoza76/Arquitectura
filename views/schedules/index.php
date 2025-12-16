<?php
/**
 * Vista: Lista de Horarios
 *
 * CLIENTE: Esta vista se renderiza en el navegador del usuario.
 * Muestra los datos que el SERVIDOR envió después de procesar la petición.
 */

require_once __DIR__ . '/../layouts/header.php';
?>

<h2>🏋️ Gestión de Horarios</h2>

<!-- CLIENTE: Botón que envía petición GET al SERVIDOR -->
<div class="actions">
    <a href="/index.php?controller=schedule&action=create" class="btn btn-primary">➕ Nuevo Horario</a>
</div>

<!-- Filtros -->
<div style="margin-bottom: 1.5rem; padding: 1rem; background-color: var(--bg-secondary); border-radius: 4px;">
    <form method="GET" action="/index.php" style="display: flex; gap: 1rem; align-items: center;">
        <input type="hidden" name="controller" value="schedule">
        <input type="hidden" name="action" value="byDate">
        <label for="date" style="margin: 0;">Ver horarios del día:</label>
        <input type="date" id="date" name="date" value="<?php echo date('Y-m-d'); ?>" style="padding: 0.5rem; border: 1px solid var(--border-color); border-radius: 4px;">
        <button type="submit" class="btn btn-secondary">Filtrar</button>
    </form>
</div>

<!-- CLIENTE: Tabla que muestra datos recibidos del SERVIDOR -->
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Miembro</th>
            <th>Clase</th>
            <th>Instructor</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($schedules)): ?>
            <tr>
                <td colspan="8" class="text-center">No hay horarios registrados</td>
            </tr>
        <?php else: ?>
            <?php foreach ($schedules as $schedule): ?>
                <tr>
                    <td><?php echo htmlspecialchars($schedule['id']); ?></td>
                    <td><?php echo htmlspecialchars($schedule['member_name']); ?></td>
                    <td><?php echo htmlspecialchars($schedule['class_name']); ?></td>
                    <td><?php echo htmlspecialchars($schedule['instructor']); ?></td>
                    <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($schedule['schedule_date']))); ?></td>
                    <td><?php echo htmlspecialchars(date('H:i', strtotime($schedule['schedule_time']))); ?></td>
                    <td>
                        <span class="badge badge-<?php echo $schedule['status'] === 'confirmed' ? 'success' : 'warning'; ?>">
                            <?php echo ucfirst($schedule['status']); ?>
                        </span>
                    </td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=schedule&action=edit&id=<?php echo $schedule['id']; ?>"
                           class="btn btn-sm">Editar</a>
                        <a href="/index.php?controller=schedule&action=delete&id=<?php echo $schedule['id']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('¿Está seguro de que desea eliminar este horario?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>