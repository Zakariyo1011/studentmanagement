<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['usertype'] != 'admin') {
    header("location:login.php");
}

$host="127.0.0.1";
$user="root";
$password="";
$db="studentcollege";

$data = mysqli_connect("127.0.0.1", $user, $password, $db);

    $id = $_GET['student_id'];

    $sql = "SELECT * FROM user WHERE id='$id'";
    $result = mysqli_query($data, $sql);
    $info = mysqli_fetch_assoc($result);

/* UPDATE LOGIC */
if (isset($_POST['update'])) {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $password = $_POST['password'];

    $query = "UPDATE user SET username='$name',
            email='$email', phone='$phone', password='$password'
            WHERE id='$id'";

    $result2=mysqli_query($data, $query);

    if ($result2) {

        header("location:view_student.php");
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin dashboard</title>

    <style type="text/css">
        form label {
            display: inline-block;
            text-align: right;
            width: 100px;
            padding-top: 10px;
            padding-bottom: 10px;
        }

        .div_degg {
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

        <h1>Update student</h1>
        <form class="div_degg" method="POST">
        <div>
            <form action="#" method="POST">
                <div>
                    <label>Username:</label>
                    <input type="text" name="name" required value="<?php echo $info['username']; ?>">
                </div>
                <div>
                    <label>Email:</label>
                    <input type="email" name="email" required value="<?php echo $info['email']; ?>">
                </div>
                <div>
                    <label>Phone:</label>
                    <input type="phone" name="phone" required value="<?php echo $info['phone']; ?>">
                </div>
                <div>
                    <label>Password:</label>
                    <input type="password" name="password" required value="<?php echo $info['password']; ?>">
                </div>
                <div>
                    <input class="btn btn-success" type="submit" name="update" value="Update" required>
                </div>
            </form>
        </div>
    </div>
</body>

<?php
// session_start();
if (!isset($_SESSION['username'])) {   //if username is not set means redirecting the page to login page
    header("location:login.php");
} elseif ($_SESSION['usertype'] != "admin") { //if we enter student_home.php in my browser means redirecting the page to login page for security purpose
    header("location:login.php");
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin dashboard</title>
</head>

<body>

    <h1>Admin Home</h1>
    <a href="logout.php">Logout</a>
</body>

</html>