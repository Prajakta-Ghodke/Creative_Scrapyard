<?php 
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require dirname(__DIR__)."/process/connection.php";

if(isset($_POST['submit']))
	{
		$name=$_POST['name'];
		$email=$_POST['email'];
		$username=$_POST['username'];
		$password=$_POST['password'];
		$role_id=1;
	
	 $querry ="INSERT INTO users (name,email,username,password,role_id) VALUES ('{$name}','{$email}','{$username}','{$password}','{$role_id}')";

	$result=mysqli_query($conn,$querry);

	if($result==true)
	{
	 	echo "<script>alert('Register Successfully...');</script>";

		
	 }
	 else{
	 	echo "<script>alert('Something went wrong...');</script>";
	 }

	if($result){
    echo "<script>alert('Register Successfully...'); window.location='../login.php';</script>";
} else {
    die("Insert Error: " . mysqli_error($conn));
}
	mysqli_close($conn);
	}


	if(isset($_POST['login']))
{
    $username=$_POST['username'];
    $password=$_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if(!$result){
        die("Query Error: " . mysqli_error($conn));
    }

    if(mysqli_num_rows($result) == 1){
        
        $user_data = mysqli_fetch_assoc($result);

        $_SESSION["login_id"] = $user_data['id'];
        $_SESSION["role_id"] = $user_data['role_id'];

        header("Location: ../dashboard.php");
    }
    else{
        echo "<script>alert('Invalid Username or Password');window.history.back();</script>";
    }
}





 ?>