<?php
// Start the session
session_start();
include 'includes/dbh-inc.php'; // Include your database connection file

// Default avatar
$avatar = 'images/image-removebg-preview.png';

// Check if the user is logged in
if (file_exists('includes/session-inc.php')) {
    include 'includes/session-inc.php';
    include 'includes/avatar-inc.php';
}

// Set the number of posts per page
$postsPerPage = 6;

// Get the current page number from the query string, default to 1 if not set
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}

// Calculate the offset for the SQL query
$offset = ($page - 1) * $postsPerPage;

// Get the search term if provided
$searchTerm = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// Fetch the total number of posts
$totalPostsSql = "SELECT COUNT(*) AS total FROM posts";
if ($searchTerm) {
    $totalPostsSql .= " WHERE title LIKE '%$searchTerm%' OR content LIKE '%$searchTerm%' OR category LIKE '%$searchTerm%'";
}
$totalPostsResult = $conn->query($totalPostsSql);
$totalPostsRow = $totalPostsResult->fetch_assoc();
$totalPosts = $totalPostsRow['total'];

// Fetch posts for the current page
$sql = "SELECT posts.*, users.username, users.avatar FROM posts 
        JOIN users ON posts.user_id = users.id ";
if ($searchTerm) {
    $sql .= "WHERE posts.title LIKE '%$searchTerm%' OR posts.content LIKE '%$searchTerm%' OR posts.category LIKE '%$searchTerm%' ";
}
$sql .= "ORDER BY posts.created_at DESC 
        LIMIT $postsPerPage OFFSET $offset";
$result = $conn->query($sql);

$posts = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $posts[] = $row;
    }
}

// Calculate the total number of pages
$totalPages = ceil($totalPosts / $postsPerPage);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMGT FINAL PROJECT</title>
    <link rel="stylesheet" href="./styles.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rethink+Sans:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Exa:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Exa:wght@100..900&family=Martian+Mono:wght@100..800&family=Rethink+Sans:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">



</head>
<body>
    <nav>
        <div class="container nav_container">
            <div class="logo_container">
                <img src="images/image-removebg-preview.png" alt="Logo" class="nav_logo_img">
                <a href="index.php" class="nav_logo">GIZMOVERSE</a>
            </div>
            <ul class="nav_items">
                <li><a href="blog.php">Blog</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li class="nav_profile">
                <div class="avatar">
                        <img src="<?php echo htmlspecialchars($avatar); ?>" alt="Avatar">
                    </div>
                    <ul>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li><a href="logout.php">Logout</a></li>
                        <?php else: ?>
                            <li><a href="signin.php">Sign In</a></li>
                            <li><a href="signup.php">Register</a></li>
                        <?php endif; ?>
                    </ul>
                </li>
            </ul>
            <button id="open_nav-btn"><i class="uil uil-bars"></i></button>
            <button id="close_nav-btn"><i class="uil uil-multiply"></i></button>
        </div>
    </nav>

    <section class="search_bar">
        <form class="container search_bar-container" method="GET" action="">
            <div>
                <i class="uil uil-search"></i>
                <input type="search" name="search" placeholder="Search" value="<?php echo htmlspecialchars($searchTerm); ?>">
            </div>
            <button type="submit" class="btn">Go</button>
        </form>
    </section>

    <section class="posts">
        <div class="container post_container">
            <?php if (count($posts) > 0): ?>
                <?php foreach ($posts as $post): ?>
                    <article class="post">
                        <div class="post_thumbnail">
                            <img src="<?php echo htmlspecialchars($post['thumbnail']); ?>" alt="Post Thumbnail">
                        </div>
                        <div class="post_info">
                            <a href="category_post.php" class="category_button"><?php echo htmlspecialchars($post['category']); ?></a>
                            <h3 class="post_title">
                                <a href="post.php?id=<?php echo htmlspecialchars($post['id']); ?>">
                                    <?php echo htmlspecialchars($post['title']); ?>
                                </a>
                            </h3>
                            <p class="post_body">
                                <?php echo htmlspecialchars(substr($post['content'], 0, 150)) . '...'; ?>
                            </p>
                            <div class="post_author">
                                <div class="post_author-avatar">
                                    
                                    <img src="<?php echo htmlspecialchars($post['avatar']); ?>" alt="Author Avatar">
                                </div>
                                <div class="post_author-info">
                                    <h5 class="author_name">By: <?php echo htmlspecialchars($post['username']); ?></h5>
                                    <small class="small"><?php echo htmlspecialchars($post['created_at']); ?></small>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No posts found.</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Pagination Links -->
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?><?php echo $searchTerm ? '&search=' . urlencode($searchTerm) : ''; ?>" class="pagination_button">&laquo; Previous</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?php echo $i; ?><?php echo $searchTerm ? '&search=' . urlencode($searchTerm) : ''; ?>" class="pagination_button <?php echo $i == $page ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
            <a href="?page=<?php echo $page + 1; ?><?php echo $searchTerm ? '&search=' . urlencode($searchTerm) : ''; ?>" class="pagination_button">Next &raquo;</a>
        <?php endif; ?>
    </div>

    <section class="category_buttons">
        <div class="container category_buttons-container">
            <a href="category_post.php?category=Mobile Madness" class="category_button">Mobile Madness</a>
            <a href="category_post.php?category=Tips and Tricks" class="category_button">Tips and Tricks</a>
            <a href="category_post.php?category=Tech Communities" class="category_button">Tech Communities</a>
            <a href="category_post.php?category=Software Wonderland" class="category_button">Software Wonderland</a>
            <a href="category_post.php?category=Emerging Tech Spotlight" class="category_button">Emerging Tech Spotlight</a>
            <a href="category_post.php?category=Electronics Showcase" class="category_button">Electronics Showcase</a>
        </div>
    </section>

    <footer>
        <div class="footer_socials">
            <a href="https://youtube.com" target="_blank"><i class="uil uil-youtube"></i></a>
            <a href="https://facebook.com" target="_blank"><i class="uil uil-facebook-f"></i></a>
            <a href="https://instagram.com" target="_blank"><i class="uil uil-instagram-alt"></i></a>
            <a href="https://linkedin.com" target="_blank"><i class="uil uil-linkedin"></i></a>
            <a href="https://twitter.com" target="_blank"><i class="uil uil-twitter"></i></a>
        </div>
        <div class="container footer_container">
            <article>
                <h4>Categories</h4>
                <ul>
                    <li><a href="category_post.php?category=Mobile Madness" class="category_button">Mobile Madness</a></li>
                    <li><a href="category_post.php?category=Tips and Tricks" class="category_button">Tips and Tricks</a></li>
                    <li><a href="category_post.php?category=Tech Communities" class="category_button">Tech Communities</a></li>
                    <li><a href="category_post.php?category=Software Wonderland" class="category_button">Software Wonderland</a></li>
                    <li><a href="category_post.php?category=Emerging Tech Spotlight" class="category_button">Emerging Tech Spotlight</a></li>
                    <li><a href="category_post.php?category=Electronics Showcase" class="category_button">Electronics Showcase</a></li>
                </ul>
            </article>
            <article>
                <h4>Support</h4>
                <ul>
                    <li><a href="">Online Support</a></li>
                    <li><a href="">Call Numbers</a></li>
                    <li><a href="">Emails</a></li>
                    <li><a href="">Social Support</a></li>
                    <li><a href="">Location</a></li>
                </ul>
            </article>
            <article>
                <h4>Blog</h4>
                <ul>
                    <li><a href="">Safety</a></li>
                    <li><a href="">Recent</a></li>
                    <li><a href="">Repair</a></li>
                    <li><a href="">Respond</a></li>
                    <li><a href="">Categories</a></li>
                </ul>
            </article>
            <article>
                <h4>Permalinks</h4>
                <ul>
                    <li><a href="">Home</a></li>
                    <li><a href="">Blog</a></li>
                    <li><a href="">About</a></li>
                    <li><a href="">Services</a></li>
                    <li><a href="">Contact</a></li>
                </ul>
            </article>
        </div>
        <div class="footer_copyright">
            <small>Copyright &copy 2024 NEHEMIAH GARCIA</small>
        </div>
    </footer>

    <script src="main.js"></script>
</body>
</html>
