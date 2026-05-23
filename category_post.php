<?php
// Start session
session_start();
include 'includes/dbh-inc.php'; // Include your database connection file

// Default avatar
$avatar = 'images/image-removebg-preview.png';

// Check if the user is logged in
if (file_exists('includes/session-inc.php')) {
    include 'includes/session-inc.php';
    include 'includes/avatar-inc.php';
}

// Fetch the category from the URL if set
$category = isset($_GET['category']) ? $_GET['category'] : '';

// Fetch all posts from the database
if ($category) {
    $sql = "SELECT posts.*, users.username, users.avatar
    FROM posts 
    JOIN users ON posts.user_id = users.id 
    WHERE category = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $category);
} else {
    $sql = "SELECT posts.*, users.username, users.avatar 
            FROM posts 
            JOIN users ON posts.user_id = users.id";
    $stmt = $conn->prepare($sql);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GIZMOVERSE</title>
    <!--CUSTOM STYLESHEET-->
    <link rel="stylesheet" href="./styles.css">
    <!--ICONS-->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    <!--FONTS-->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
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
                <li><a href="signin.php">Signin</a></li>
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

    <header class="category_title">
        <h2><?php echo $category ? htmlspecialchars($category) : 'All Posts'; ?></h2>
    </header>

    <section class="posts">
        <div class="container post_container">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <article class="post">
                        <div class="post_thumbnail">
                            <img src="<?php echo htmlspecialchars($row['thumbnail']); ?>">
                        </div>
                        <div class="post_info">
                            <a href="category_post.php?category=<?php echo urlencode($row['category']); ?>" class="category_button"><?php echo htmlspecialchars($row['category']); ?></a>
                            <h3 class="post_title"> <a href="post.php?id=<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['title']); ?></a></h3>
                            <p class="post_body">
                                <?php echo htmlspecialchars(substr($row['content'], 0, 150)) . '...'; ?>
                            </p>
                            <div class="post_author"> 
                                <div class="post_author-avatar">
                                    <img src="<?php echo htmlspecialchars($row['avatar']); ?>">
                                </div>
                                <div class="post_author-info">
                                    <h5 class="author_name">By: <?php echo htmlspecialchars($row['username']); ?></h5>
                                    <small class="small"><?php echo date('F d, Y - h:iA', strtotime($row['created_at'])); ?></small>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No posts available.</p>
            <?php endif; ?>
        </div>
    </section>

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
                <h4>Categories</h4>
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

    <script src="main.js"> </script>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
