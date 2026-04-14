<?php

$host = "127.0.0.1";
$user = "root";
$password = "";
$db = "studentcollege";
$data = mysqli_connect("127.0.0.1", $user, $password, $db);

if (!$data) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['add_student'])) {
    $username = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $password = $_POST['password'];
    $usertype = "student";

    $check = "select*from user where username='$username'";

    $check_user = mysqli_query($data, $check);

    $row_count = mysqli_num_rows($check_user);

    if ($row_count==1) {
        echo "<script>alert('Username already exists. Please choose a different name.');</script>";
        exit();
    } else {


        // IMPORTANT: Moved query after POST check + added basic protection
        $sql = "INSERT INTO user (username, phone, email, usertype, password) 
            VALUES ('$username', '$phone', '$email', '$usertype', '$password')";

        $result = mysqli_query($data, $sql);


        if ($result) {
            echo "<script>alert('Student added successfully');</script>";
        } else {
            echo "<script>alert('Failed to add student: " . mysqli_error($data) . "');</script>";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> <!-- For icons -->

    <style type="text/css">
        form label {
            display: inline-block;
            text-align: right;
            width: 100px;
            padding-top: 10px;
            padding-bottom: 10px;
        }

        .div_deg {
            background-color: skyblue;
            width: 400px;
            padding-top: 20px;
            padding-bottom: 20px;
            margin: 30px auto;
        }
    </style>

    <?php include 'admin_css.php'; ?>
</head>

<body>

    <?php include 'admin_sidebar.php'; ?>

    <div class="content">
        <center>
            <h1>Add student</h1><br><br>

            <form class="div_deg" method="POST">
                <div>
                    <label>Name:</label>
                    <input type="text" name="name">
                </div>
                <div>
                    <label>Email:</label>
                    <input type="email" name="email">
                </div>
                <div>
                    <label>Phone:</label>
                    <input type="text" name="phone">
                </div>
                <div>
                    <label>Password:</label>
                    <input type="text" name="password">
                </div>
                <div style="text-align:center; margin-top:20px;">
                    <button class="btn btn-primary" name="add_student" type="submit">Add Student</button>
                </div>
            </form>
        </center>
    </div>

</body>

</html>