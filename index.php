<html>
<head>
<title>Family.cz</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
<h1>Moravské výběr</h1>
<form method="get" action="index.php">
Event: <input type="text" name="event">
<input type="submit">
</form>

<?php
if($_GET["event"]=="setkani"){echo "Rodinné setkání";}
if($_GET["event"]=="krasava"){echo "Krasavice";}
?>
</body>
</html>
