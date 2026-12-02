
<?php
$students = [
    ['name'=>'Alice', 'program'=>'BIP', 'age'=>21],
    ['name'=>'Bob', 'program'=>'BIS', 'age'=>20],
    ['name'=>'Raju', 'program'=>'BIT', 'age'=>22],
    ['name'=>'Arabella', 'program'=>'BIT', 'age'=>21]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
</head>
<body>

<h2>Student Records</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Name</th>
        <th>Program</th>
        <th>Age</th>
    </tr>

    <?php foreach ($students as $student) { ?>
    <tr>
        <td><?= $student['name'] ?></td>
        <td><?= $student['program'] ?></td>
        <td><?= $student['age'] ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
