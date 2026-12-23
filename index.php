<?php 
require "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	  $petName = trim($_POST["petName"]);
	  $species= trim($_POST["species"]);
;
   if(empty($petName)|| empty($species)){
   	exit("input is empty");
   }
  
  try {
  $sql = "INSERT INTO exam_pets (petName, species) 
  VALUES (?, ?)";
  $prepare = $pdo->prepare($sql);
  $prepare -> execute([$petName , $species]);

  

  echo "New records created successfully";

} 
catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}

}


 ?>




<!DOCTYPE html>
<html>
<head>
 <h1> <title> Page Title </title> </h1> 
</head>
<body>

<h1>Pets</h1>

	<form action="" method="post">
	Pet Name: <input type="text" name="petName"><br>
	

			<label for="cars">Choose a pet:</label>
		<select name="species" id="species">
		  
		  <optgroup label="Pets">
		    <option value="dog">Dog</option>
		    <option value="cat">Cat</option>
		    <option value="others">Others</option>
		  </optgroup>
		</select>

	<input type="submit">
	</form>



<p>Pets are so cute</p>

</body>
</html>