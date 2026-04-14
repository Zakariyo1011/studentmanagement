<?php
error_reporting(0);
session_start();

if (!isset($_SESSION['username'])) {   //if username is not set means redirecting the page to login page
    header("location:login.php");
} elseif ($_SESSION['usertype'] != "admin") { //if we enter student_home.php in my browser means redirecting the page to login page for security purpose
    header("location:login.php");
}

$host = "127.0.0.1";
$user = "root";
$password = "";
$db = "studentcollege";

$data = mysqli_connect("127.0.0.1", $user, $password, $db);

$sql = "select*from user where usertype='student' ";
$result = mysqli_query($data, $sql);



?>
<!DOCTYPE html>
<html lang="en">

<head>


    <meta charset="UTF-8">


    <title>Admin dashboard</title>
-->
    <?php include 'admin_css.php'; ?>


</head>

<body>

    <?php include 'admin_sidebar.php'; ?>
    <div class="content">


        <h1>student data</h1>

        <?php

        if (isset($_SESSION['message'])) {
            echo $_SESSION['message'];
        }
        unset($_SESSION['message']);
        ?>
        <br><br>
        <center>
            <table border="1px">
                <tr>
                    <th style="padding: 20px; font-size: 15px;">UserName</th>
                    <th style="padding: 20px; font-size: 15px;">Email</th>
                    <th style="padding: 20px; font-size: 15px;">Phone</th>
                    <th style="padding: 20px; font-size: 15px;">Password</th>
                    <th style="padding: 20px; font-size: 15px;">delete</th>
                    <th style="padding: 20px; font-size: 15px;">update</th>

                </tr>
                <tr>
                    <?php
                    while ($info = $result->fetch_assoc()) {
                    ?>
                        <td style="padding: 20px; font-size: 15px;background-color: skyblue;"><?php echo $info['username']; ?></td>
                        <td style="padding: 20px; font-size: 15px;background-color: skyblue;"><?php echo $info['email']; ?></td>
                        <td style="padding: 20px; font-size: 15px;background-color: skyblue;"><?php echo $info['phone']; ?></td>
                        <td style="padding: 20px; font-size: 15px;background-color: skyblue;"><?php echo $info['password']; ?></td>

                        <td style="padding: 20px; font-size: 15px;background-color: skyblue;"><?php echo "<a class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete this student?\")' href='delete.php?student_id= {$info['id']}'>Delete</a>"; ?></td>

                        <td style="padding: 20px; font-size: 15px;background-color: skyblue;"><?php echo "<a class='btn btn-primary' href='update_student.php?student_id= {$info['id']}'>Update</a>"; ?></td>

                </tr>
            <?php
                    }
            ?>
            </table>
        </center>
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