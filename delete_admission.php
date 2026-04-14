<?php
session_start();
$host = "127.0.0.1";
$user = "root";
$password = "";
$db = "studentcollege";

$data = mysqli_connect("127.0.0.1", $user, $password, $db);

if (isset($_GET['student_id'])) {
    $user_id = $_GET['student_id'];

    $sql = "DELETE FROM admission WHERE id='$user_id'";
    $result = mysqli_query($data, $sql);

    if ($result) {
      $_SESSION['message'] = "student deleted successfully.";
        header("Location: admission.php");
    }
}


