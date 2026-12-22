<?php
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#contact'); exit;
}
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$service = trim($_POST['service'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $service === '' || $message === '' ||
    mb_strlen($name) > 100 || mb_strlen($email) > 190 || mb_strlen($message) > 5000) {
    header('Location: index.php?error=1#contact'); exit;
}

try {
    $stmt = $pdo->prepare('INSERT INTO inquiries (name, email, service, message) VALUES (:name, :email, :service, :message)');
    $stmt->execute(['name'=>$name, 'email'=>$email, 'service'=>$service, 'message'=>$message]);
    header('Location: index.php?sent=1#contact'); exit;
} catch (PDOException $e) {
    error_log($e->getMessage());
    header('Location: index.php?error=1#contact'); exit;
}
