<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
	<?php 	
		require_once __DIR__ . '/app/config/database.php';

		$bd = Database::getConnection();

		echo "Connexion MySQL réussie !";
	?>
</body>
</html>