<?php
require_once __DIR__ . '/config.php';

/** Échappement HTML. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Valeur PHP passée en argument JavaScript dans un attribut HTML (onclick). */
function js_attr(mixed $value): string
{
    return e(json_encode($value, JSON_UNESCAPED_UNICODE));
}

/** Champ de formulaire : toujours une chaîne, même si un tableau est envoyé. */
function post(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

/**
 * Adresse d'une image produit : lien web tel quel, sinon fichier de uploads/.
 * $base vaut '../' depuis le dossier admin/.
 */
function image_url(?string $image, string $base = ''): string
{
    if ($image && preg_match('#^https?://#i', $image)) {
        return $image;
    }
    if ($image && is_file(UPLOAD_DIR . basename($image))) {
        return $base . 'uploads/' . rawurlencode(basename($image));
    }
    return $base . 'assets/img/logo.png';
}

/** Enregistre l'image envoyée. Renvoie le nom du fichier, null si aucun envoi, false si refusé. */
function upload_image(string $field): string|false|null
{
    $file = $_FILES[$field] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $info  = getimagesize($file['tmp_name']);   // vérifie le contenu, pas seulement l'extension
    if (!$info || !isset($types[$info['mime']])) {
        return false;
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    $name = uniqid('img_', true) . '.' . $types[$info['mime']];
    return move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $name) ? $name : false;
}

/** Supprime une image de uploads/ (sans effet sur les liens web). */
function delete_image(?string $image): void
{
    if ($image && !preg_match('#^https?://#i', $image) && is_file(UPLOAD_DIR . basename($image))) {
        unlink(UPLOAD_DIR . basename($image));
    }
}
