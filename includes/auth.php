<?php
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

function is_admin(): bool
{
    return ($_SESSION['admin_logged_in'] ?? false) === true;
}

/** À appeler en tête de toute page d'administration, avant tout traitement. */
function require_admin(): void
{
    if (!is_admin()) {
        header('Location: login.php');
        exit;
    }
}
