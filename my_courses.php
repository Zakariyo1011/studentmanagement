<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("location:login.php");
} elseif ($_SESSION['usertype'] != "student") {
    header("location:login.php");
}

$host="127.0.0.1";
$user="root";
$password="";
$db="studentcollege";
$data=mysqli_connect("127.0.0.1",$user,$password,$db);

$name=$_SESSION['username'];
$sql="SELECT * FROM course";
$result=mysqli_query($data,$sql);
$info=mysqli_fetch_assoc($result);

if (isset($_POST['update_profile'])) {
    $s_name=$_POST['name'];
    $s_email=$_POST['email'];
    $s_phone=$_POST['phone'];
    $s_coursename=$_POST['coursename'];

    $query="UPDATE course SET name='$s_name', email='$s_email', phone='$s_phone', coursename='$s_coursename' ";
    $result2=mysqli_query($data,$query);

    if ($result2) {
      $_SESSION['username']=$s_name;
        header("location:my_courses.php");
    }
}
    
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <?php include 'student_css.php'; ?>
    <title>Admin dashboard</title>
 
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
</head>

<body>

    <?php include 'student_sidebar.php'; ?>
    <div class="content">

        <div class="content">
            <center>
                <h1>Update courses                </h1><br><br>

                <form class="div_deg" method="POST">
                  
                    <div>
                        <label>Name:</label>
                        <input type="text" name="name" value="<?php echo "{$info['name']}" ?>">
                    </div>
                    <div>
                        <label>Email:</label>
                        <input type="email" name="email" value="<?php echo "{$info['email']}" ?>">
                    </div>
                    <div>
                        <label>Phone:</label>
                        <input type="text" name="phone" value="<?php echo "{$info['phone']}" ?>">
                    </div>
                    <div>
                        <label>coursename:</label>
                        <input type="text" name="coursename" value="<?php echo "{$info['coursename']}" ?>">
                    </div>
                    <div style="text-align:center; margin-top:20px;">
                        <button class="btn btn-primary" name="update_profile" type="submit">Update Profile</button>
                    </div>
                </form>
            </center>
        </div>
    </div>
</body>

<?php
// session_start();
if (!isset($_SESSION['username'])) {
    header("location:login.php");
} elseif ($_SESSION['usertype'] != "student") {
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