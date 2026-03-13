<?php
// --- DEBUGGING ENABLED ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db.php';

// --- THIS WAS MISSING ---
 $sql = "SELECT * FROM resources ORDER BY created_at DESC";
 $result = $conn->query($sql);
// -----------------------
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resources - FOCUS AMU</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <header>
        <h1>FOCUS AMU</h1>
        <div class="menu-toggle" id="mobile-menu"><i class="fas fa-bars"></i></div>
       <nav>
    <ul id="nav-list">
        <!-- MOVED TO TOP -->
        <li><a href="resources.php" style="color: var(--accent-color);">Resources</a></li>
        
        <li><a href="index.html">Home</a></li>
        <li><a href="index.html#about">About</a></li>
        <li><a href="index.html#programs">Programs</a></li>
        <li><a href="join.html">Join</a></li>
    </ul>
</nav>
    </header>

    <section class="container mt-5 mb-5">
        <div class="section-title">
            <h2>Fellowship Resources</h2>
            <p>Download notes, watch teachings, and view photos.</p>
        </div>

        <div class="row">
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<div class='col-12 col-md-6 col-lg-4 mb-4'>";
                    echo "<div class='card h-100 shadow-sm border-0'>";
                    echo "<div class='card-body d-flex flex-column'>";
                    
                    if ($row['file_type'] == 'image') {
                        echo "<img src='" . $row['file_path'] . "' class='card-img-top' alt='Resource'>";
                        echo "<a href='" . $row['file_path'] . "' target='_blank' class='btn btn-outline-primary mt-auto btn-sm w-100'>View Full Size</a>";
                    } elseif ($row['file_type'] == 'pdf') {
                        echo "<div class='text-center py-3 mb-3'><i class='fas fa-file-pdf fa-3x text-danger'></i></div>";
                        echo "<p class='text-muted'>PDF Document</p>";
                        echo "<a href='" . $row['file_path'] . "' download class='btn btn-primary mt-auto w-100'>Download PDF</a>";
                    } elseif ($row['file_type'] == 'video') {
                        echo "<video controls class='card-img-top' playsinline>";
                        echo "<source src='" . $row['file_path'] . "' type='video/mp4'>";
                        echo "Your browser does not support the video tag.";
                        echo "</video>";
                    }
                    
                    echo "<h5 class='card-title mt-2'>" . htmlspecialchars($row['title']) . "</h5>";
                    echo "<small class='text-muted'>Uploaded: " . date("M d, Y", strtotime($row['created_at'])) . "</small>";
                    echo "</div></div></div>";
                }
            } else {
                echo "<p class='text-center'>No resources available yet.</p>";
            }
            ?>
        </div>
    </section>

    <footer id="contact">
        <div class="social-icons">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-telegram"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fas fa-envelope"></i></a>
        </div>
        <p>© 2026 FOCUS AMU | Arba Minch University</p>
    </footer>

    <script>
        const mobileMenu = document.getElementById('mobile-menu');
        const navList = document.getElementById('nav-list');
        if(mobileMenu) {
            mobileMenu.addEventListener('click', () => {
                navList.classList.toggle('active');
                const icon = mobileMenu.querySelector('i');
                if(navList.classList.contains('active')) {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-times');
                } else {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            });
        }
    </script>
</body>
</html>