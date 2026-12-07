<?php
require 'includes/init.php';

// The token stops other websites from logging the user out
if (hash_equals(csrf_token(), (string) ($_GET['token'] ?? ''))) {
    $_SESSION = [];
    session_destroy();
}
redirect('login.php');
