<?php

$successMessage = $_SESSION['success'] ?? '';
unset($_SESSION['success']);
?>

<div id="snackbar" class="<?= $successMessage ? 'show' : '' ?>"><?= htmlspecialchars($successMessage) ?></div>

<script>

    snackbar = document.getElementById("snackbar");

    if (snackbar.classList.contains('show')) {
        setTimeout(function() {
            snackbar.className = snackbar.className.replace('show', '');
        }, 3000);
    }

</script>