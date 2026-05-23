
<?php

session_start();
// Include database connection
include 'includes/dbh-inc.php';

$avatar = 'images/image-removebg-preview.png';
// Include session handling
if (file_exists('includes/session-inc.php')) {
    include 'includes/session-inc.php';
    include 'includes/avatar-inc.php';
}

include 'includes/session-inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $category = $_POST['category'];
    $content = $_POST['content'];
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    // Handle file upload
    $target_dir = "postmedia/";
    $thumbnail = "";

    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
        $file_extension = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
        $unique_name = preg_replace('/[^A-Za-z0-9_\-]/', '_', $title) . "_{$user_id}_thumbnail.{$file_extension}";
        $target_file = $target_dir . $unique_name;
        
        if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $target_file)) {
            $thumbnail = $target_file;
        } else {
            echo "Error uploading file.";
            exit();
        }
    }

    $stmt = $conn->prepare("INSERT INTO posts (user_id, title, category, content, is_featured, thumbnail) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssis", $user_id, $title, $category, $content, $is_featured, $thumbnail);

    if ($stmt->execute()) {
        header("Location: blog.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Post</title>
    <link rel="stylesheet" href="./styles.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rethink+Sans:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Exa:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Exa:wght@100..900&family=Martian+Mono:wght@100..800&family=Rethink+Sans:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">



    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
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
                <li><a href="abouts.php">About</a></li>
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

    <section class="form_section">
        <div class="container form_section-container">
            <h2>Add Post</h2>
            <form action="add_post.php" method="POST" enctype="multipart/form-data">
                <input type="text" name="title" placeholder="Title" required>
                <select name="category" required>
                    <option value="Mobile Madness">Mobile Madness</option>
                    <option value="Tips and Tricks">Tips and Tricks</option>
                    <option value="Tech Communities">Tech Communities</option>
                    <option value="Software Wonderland">Software Wonderland</option>
                    <option value="Emerging Tech Spotlight">Emerging Tech Spotlight</option>
                    <option value="Electronics Showcase">Electronics Showcase</option>
                </select>
                <div class="form_control inline">
                    <input type="checkbox" id="is_featured" name="is_featured">
                    <label for="is_featured">Featured</label>
                </div>
                <textarea name="content" rows="8" placeholder="Body" required></textarea>
    
                <div class="form_control">
                    <label for="thumbnail">Add Thumbnail</label>
                    <input type="file" id="thumbnail" name="thumbnail">
                </div>
                <button type="submit" class="btn">Add Post</button>
            </form>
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
            <small>&copy; 2024 NEHEMIAH GARCIA</small>
        </div>
    </footer>
</body>
</html>