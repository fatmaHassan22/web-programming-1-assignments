<?php
require "db.php";

$id = $_GET['id'];

// get student data
$sql = "SELECT * FROM students WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    setMessage("error", "Student not found");
    header("Location: index.php");
    exit;
}

// delete after confirmation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "DELETE FROM students WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    setMessage("success", "Student deleted successfully");
    header("Location: index.php");
    exit;
}
?>

<h1>Delete Student</h1>

<p>
    Are you sure you want to delete
    <b><?php echo $student['name']; ?></b>?
</p>

<form method="post">
    <button type="submit">Yes, Delete</button>
    <a href="index.php">Cancel</a>
</form>