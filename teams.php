<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $class_name = $_POST['class_name'];
    $stmt = $pdo->prepare("INSERT INTO teams (class_name) VALUES (?)");
    $stmt->execute([$class_name]);
    echo "team upload succssefly";
}
?>

<form method="POST">
    <input type="text" name="class_name" placeholder="name of team" required>
    <button type="submit">add team</button>
</form>