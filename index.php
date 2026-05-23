<?php
// session_start() initializes session data
session_start();
include 'includes/dbh-inc.php'; // Include your database connection file

// Default avatar
$avatar = 'images/image-removebg-preview.png';

// Check if the user is logged in
if (file_exists('includes/session-inc.php')) {
    include 'includes/session-inc.php';
    include 'includes/avatar-inc.php';
}

$feature_sql = "SELECT posts.*, users.username, users.avatar
        FROM posts
        JOIN users ON posts.user_id = users.id
        WHERE posts.is_featured = 1 LIMIT 1";
$stmt = $conn->prepare($feature_sql);
$stmt->execute();
$featured_result = $stmt->get_result();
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMGT FINAL PROJECT</title>
    <!--CUSTOM STYLESHEET-->
    <link rel="stylesheet" href="./styles.css">
    <!--ICONS-->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    <!--FONTS-->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rethink+Sans:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Exa:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Exa:wght@100..900&family=Martian+Mono:wght@100..800&family=Rethink+Sans:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">



   
</head>

<!------------------------------------------------------------------------------------ NAV BAR----------------------------------------------------------- -->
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
</body>

<!------------------------------------------------------------------------------------ FEATURED ----------------------------------------------------------- -->
<?php
    if ($featured_result->num_rows > 0) {
    $fpost = $featured_result->fetch_assoc();
?>
<section class="featured">
    <div class="container featured_container">
        <div class="post_thumbnail">
            <img src="<?php echo $fpost['thumbnail']; ?>"> <!-- Assuming 'image_url' is the column name for the image path -->
        </div>

        <div class="post_info">
        <a href="category_post.php?category=<?php echo urlencode($fpost['category']); ?>" class="category_button"><?php echo htmlspecialchars($fpost['category']); ?></a> <!-- Assuming 'category' is the column name for the category -->
            <h2 class="post_title"><a href="post.php"><?php echo $fpost['title']; ?></a></h2> <!-- Assuming 'title' is the column name for the post title -->
            <p class="post_body"><?php echo htmlspecialchars(substr($fpost['content'], 0, 500)) . '...'; ?>

            <div class="post_author">
                <div class="post_author-avatar">
                    <img src="<?php echo $fpost['avatar']; ?>"> <!-- Assuming 'avatar' is the column name for the author's avatar -->
                </div> 

                <div class="post_author_info">
                    <h5 class="author_name">By: <?php echo $fpost['username']; ?></h5> <!-- Assuming 'username' is the column name for the author's username -->
                    <small><?php echo $fpost['created_at']; ?></small> <!-- Assuming 'created_at' is the column name for the post creation date -->
                </div>
            </div>
        </div>            
    </div>
</section>

<?php
} else {
 // If no featured posts are found, display a default message or content
 ?>
 <section class="featured">
     <div class="container featured_container">
         <div class="post_thumbnail">
             <img src="images/gizmo.jpg"> 
         </div>
 
         <div class="post_info">
             <a href="category_post.php" class="category_button">Category</a>
             <h2 class="post_title"><a href="post.php">NO FEATURED POST</a></h2> 
             <p class="post_body">NO FEATURED POST FOR TODAY</p> 
             <div class="post_author">
                 <div class="post_author-avatar">
                     <img src="images/gizmo.jpg"> 
                 </div> 
 
                 <div class="post_author_info">
                     <h5 class="author_name">By: GIZMOVERSE</h5> 
                     <small>Wala</small> 
                 </div>
             </div>            
         </div>
     </div>
 </section>
 <?php
 }
 ?>

    <!------------------------------------------------------------------------------------ MGA POSTS ----------------------------------------------------------- -->
 
    
    <section class="posts">
        <div class="container post_container">
            <?php if (count($posts) > 0): ?>
                <?php foreach ($posts as $post): ?>
                    <article class="post">
                        <div class="post_thumbnail">
                            <a href="post.php?id=<?php echo htmlspecialchars($post['id']); ?>">
                                <img src="<?php echo htmlspecialchars($post['thumbnail']); ?>" alt="Post Thumbnail">
                            </a>
                        </div>
                        <div class="post_info">
                        <a href="category_post.php?category=<?php echo urlencode($post['category']); ?>" class="category_button"><?php echo htmlspecialchars($post['category']); ?></a>
                            <h3 class="post_title">
                                <a href="post.php?id=<?php echo htmlspecialchars($post['id']); ?>">
                                    <?php echo htmlspecialchars($post['title']); ?>
                                </a>
                            </h3>
                            <p class="post_body">
                                <?php echo htmlspecialchars(substr($post['content'], 0, 150)) . '...'; ?>
                            </p>
                                <a href="post.php?id=<?php echo htmlspecialchars($post['id']); ?>">
 
                                </a>
                            </p>
                            <div class="post_author">
                                <div class="post_author-avatar">
                                    
                                    <img src="<?php echo htmlspecialchars($post['avatar']); ?>" alt="Author Avatar">
                                </div>
                                <div class="post_author-info">
                                    <a href="post.php?id=<?php echo htmlspecialchars($post['id']); ?>">
                                        <h5 class="author_name">By: <?php echo htmlspecialchars($post['username']); ?></h5>
                                        <small class="small"><?php echo htmlspecialchars($post['created_at']); ?></small>
                                    </a>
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


<!------------------------------------------------------------------------------------ CATEGORIED BUTTON ----------------------------------------------------------- -->
    c

<!------------------------------------------------------------------------------------ FOOTER ----------------------------------------------------------- -->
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
                    <li><a href="">Mobile Madness</a></li>
                    <li><a href="">Tech Tips & Tricks</a></li>
                    <li><a href="">Tech Communities</a></li>
                    <li><a href="">Software Wonderland</a></li>
                    <li><a href="">Emerging Tech Spotlight</a></li>
                    <li><a href="">Electronics Showcase</a></li>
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
