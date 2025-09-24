<?php
session_start();
include("db.php");

$res = $conn->query("SELECT c.comment, u.username, c.created_at 
                     FROM comments c JOIN users u ON c.user_id=u.id 
                     ORDER BY c.created_at DESC");
while($row = $res->fetch_assoc()) {
    echo "<p><b>{$row['username']}</b>: {$row['comment']} <i>({$row['created_at']})</i></p>";
}
?>
