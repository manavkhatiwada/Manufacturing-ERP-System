<?php 
include 'config.php'; 
$message = '';

if ($_POST && isset($_POST['action']) && $_POST['action'] == 'add') {
    $stmt
