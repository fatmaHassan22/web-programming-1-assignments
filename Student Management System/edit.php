<?php
require "db.php";

$id = $_GET['id'];
$error = "";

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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $major = $_POST['major'];
    $age = $_POST['age'];
    $gpa = $_POST['gpa'];

    // validation
    if ($name == "" || $email == "" || $major == "" || $age == "" || $gpa == "") {
        $error = "Please fill all fields";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email";
    } elseif ($age < 15 || $age > 80) {
        $error = "Age is not valid";
    } elseif ($gpa < 0 || $gpa > 4) {
        $error = "GPA must be between 0 and 4";
    } else {
        try {
            $sql = "UPDATE students
                    SET name = ?, email = ?, major = ?, age = ?, gpa = ?
                    WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $email, $major, $age, $gpa, $id]);

            setMessage("success", "Student updated successfully");
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $error = "This email already exists";
        }
    }

    // keep the new values in the form
    $student['name'] = $name;
    $student['email'] = $email;
    $student['major'] = $major;
    $student['age'] = $age;
    $student['gpa'] = $gpa;
}
?>

<h1>Edit Student</h1>

<?php
if ($error != "") {
    echo "<div class='alert error'>$error</div>";
}
?>

<form method="post">
    Name:<br>
    <input type="text" name="name" value="<?php echo $student['name']; ?>"><br>

    Email:<br>
    <input type="text" name="email" value="<?php echo $student['email']; ?>"><br>

    Major:<br>
    <input type="text" name="major" value="<?php echo $student['major']; ?>"><br>

    Age:<br>
    <input type="number" name="age" value="<?php echo $student['age']; ?>"><br>

    GPA:<br>
    <input type="text" name="gpa" value="<?php echo $student['gpa']; ?>"><br>

    <button type="submit">Update Student</button>
    <a href="index.php">Back</a>
</form>