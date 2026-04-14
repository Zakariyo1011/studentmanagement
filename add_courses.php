<?php
session_start();

/* DATABASE CONNECTION */
$host = "127.0.0.1";
$user = "root";
$password = "";
$db = "studentcollege";

$data = mysqli_connect("127.0.0.1", $user, $password, $db);

if (!$data) {
    die("Connection failed: " . mysqli_connect_error());
}

/* ADD COURSE LOGIC */
if (isset($_POST['add_course'])) {

    $name       = $_POST['name'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];
    $coursename = $_POST['coursename'];

    /* EMPTY CHECK */
    if (empty($name) || empty($email) || empty($phone) || empty($coursename)) {
        echo "<script>alert('All fields are required');</script>";
    } else {

        /* CHECK DUPLICATE NAME ONLY */
        $check = "SELECT * FROM course WHERE name='$name'";
        $check_user = mysqli_query($data, $check);

        if (mysqli_num_rows($check_user) > 0) {

            echo "<script>alert('Username already exists');</script>";

        } else {

            /* INSERT DATA */
            $sql = "INSERT INTO course (name, email, phone, coursename)
                    VALUES ('$name', '$email', '$phone', '$coursename')";

            if (mysqli_query($data, $sql)) {
                echo "<script>alert('Course added successfully');</script>";
            } else {
                echo "<script>alert('Failed to add course');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Course</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> <!-- For icons -->

    <style type="text/css">
        form label {
            display: inline-block;
            width: 100px;
            text-align: right;
            padding: 10px;
        }

        .div_deg {
            background-color: skyblue;
            width: 400px;
            padding: 20px;
            margin: 30px auto;
        }
    </style>

    <?php include 'admin_css.php'; ?>
</head>

<body>

<?php include 'admin_sidebar.php'; ?>

<div class="content">
    <center>
        <h1>Add Course</h1>

      <form class="div_deg" method="POST">
    <div>
        <label>Name:</label>
        <input type="text" name="name" required>
    </div>

    <div>
        <label>Email:</label>
        <input type="email" name="email" required>
    </div>

    <div>
        <label>Phone:</label>
        <input type="text" name="phone" required>
    </div>

    <div>
        <label>Course:</label>
        <input type="text" name="coursename" required>
    </div>

    <div style="text-align:center; margin-top:20px;">
        <button class="btn btn-primary" name="add_course" type="submit">
            Add Course
        </button>
    </div>
</form>
    </center>
</div>  
</body>
</html>
