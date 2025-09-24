<?php
session_start();
include("db.php");

if($_SESSION['role']!='admin') die("Access denied");

echo "<h2>Admin Panel</h2>";

// Show all users
$res = $conn->query("SELECT * FROM users");
echo "<h3>Users</h3><table border=1><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>";
while($row=$res->fetch_assoc()) {
    echo "<tr><td>{$row['id']}</td><td>{$row['username']}</td><td>{$row['email']}</td><td>{$row['role']}</td></tr>";
}
echo "</table>";

// Show all comments
$res = $conn->query("SELECT c.id,u.username,c.comment FROM comments c JOIN users u ON c.user_id=u.id");
echo "<h3>Comments</h3><table border=1><tr><th>ID</th><th>User</th><th>Comment</th></tr>";
while($row=$res->fetch_assoc()) {
    echo "<tr><td>{$row['id']}</td><td>{$row['username']}</td><td>{$row['comment']}</td></tr>";
}
echo "</table>";
?>
