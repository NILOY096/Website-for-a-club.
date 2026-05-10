<?php
		$conn = mysqli_connect("localhost", "root", "", "registra");
		
		// Check connection
		if($conn === false){
			die("ERROR: Could not connect. "
				. mysqli_connect_error());
		}		
		// Taking all 5 values from the form data(input)
		$firstname = $_REQUEST['firstname'];
		$middlename = $_REQUEST['middlename'];
		$lastname = $_REQUEST['lastname'];
        $cour=$_REQUEST['cour'];
        $gen = $_REQUEST['gen'];
        $phone = $_REQUEST['phone'];
        $txt = $_REQUEST['txt'];
		$email = $_REQUEST['email'];

		$sql = "INSERT INTO reg VALUES ('$firstname',
			'$middlename','$lastname','$cour','$gen','$phone','$txt', '$email')";
		
		if(mysqli_query($conn, $sql)){
			echo            "<h1 style='text-align: center;' >THANK YOU FOR REGISTERING!</br>Someone from the club will e-mail you shortly!!</h1>
			<button style='margin-left: 700px;'><a href='index.html' >Go to Home page</a></button>";

			
		} else{
			echo "ERROR: Hush! $sql. "
				. mysqli_error($conn);
		}
		
		// Close connection
		mysqli_close($conn);
		?>