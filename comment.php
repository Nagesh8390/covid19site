<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id'])) exit;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $comment = $_POST['comment'];
    $sql = "INSERT INTO comments (user_id,comment) VALUES ('$user_id','$comment')";
    $conn->query($sql);
}
?>
