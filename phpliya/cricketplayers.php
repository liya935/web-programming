
<html>
<head>
    <title>Cricket Players Details</title>
</head>
<body>

<h2>List of Cricket Players</h2>

<?php
$cricketplayers = array(
    "SHUBMAN GILL",
    "VIRAT KOHLI",
    "ROHIT SHARMA",
    "KL RAHUL",
    "SHREYAS IYER"
);

echo "<table border='1'>";

echo "<tr>";
echo "<th>Sl. No</th>";
echo "<th>Cricket Players Name</th>";
echo "</tr>";

for ($i = 0; $i < count($cricketplayers); $i++) {
    echo "<tr>";
    echo "<td>" . ($i + 1) . "</td>";
    echo "<td>" . $cricketplayers[$i] . "</td>";
    echo "</tr>";
}

echo "</table>";
?>

</body>
</html>
