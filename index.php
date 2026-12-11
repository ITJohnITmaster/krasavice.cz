<html>
<head>
<title>Family.cz</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
<h1>Moravské výbìr</h1>
<form method="get" action="index.html">
Event: <select name="event">
<option value=0>--|Vyber událost|--</option>
<option value=1>Setkání ve Strážku</option>
<option value=2>Krasavice</option>
</select>
<input type="submit">
</form>

<?php
if($_GET["event"]==1){echo "Rodinné setkání";}
if($_GET["event"]==2){echo "Krasavice";}
?>
</body>
</html>