

<?php
require 'connect.php';

$pageTitle = 'Pet Database';
?>

<!DOCTYPE html>
<html>
<head>
<title>Exam</title>
</head>
<body>


<form action="index.php" method="post">
    <label for="petName">Pet Name:</label>
    <input type="text" id="petName" name="petName"><br><br>
    <label for="species">Species:</label>
    <select id="species" name="species">
        <option value="Dong">Dong</option>
        <option value="Cat">Cat</option>
        <option value="Other">Other</option>
    </select><br><br>
    <input type="submit" value="Add Pet">
</form>

<?php

// if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // prepare statement
    $stmt = $conn->prepare('INSERT INTO exam_pets (petName, species) VALUES (:petName, :species)');
    $stmt->bindParam(':petName', $_POST['petName']);
    $stmt->bindParam(':species', $_POST['species']);
    $stmt->execute();


    header('Location: index.php');
    exit;
}

// get all rows from exam_pets
$stmt = $conn->prepare('SELECT * FROM exam_pets');
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// loop over rows and display as cards
?>
<div class="cards">
    <?php foreach ($rows as $row): ?>
        <div class="card">
            <h2><?php echo htmlspecialchars($row['petID']); ?></h2>
            <p><b>petName:</b> <?php echo htmlspecialchars($row['petName']); ?></p>
            <p><b>Species:</b> <?php echo htmlspecialchars($row['species']); ?></p>
        </div>
    <?php endforeach; ?>
</div>

<?php
?>
</body>
</html>