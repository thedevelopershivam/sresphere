<?php

require_once __DIR__ . '/../../security.php';
require_once __DIR__ . '/connection.php';
app_session_start();

function login_redirect(string $error = 'Invalid email or password.'): void
{
    header('Location: ../login.php?error=' . rawurlencode($error));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    login_redirect();
}
verify_csrf();

$email = filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
$password = (string) ($_POST['password'] ?? '');
if (!$email || $password === '') {
    login_redirect();
}

$statement = mysqli_prepare($con, 'SELECT id, email, username, password, role FROM users WHERE email = ? LIMIT 1');
mysqli_stmt_bind_param($statement, 's', $email);
mysqli_stmt_execute($statement);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($statement)) ?: null;

// Existing accounts may have been created when the former login code removed
// punctuation before verification. Keep that one-time compatibility path while
// accepting passwords exactly as entered for all current accounts.
$legacyPassword = preg_replace('/[-+,"<>.\\/= &%$#@!~:|]/', '', $password);
$passwordMatches = $user && (
    password_verify($password, $user['password'])
    || ($legacyPassword !== $password && password_verify($legacyPassword, $user['password']))
);

if (!$user || !$passwordMatches || $user['role'] !== 'admin') {
    login_redirect();
}

session_regenerate_id(true);
$_SESSION['id'] = (int) $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];
$_SESSION['email'] = $user['email'];
header('Location: ../dashboard.php?success=' . rawurlencode('Login successful'));
exit;
