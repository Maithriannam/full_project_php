<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

require_once 'includes/db.php';

// Add Post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_post'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $sql = "INSERT INTO posts (title, content) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $title, $content);
    $stmt->execute();
    $stmt->close();
    header('Location: manage_posts.php');
    exit;
}

// Edit Post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_post'])) {
    $postId = $_POST['id'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $sql = "UPDATE posts SET title = ?, content = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $title, $content, $postId);
    $stmt->execute();
    $stmt->close();
    header('Location: manage_posts.php');
    exit;
}

// Delete Post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_post'])) {
    $postId = $_POST['id'];
    $sql = "DELETE FROM posts WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    $stmt->close();
    header('Location: manage_posts.php');
    exit;
}

$sql = "SELECT id, title, content FROM posts ORDER BY id DESC";
$result = $conn->query($sql);
$posts = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $posts[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7f6;
        }
        .navbar {
            background-color: #2c3e50;
        }
        .hero-section {
            background: linear-gradient(rgba(44, 62, 80, 0.7), rgba(44, 62, 80, 0.7)), url('https://picsum.photos/1200/500?grayscale') no-repeat center center;
            background-size: cover;
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            padding: 8rem 0;
            position: relative;
        }
        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
        }
        .post-card {
            border: none;
            border-radius: 10px;
            background-color: #ffffff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }
        .post-card .card-header {
            background-color: #34495e;
            color: white;
            font-weight: 600;
        }
        .post-card .card-body {
            padding: 2rem;
        }
        .post-card .card-title {
            color: #2c3e50;
            font-weight: 600;
        }
        .post-card .card-text {
            color: #7f8c8d;
        }
        .button-group {
            display: flex;
            gap: 10px;
        }
        footer {
            background-color: #2c3e50;
            color: #ecf0f1;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">My Cute Blog 💖</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero-section text-center d-flex align-items-center justify-content-center">
        <div class="hero-content">
            <h1 class="fw-bold">Admin Panel</h1>
            <p class="lead text-white-50">Manage your blog posts from here.</p>
            <a href="index.php" class="btn btn-secondary mt-3">Back to Homepage</a>
        </div>
    </div>

    <div class="container my-5">
        <div class="card post-card shadow-sm">
            <div class="card-header">
                <h4>Add New Post</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="manage_posts.php">
                    <input type="hidden" name="add_post">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="content" class="form-label">Content</label>
                        <textarea class="form-control" id="content" name="content" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" id="addPostBtn">Add Post</button>
                </form>
            </div>
        </div>

        <h3 class="mt-5 mb-4 text-secondary">Existing Posts</h3>
        <?php if (!empty($posts)): ?>
            <?php foreach ($posts as $post): ?>
                <div class="card post-card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Post #<?php echo $post['id']; ?>: <?php echo htmlspecialchars($post['title']); ?></h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="manage_posts.php">
                            <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                            <div class="mb-3">
                                <label for="edit-title-<?php echo $post['id']; ?>" class="form-label">Title</label>
                                <input type="text" class="form-control" id="edit-title-<?php echo $post['id']; ?>" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit-content-<?php echo $post['id']; ?>" class="form-label">Content</label>
                                <textarea class="form-control" id="edit-content-<?php echo $post['id']; ?>" name="content" rows="5" required><?php echo htmlspecialchars($post['content']); ?></textarea>
                            </div>
                            <div class="button-group">
                                <button type="submit" name="edit_post" class="btn btn-warning">Edit Post</button>
                                <form method="POST" action="manage_posts.php" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                    <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                                    <button type="submit" name="delete_post" class="btn btn-danger">Delete Post</button>
                                </form>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info">No posts to display.</div>
        <?php endif; ?>
    </div>

    <footer class="py-4 mt-auto">
        <div class="container text-center">
            <p class="m-0">&copy; 2025 My Cute Blog. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>