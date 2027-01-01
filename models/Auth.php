<?php

function findLoginAccount(string $login): ?array
{
    $conn = getConnection();
    $email = strtolower($login);

    $stmt = mysqli_prepare($conn,
        "SELECT user_id, full_name, username, email, password_hash, role, status
         FROM users WHERE username = ? OR email = ?");
    mysqli_stmt_bind_param($stmt, "ss", $login, $email);
    mysqli_stmt_execute($stmt);
    $account = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    return $account ?: null;
}
