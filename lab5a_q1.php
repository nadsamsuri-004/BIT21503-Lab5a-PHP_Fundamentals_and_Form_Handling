<!DOCTYPE html>
<html>
<head>
    <title>Student Information</title>
</head>
<body>

<?php
$name = "Ali Ahmad";
$matric = "CI260101";
$programme = "BIT";
$year = 2;
?>

<h2>Student Information</h2>

<table border="1" cellpadding="8">
    <tr>
        <td>Name</td>
        <td><?= $name ?></td>
    </tr>
    <tr>
        <td>Matric Number</td>
        <td><?= $matric ?></td>
    </tr>
    <tr>
        <td>Programme</td>
        <td><?= $programme ?></td>
    </tr>
    <tr>
        <td>Year of Study</td>
        <td><?= $year ?></td>
    </tr>
</table>

</body>
</html>
