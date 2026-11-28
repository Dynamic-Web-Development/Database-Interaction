<?php
session_start();
unset($_SESSION['user']);
$_SESSION['msg'] = 'You have logged out.';
header('Location: ./index.php');
exit;
