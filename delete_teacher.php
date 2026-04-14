<?php
session_start();
$host = "127.0.0.1";
$user = "root";
$password = "";
$db = "studentcollege";

$data = mysqli_connect("127.0.0.1", $user, $password, $db);

if (isset($_GET['teacher_id'])) {
    $user_id = $_GET['teacher_id'];

    $sql = "DELETE FROM teacher WHERE id='$user_id'";
    $result = mysqli_query($data, $sql);

    if ($result) {
      $_SESSION['message'] = "teacher deleted successfully.";
        header("Location: view_teacher.php");
    }
}


