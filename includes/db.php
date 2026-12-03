<?php
require_once __DIR__ . '/config.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    http_response_code(503);
    exit('Base de données indisponible. Vérifiez que MySQL est démarré et que database/schema.sql a été importé.');
}

/** Requête préparée. $types suit la syntaxe de mysqli_stmt::bind_param. */
function query(mysqli $conn, string $sql, string $types = '', mixed ...$params): mysqli_result|bool
{
    $stmt = $conn->prepare($sql);
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    return $result === false ? true : $result;
}

/** Première colonne de la première ligne. */
function scalar(mysqli $conn, string $sql): mixed
{
    return query($conn, $sql)->fetch_row()[0] ?? 0;
}
