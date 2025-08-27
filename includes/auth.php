<?php
session_start();

// Redirect if not logged in
function checkLogin()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

// Redirect if not admin
function checkAdmin()
{
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header("Location: ../login.php");
        exit();
    }
}

// Get current user ID
function currentUserId()
{
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
}

// Get current user role
function currentUserRole()
{
    return isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';
}
