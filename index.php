<?php
include "config.php";

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = $conn->query("SELECT * FROM posts WHERE user_id = $user_id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="index-page">

<h1 class="main-title">Your Blog Workspace</h1>

<div class="dashboard-container">

    <h2 class="user-title">
        Welcome, <?php echo $_SESSION['username']; ?> 👋
    </h2>

    <div class="top-links">
        <a href="create.php" class="top-btn">Add New Post</a>
        <a href="logout.php" class="top-btn logout">Logout</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Content</th>
            <th>Action</th>
        </tr>

        <?php 
        $serial=1;
        while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $serial++; ?></td>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['content']; ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="delete-btn">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>
