<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("location:login.php");
}

elseif ($_SESSION['usertype'] != "student") {   
    header("location:login.php");
}
?>



<!DOCTYPE html>
<html lang="en">

<head>


    <meta charset="UTF-8">
<?php include 'student_css.php'; ?>
    <title>Admin dashboard</title>
</head>

<body>

    <?php include 'student_sidebar.php'; ?>
    </div>
</body>

<?php
// session_start();
if (!isset($_SESSION['username'])) {
    header("location:login.php");
}

elseif ($_SESSION['usertype'] != "student") {  
    header("location:login.php");
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student dashboard</title>
</head>

<body>
    <h1>Student Home</h1>
    <a href="logout.php">Logout</a>
</body>

</html>