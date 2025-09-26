<?php
// auth.php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit();
}
function is_admin() { return isset($_SESSION['role']) && $_SESSION['role'] === 'admin'; }
function is_teacher() { return isset($_SESSION['role']) && $_SESSION['role'] === 'teacher'; }
function is_student() { return isset($_SESSION['role']) && $_SESSION['role'] === 'student'; } 