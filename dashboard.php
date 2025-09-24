<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<h1>Hello, <?php echo $_SESSION['username']; ?>!</h1>

<!-- Comment Form -->
<form id="commentForm">
    <textarea name="comment" required></textarea><br>
    <button type="submit">Post Comment</button>
</form>

<div id="comments"></div>

<script>
// Load comments dynamically
function loadComments() {
    $("#comments").load("fetch_comments.php");
}
loadComments();

// Post comment via AJAX
$("#commentForm").submit(function(e){
    e.preventDefault();
    $.post("comment.php", $(this).serialize(), function(){
        loadComments();
        $("#commentForm")[0].reset();
    });
});
</script>
</body>
</html>
