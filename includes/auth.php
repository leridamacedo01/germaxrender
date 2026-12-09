<?php

require_once __DIR__ . '/session.php';

function exigirAdmin(): void {

    if (empty($_SESSION['admin_id'])) {

        header('Location: admin-login.php');
        exit;

    }
}

function h($value): string {

    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}
