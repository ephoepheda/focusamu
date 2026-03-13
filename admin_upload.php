<?php
session_start();
// Security Check
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

 $message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $file = $_FILES['file'];
    $fileName = $file['name'];
    $fileTmpName = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileError = $file['error'];
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // Allowed extensions
    $allowed = array("jpg", "jpeg", "png", "pdf", "mp4", "mov");

    if (in_array($fileType, $allowed)) {
        if ($fileError === 0) {
            // Max 50MB limit (InfinityFree limits)
            if ($fileSize < 50000000) {
                // Unique name to prevent overwriting
                $fileNameNew = uniqid('', true) . "." . $fileType;
                $fileDestination = 'uploads/' . $fileNameNew;
                
                // Determine file type category
                if ($fileType == 'pdf') $type = 'pdf';
                elseif (in_array($fileType, array("jpg", "jpeg", "png"))) $type = 'image';
                else $type = 'video';

                if (move_uploaded_file($fileTmpName, $fileDestination)) {
                    $sql = "INSERT INTO resources (title, file_name, file_path, file_type) VALUES ('$fileName', '$fileNameNew', '$fileDestination', '$type')";
                    if ($conn->query($sql) === TRUE) {
                        $message = "<div class='alert alert-success'>File uploaded successfully!</div>";
                    } else {
                        $message = "Database Error: " . $conn->error;
                    }
                } else {
                    $message = "Failed to move file.";
                }
            } else {
                $message = "File is too large (Max 50MB).";
            }
        } else {
            $message = "There was an error uploading your file.";
        }
    } else {
        $message = "Invalid file type. Only JPG, PNG, PDF, and MP4 allowed.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Upload - FOCUS AMU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="container mt-5">
    <h2>Upload Resources</h2>
    <p class="text-muted">Upload notes, photos, or videos for members.</p>
    <a href="admin.php" class="btn btn-secondary mb-3">Back to Admin Panel</a>

    <div class="card p-4 shadow">
        <?php echo $message; ?>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control" required placeholder="e.g. Week 1 Notes">
            </div>
            <div class="mb-3">
                <label>Choose File (Image, PDF, or Video)</label>
                <input type="file" name="file" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Upload File</button>
        </form>
    </div>
</body>
</html>