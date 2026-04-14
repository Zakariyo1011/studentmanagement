<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['usertype'] != "admin") {
    header("location:login.php");
    exit();
}

/* DATABASE CONNECTION */
$conn = mysqli_connect("127.0.0.1", "root", "", "studentcollege");
if (!$conn) {
    die("Database connection failed");
}

/* ADD TEACHER */
if (isset($_POST['add_teacher'])) {

    $name = $_POST['name'];
    $description = $_POST['description'];

    $file_name = $_FILES['image']['name'];
    $tmp_name  = $_FILES['image']['tmp_name'];

    $folder = "image/";

    // create folder if not exists
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $destination = $folder . $file_name;

    if (move_uploaded_file($tmp_name, $destination)) {

        $sql = "INSERT INTO teacher (name, description, image)
                VALUES ('$name', '$description', '$destination')";

        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Teacher added successfully";
            header("location:add_teacher.php");
            exit();
        } else {
            echo "Database insert failed";
        }

    } else {
        echo "Image upload failed";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Teacher</title>
    <?php include 'admin_css.php'; ?>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> <!-- For icons -->
    <style>
        .div_deg {
            background: skyblue;
            width: 400px;
            padding: 20px;
            margin: 30px auto;
        }
        label {
            display: inline-block;
            width: 120px;
        }
    </style>
</head>

<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content">
    <center>
        <h1>Add Teacher</h1>

        <form class="div_deg" method="POST" enctype="multipart/form-data">
            <div>
                <label>Name</label>
                <input type="text" name="name" required>
            </div><br>

            <div>
                <label>Description</label>
                <textarea name="description" required></textarea>
            </div><br>

            <div>
                <label>Image</label>
                <input type="file" name="image" required>
            </div><br>

            <div>
                <input type="submit" name="add_teacher" class="btn btn-primary" value="Add Teacher">
            </div>
        </form>
    </center>
</div>

</body>
</html>
