<?php

require dirname(__DIR__) . '/app/bootstrap.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$mode = ($_GET['mode'] ?? $_POST['mode'] ?? 'login') === 'signup' ? 'signup' : 'login';
$email = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mysqli = database();
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($mode === 'signup') {
        if ($username === '' || strlen($username) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100 || strlen($password) < 8) {
            $error = 'Enter a name, a valid email address, and a password with at least 8 characters.';
        } else {
            $check = $mysqli->prepare('SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1');
            $check->bind_param('ss', $email, $username);
            $check->execute();
            $exists = $check->get_result()->fetch_assoc();
            $check->close();

            if ($exists) {
                $error = 'An account with that email or username already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                // Public signup always creates a regular client account; role is never read from the request.
                $role = 'client';
                $statement = $mysqli->prepare('INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)');
                $statement->bind_param('ssss', $username, $email, $hash, $role);
                $statement->execute();
                $userId = $statement->insert_id;
                $statement->close();

                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $userId;
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $role;
                header('Location: index.php');
                exit;
            }
        }
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Enter a valid email address and password.';
    } else {
        $statement = $mysqli->prepare('SELECT id, username, password, role FROM users WHERE email = ? LIMIT 1');
        $statement->bind_param('s', $email);
        $statement->execute();
        $user = $statement->get_result()->fetch_assoc();
        $statement->close();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header('Location: index.php');
            exit;
        }

        $error = 'Email or password is incorrect.';
    }
}

$title = $mode === 'signup' ? 'Create account' : 'Log in';

require dirname(__DIR__) . '/app/views/login.php';
