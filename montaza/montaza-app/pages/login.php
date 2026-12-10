<?php
declare(strict_types=1);

// Prijava samo PIN-om; uređaj se pamti 30 dana.
if (current_user()) {
    redirect(url());
}
$error = null;
if (is_post()) {
    csrf_check();
    $error = attempt_pin_login((string) ($_POST['pin'] ?? ''));
    if ($error === null) {
        redirect(url());
    }
}
view('login', ['title' => 'Prijava', 'error' => $error], false);
