<?php
require "db.php";

$error = "";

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
            $sql = "INSERT INTO students (name, email, major, age, gpa)
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $email, $major, $age, $gpa]);

            setMessage("success", "Student added successfully");
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $error = "This email already exists";
        }
    }
}
?>

<h1>Add Student</h1>

<?php
if ($error != "") {
    echo "<div class='alert error'>$error</div>";
}
?>

<form method="post">
    Name:<br>
    <input type="text" name="name"><br>

    Email:<br>
    <input type="text" name="email"><br>

    Major:<br>
    <input type="text" name="major"><br>

    Age:<br>
    <input type="number" name="age"><br>

    GPA:<br>
    <input type="text" name="gpa"><br>

    <button type="submit">Add Student</button>
    <a href="index.php">Back</a>
</form>