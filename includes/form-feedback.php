<?php
// The page starts the session (before any output) when it needs one.
if (session_status() !== PHP_SESSION_ACTIVE) return;

if (!empty($_SESSION['form_feedback'])):
    $fb = $_SESSION['form_feedback'];
    unset($_SESSION['form_feedback']);
?>

<?php if (($fb['type'] ?? '') === 'success'): ?>
<div class="form-alert form-alert-success" id="form-feedback">
    <strong>✅ Success!</strong>
    <ul>
        <?php foreach ($fb['messages'] as $msg): ?>
            <li><?= htmlspecialchars($msg) ?></li>
        <?php endforeach; ?>
    </ul>
</div>

<?php elseif (($fb['type'] ?? '') === 'error'): ?>
<div class="form-alert form-alert-error" id="form-feedback">
    <strong>⚠️ Please fix the following:</strong>
    <ul>
        <?php foreach ($fb['messages'] as $msg): ?>
            <li><?= htmlspecialchars($msg) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<?php endif; ?>