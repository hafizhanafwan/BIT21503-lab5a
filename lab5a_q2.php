<?php
$students = [
    ['name' => 'Alice', 'program' => 'BIP', 'age' => 21],
    ['name' => 'Bob',   'program' => 'BIS', 'age' => 20],
    ['name' => 'Raju',  'program' => 'BIT', 'age' => 22],
    ['name' => 'Siti',  'program' => 'BIT', 'age' => 20] // 4th student added
];
?>
<!DOCTYPE html>
<html>
<body>
    <table border="1" cellpadding="5">
        <tr><th>Name</th><th>Program</th><th>Age</th></tr>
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