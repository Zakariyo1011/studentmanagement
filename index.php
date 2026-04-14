


<?php
session_start();

// show message if exists
if (isset($_SESSION['message'])) {
    echo "<script>alert(" . json_encode($_SESSION['message']) . ");</script>";
    unset($_SESSION['message']);
}

/* DATABASE CONNECTION */
$host = "127.0.0.1";
$user = "root";
$password = "";
$db = "studentcollege";

$data = mysqli_connect('127.0.0.1', $user, $password, $db, 3306);	

if (!$data) {
    die("Database connection failed");
}

/* FETCH TEACHERS */
$sql = "SELECT * FROM teacher";
$result = mysqli_query($data, $sql);
?>


<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<title>Student Management System</title>
	<link rel="stylesheet" type="text/css" href="style.css">

	<!-- Latest compiled and minified CSS -->
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

	<!-- Optional theme -->
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">

	<!-- Latest compiled and minified JavaScript -->
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
</head>

<body>

	<nav>
		<label class="logo">W-School</label>

		<ul>
			<li><a href="">Home</a></li>
			<li><a href="">Contact</a></li>
			<li><a href="">Admission</a></li>
			<li><a href="login.php" class="btn btn-success">Login</a></li>
		</ul>
	</nav>


	<div class="section1">

		<label class="img_text">We Teach Students With Care</label>
		<img class="main_img" src="school.png">
	</div>


	<div class="container">

		<div class="row">

			<div class="col-md-4">

				<img class="welcome_img" src="school2.png">


			</div>

			<div class="col-md-8">

				<h1>Welcome to W-School</h1>

				<p>MEMS has been committed to global learning long before it became an indispensable feature of contemporary education. Established in 1997, we proudly stand as the 1st English medium school in Bangladesh to adopt both Pearson Edexcel and Cambridge curriculum (in O and A levels), drawing together students in a vibrant, academically challenging, and encouraging environment where manifold viewpoints are prized and celebrated.MEMS has been committed to global learning long before it became an indispensable feature of contemporary education. Established in 1997, we proudly stand as the 1st English medium school in Bangladesh to adopt both Pearson Edexcel and Cambridge curriculum (in O and A levels), drawing together students in a vibrant, academically challenging, and encouraging environment where manifold viewpoints are prized and celebrated.</p>

			</div>


		</div>


	</div>


	<center>
		<h1>Our Teachers</h1>
	</center>


	<div class="container">

		<div class="row">

		<?php
if ($result && mysqli_num_rows($result) > 0) {
    while ($info = mysqli_fetch_assoc($result)) {
?>
        <div class="col-md-4">
            <img class="teacher" src="<?php echo $info['image']; ?>">
            <h3><?php echo "{$info['name']}"; ?></h3>
            <h5><?php echo "{$info['description']}"; ?></h5>
        </div>
<?php
    }
} else {
    echo "<p style='text-align:center;'>No teachers found</p>";
}
?>


		</div>


	</div>



	</div>


	</div>


	</div>

	<center>
		<h1>Our Courses</h1>
	</center>


	<div class="container">

		<div class="row">

			<div class="col-md-4">

				<img class="teacher" src="webdevelopment .png">
				<h3>Web Development</h3>
			</div>

			<div class="col-md-4">
				<img class="teacher" src="graphic_design.png">
				<h3>Graphics Design</h3>

			</div>


			<div class="col-md-4">

				<img class="teacher" src="digital_marketing.png">
				<h3>Marketing</h3>

			</div>


		</div>

	</div>


	</div>



	</div>


	<center>
		<h1 class="adm">Admission Form</h1>

	</center>


	<div align="center" class="admission_form">

		<form action="data_check.php" method="POST">

			<div class="adm_int">
				<label class="label_text">Name</label>
				<input class="input_deg" type="text" name="name">
			</div>

			<div class="adm_int">
				<label class="label_text">Email</label>
				<input class="input_deg" type="text" name="email">
			</div>

			<div class="adm_int">
				<label class="label_text">Phone</label>
				<input class="input_deg" type="text" name="phone">
			</div>
			<div class="adm_int">
				<label class="label_text">Message</label>
				<textarea class="input_txt" type="text" name="message"></textarea>
			</div>

			<div class="adm_int">

				<input class="btn btn-primary" id="submit" type="submit" value="apply" name="apply">
			</div>


		</form>


	</div>


	<footer>
		<h3 class="footer_text">All @copyright reserved by web tech knowledge</h3>
	</footer>


</body>


</html>
