<?php
/**
 * Vista: Editar Horario
 *
 * CLIENTE: Formulario que captura datos del usuario y los envía al SERVIDOR
 */

require_once __DIR__ . '/../layouts/header.php';
?>

<h2>✏️ Editar Horario</h2>

<!-- CLIENTE: Formulario que envía datos al SERVIDOR mediante POST -->
<form method="POST" action="/index.php?controller=schedule&action=update" class="form">
    <input type="hidden" name="controller" value="schedule">
    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="<?php echo $schedule['id']; ?>">

    <!-- Mostrar errores -->
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
        <div class="form-group">
            <label for="member_id">Miembro *</label>
            <select id="member_id" name="member_id" required>
                <option value="">Seleccionar miembro...</option>
                <?php foreach ($members as $member): ?>
                    <option value="<?php echo $member['id']; ?>"
                            <?php echo ($schedule['member_id'] == $member['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($member['name'] . ' (' . $member['email'] . ')'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="class_id">Clase *</label>
            <select id="class_id" name="class_id" required onchange="updateTime()">
                <option value="">Seleccionar clase...</option>
                <?php foreach ($classes as $class): ?>
                    <option value="<?php echo $class['id']; ?>"
                            data-time="<?php echo $class['schedule_time']; ?>"
                            <?php echo ($schedule['class_id'] == $class['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($class['name'] . ' - ' . $class['instructor']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
        <div class="form-group">
            <label for="schedule_date">Fecha *</label>
            <input type="date" id="schedule_date" name="schedule_date"
                   value="<?php echo $schedule['schedule_date']; ?>"
                   required min="<?php echo date('Y-m-d'); ?>">
        </div>

        <div class="form-group">
            <label for="schedule_time">Hora *</label>
            <input type="time" id="schedule_time" name="schedule_time"
                   value="<?php echo $schedule['schedule_time']; ?>" required>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
        <div class="form-group">
            <label for="status">Estado *</label>
            <select id="status" name="status" required>
                <option value="confirmed" <?php echo ($schedule['status'] == 'confirmed') ? 'selected' : ''; ?>>Confirmado</option>
                <option value="pending" <?php echo ($schedule['status'] == 'pending') ? 'selected' : ''; ?>>Pendiente</option>
                <option value="cancelled" <?php echo ($schedule['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelado</option>
            </select>
        </div>

        <div class="form-group">
            <label for="notes">Notas</label>
            <textarea id="notes" name="notes" rows="3"><?php echo htmlspecialchars($schedule['notes'] ?? ''); ?></textarea>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar Horario</button>
        <a href="/index.php?controller=schedule&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<script>
function updateTime() {
    const selectedOption = document.getElementById('class_id').options[document.getElementById('class_id').selectedIndex];
    const classTime = selectedOption.getAttribute('data-time');
    if (classTime) {
        document.getElementById('schedule_time').value = classTime;
    }
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>