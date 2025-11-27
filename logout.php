<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Logout user
$result = logoutUser();

// Redirect to login page with message
redirectWithMessage('login.php', $result['message'], 'success');
?>

