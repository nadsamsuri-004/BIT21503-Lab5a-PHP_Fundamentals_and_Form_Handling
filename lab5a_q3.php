
<!DOCTYPE html>
<html>
<head>
    <title>Student Information Form</title>
</head>
<body>

<h2>Student Information Form</h2>

<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Matric: <input type="text" name="matric" required><br><br>
    Programme: <input type="text" name="programme" required><br><br>

    <button type="submit">Submit</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $matric = $_POST['matric'];
    $programme = $_POST['programme'];

    echo '<h3>Student Details</h3>';
    echo 'Name: ' . htmlspecialchars($name) . '<br>';
    echo 'Matric: ' . htmlspecialchars($matric) . '<br>';
    echo 'Programme: ' . htmlspecialchars($programme);
}
?>

</body>
</html>
