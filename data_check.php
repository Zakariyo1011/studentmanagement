<?php

session_start();

$host = "127.0.0.1";
$user="root";
$password="";
$db="studentcollege";

$data=mysqli_connect("127.0.0.1",$user,$password,$db);

if($data===false){
    die("connection error");
}

if(isset($_POST['apply'])){
    $data_name=$_POST['name'];
    $data_email=$_POST['email'];
    $data_phone=$_POST['phone'];
    $data_message=$_POST['message'];

$sql="insert into admission(name,email,phone,message) values('$data_name','$data_email','$data_phone','$data_message')";

$result=mysqli_query($data,$sql);

if($result){
   $_SESSION['message']="application submitted successfully";

   header("location:index.php");
}else{
    echo "apply failed";
}

}