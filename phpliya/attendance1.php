
<!DOCTYPE html>
<html>
<head>
    <title>Attendance Mark Calculation</title>
</head>
<body>

<h2>Attendance Percentage and Score</h2>

<table border="1">
    <tr>
        <th>ATTENDANCE PERCENTAGE</th>
        <th>SCORE</th>
    </tr>

    <tr>
        <td>91-100</td>
        <td>8</td>
    </tr>

    <tr>
        <td>87-90</td>
        <td>7</td>
    </tr>

    <tr>
        <td>83-86</td>
        <td>5</td>
    </tr>

    <tr>
        <td>79-82</td>
        <td>3</td>
    </tr>

    <tr>
        <td>75-78</td>
        <td>1</td>
    </tr>
</table>

<br>

<h2>Enter Student Details</h2>

<form method="post" action="">

    Name:
    <input type="text" name="name" required>
    <br><br>

    Percentage:
    <input type="number" name="percentage" min="0" max="100" required>
    <br><br>

    <button type="submit">Submit</button>

</form>

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'] ?? "";
    $attper = (int)($_POST['percentage'] ?? 0);

    echo "<h3>Student Details</h3>";

    echo "Name: " . htmlspecialchars($name);

    echo "<br>Attendance Percentage: " . $attper . "%";

    if ($attper >= 91 && $attper <= 100) {
        echo "<br>Attendance Mark: 8 Marks";
    }

    elseif ($attper >= 87 && $attper <= 90) {
        echo "<br>Attendance Mark: 7 Marks";
    }

    elseif ($attper >= 83 && $attper <= 86) {
        echo "<br>Attendance Mark: 5 Marks";
    }

    elseif ($attper >= 79 && $attper <= 82) {
        echo "<br>Attendance Mark: 3 Marks";
    }

    elseif ($attper >= 75 && $attper <= 78) {
        echo "<br>Attendance Mark: 1 Mark";
    }

    else {
        echo "<br>Attendance Mark: 0 Marks";
    }

}

?>

</body>
</html>
