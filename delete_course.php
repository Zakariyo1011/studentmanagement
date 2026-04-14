<?php
session_start();
$host = "127.0.0.1";
$user = "root";
$password = "";
$db = "studentcollege";

$data = mysqli_connect("127.0.0.1", $user, $password, $db);

if (isset($_GET['course_id'])) {
    $course_id = $_GET['course_id'];

    $sql = "DELETE FROM course WHERE id='$course_id'";
    $result = mysqli_query($data, $sql);

    if ($result) {
      $_SESSION['message'] = "Course deleted successfully.";
        header("Location: view_courses.php");
    }
}


