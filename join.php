<?php

include 'db.php'; 

if (!$conn) {
    die("Database connection failed. Please check db.php.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect data (Using PHONE, not Email)
    $name = $conn->real_escape_string($_POST['name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $dept = $conn->real_escape_string($_POST['department']);
    $year = $conn->real_escape_string($_POST['year']);

    // Prepare statement for PHONE column
    $stmt = $conn->prepare("INSERT INTO members (full_name, phone, department, study_year) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $name, $phone, $dept, $year);

    // Use Try-Catch to handle errors gracefully
    try {
        if ($stmt->execute()) {
            // SUCCESS - Show Beautiful SweetAlert
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                    Swal.fire({
                        title: 'Success!',
                        text: 'Thank you " . $name . "! You have successfully joined.',
                        icon: 'success',
                        confirmButtonColor: '#2c3e50',
                        confirmButtonText: 'Go to Home'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href='index.html';
                        }
                    });
                  </script>";
        }
    } catch (mysqli_sql_exception $e) {
        // ERROR HANDLING - Check if it's a Duplicate Phone Number
        if ($e->getCode() == 1062) {
            // Show Beautiful Error Alert
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                    Swal.fire({
                        title: 'Oops...',
                        text: 'This phone number is already registered!',
                        icon: 'error',
                        confirmButtonColor: '#e74c3c',
                        confirmButtonText: 'Try Again'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href='join.html';
                        }
                    });
                  </script>";
        } else {
            echo "Database Error: " . $e->getMessage();
        }
    }

    $stmt->close();
    $conn->close();
}
?>