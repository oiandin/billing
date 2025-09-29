<?php
if (isset($_SESSION['flash_message'])) :
?>
    <div class="alert alert-<?= htmlspecialchars($_SESSION['flash_type']); ?> alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($_SESSION['flash_message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php
    unset($_SESSION['flash_message']);
    unset($_SESSION['flash_type']);
endif;
?>