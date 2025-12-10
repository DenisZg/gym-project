<?php
/**
 * User Logout Handler
 */

require_once __DIR__ . '/../php/auth.php';

// Logout user
logoutUser();

// Redirect to homepage with success message
header('Location: index.php?message=logged_out');
exit();
?>