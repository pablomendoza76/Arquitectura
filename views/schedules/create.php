<?php
/**
 * Vista: Crear Horario
 *
 * CLIENTE: Formulario que captura datos del usuario y los envía al SERVIDOR
 */

require_once __DIR__ . '/../layouts/header.php';
?>

<h2>➕ Nuevo Horario</h2>

<!-- CLIENTE: Formulario que envía datos al SERVIDOR mediante POST -->
<form method="POST" action="/index.php?controller=schedule&action=store" class="form">
    <input type="hidden" name="controller" value="schedule">
    <input type="hidden" name="action" value="store">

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
                            <?php echo (isset($_POST['member_id']) && $_POST['member_id'] == $member['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($member['name'] . ' (' . $member['email'] . ')'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="class_id">Clase *</label>
            <select id="class_id" name="class_id" required onchange="updateAvailableMembers()">
                <option value="">Seleccionar clase...</option>
                <?php foreach ($classes as $class): ?>
                    <option value="<?php echo $class['id']; ?>"
                            data-time="<?php echo $class['schedule_time']; ?>"
                            <?php echo (isset($_POST['class_id']) && $_POST['class_id'] == $class['id']) ? 'selected' : ''; ?>>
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
                   value="<?php echo $_POST['schedule_date'] ?? date('Y-m-d'); ?>"
                   required min="<?php echo date('Y-m-d'); ?>" onchange="updateAvailableMembers()">
        </div>

        <div class="form-group">
            <label for="schedule_time">Hora *</label>
            <input type="time" id="schedule_time" name="schedule_time"
                   value="<?php echo $_POST['schedule_time'] ?? ''; ?>"
                   required onchange="updateAvailableMembers()">
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
        <div class="form-group">
            <label for="status">Estado *</label>
            <select id="status" name="status" required>
                <option value="confirmed" <?php echo (isset($_POST['status']) && $_POST['status'] == 'confirmed') ? 'selected' : 'selected'; ?>>Confirmado</option>
                <option value="pending" <?php echo (isset($_POST['status']) && $_POST['status'] == 'pending') ? 'selected' : ''; ?>>Pendiente</option>
                <option value="cancelled" <?php echo (isset($_POST['status']) && $_POST['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelado</option>
            </select>
        </div>

        <div class="form-group">
            <label for="notes">Notas</label>
            <textarea id="notes" name="notes" rows="3"><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Crear Horario</button>
        <a href="/index.php?controller=schedule&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<script>
function updateAvailableMembers() {
    const classId = document.getElementById('class_id').value;
    const date = document.getElementById('schedule_date').value;
    const time = document.getElementById('schedule_time').value;

    if (classId && date && time) {
        fetch(`/index.php?controller=schedule&action=getAvailableMembers&class_id=${classId}&date=${date}&time=${time}`)
            .then(response => response.json())
            .then(data => {
                const memberSelect = document.getElementById('member_id');
                const currentValue = memberSelect.value;

                // Limpiar opciones excepto la primera
                memberSelect.innerHTML = '<option value="">Seleccionar miembro...</option>';

                data.forEach(member => {
                    const option = document.createElement('option');
                    option.value = member.id;
                    option.textContent = `${member.name} (${member.email})`;
                    if (member.id == currentValue) {
                        option.selected = true;
                    }
                    memberSelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error:', error));
    }
}

// Auto-fill time when class is selected
document.getElementById('class_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const classTime = selectedOption.getAttribute('data-time');
    if (classTime) {
        document.getElementById('schedule_time').value = classTime;
        updateAvailableMembers();
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>