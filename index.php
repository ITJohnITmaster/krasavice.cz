<html>
<head>
<title>Family.cz</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
<h1>Moravské výběr</h1>
<form method="get" action="index.html">
Event: <input type="text" name="event">
<input type="submit">
</form>

<?php
if($_GET["event"]==1){echo "Rodinné setkání";}
if($_GET["event"]==2){echo "Krasavice";}
?>
</body>
</html>
