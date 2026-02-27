<?php
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$id = $_GET['id'];

/* Fetch post and check ownership */
$stmt = $conn->prepare("SELECT title, content, user_id FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$post = $result->fetch_assoc();

if (!$post) {
    die("Post not found");
}

if ($post['user_id'] != $user_id) {
    die("Unauthorized access");
}

/* Update post */
if (isset($_POST['update'])) {

    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $conn->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
    $stmt->bind_param("ssi", $title, $content, $id);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>

<h2>Edit Post</h2>

<form method="POST">
    Title:<br>
    <input type="text" name="title"
           value="<?php echo htmlspecialchars($post['title']); ?>" required><br><br>

    Content:<br>
    <textarea name="content" required><?php echo htmlspecialchars($post['content']); ?></textarea><br><br>

    <button name="update">Update</button>
</form>