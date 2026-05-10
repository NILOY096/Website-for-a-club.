<?php

		$conn = mysqli_connect("localhost", "root", "", "registra");
		
		// Check connection
		if($conn === false){
			die("ERROR: Could not connect. "
				. mysqli_connect_error());
		}
		
		// Taking all 5 values from the form data(input)
		$name = $_REQUEST['name'];
		$email = $_REQUEST['email'];
        $message = $_REQUEST['message'];
		
		
		
		// Performing insert query execution
		// here our table name is college
		$sql = "INSERT INTO cont VALUES ('$name',
			'$email','$message')";
		
		if(mysqli_query($conn, $sql)){
			echo            "<h1 style='text-align: center;' >THANK YOU </br> for contacting us</h1>
			<button style='margin-left: 700px; '><a  href='index.html' >Go to Home page</a> </button";

			
		} else{
			echo "ERROR: Hush! $sql. "
				. mysqli_error($conn);
		}
		
		// Close connection
		mysqli_close($conn);
		?>