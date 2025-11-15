<?php
include("../includes/db/config.php");

if (session_start() !== PHP_SESSION_ACTIVE) {

}

function login_user(array $userRow): void
{
    $_SESSION['user_id'] = $userRow['user_id'];
    $_SESSION['user_name'] = $userRow['name'];
    $_SESSION['user_mail'] = $userRow['email'];

}


function is_guest(): bool
{
    return empty($_SESSION['user_id']);
}

function user_id(): ?int
{
    return $_SESSION['user_id'] ?? null;
}


?>