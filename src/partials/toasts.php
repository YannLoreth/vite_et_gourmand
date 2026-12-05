<?php

$message_toast = $_SESSION['message_toast'] ?? null;
unset($_SESSION['message_toast']);

if ($message_toast != null):

?>
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div class="toast toast-vg align-items-center" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <?= htmlspecialchars($message_toast) ?>
                </div>
                <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="fermer"></button>
            </div>
        </div>
    </div>

<?php endif; ?>