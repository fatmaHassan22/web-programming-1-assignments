<?php
require "db.php";

// pagination
$limit = 10;

if (isset($_GET['page'])) {
    $page = $_GET['page'];
} else {
    $page = 1;
}

$start = ($page - 1) * $limit;

// count all students
$sql = "SELECT COUNT(*) FROM students";
$result = $pdo->query($sql);
$total = $result->fetchColumn();
$totalPages = ceil($total / $limit);

// get students
$sql = "SELECT * FROM students ORDER BY id DESC LIMIT $start, $limit";
$stmt = $pdo->query($sql);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Student Management System</h1>

<?php showMessage(); ?>

<a class="btn" href="add.php">Add Student</a>
<a class="btn" href="search.php">Search</a>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Major</th>
        <th>Age</th>
        <th>GPA</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($students as $student) { ?>
        <tr>
            <td><?php echo $student['id']; ?></td>
            <td><?php echo $student['name']; ?></td>
            <td><?php echo $student['email']; ?></td>
            <td><?php echo $student['major']; ?></td>
            <td><?php echo $student['age']; ?></td>
            <td><?php echo $student['gpa']; ?></td>
            <td>
                <a href="edit.php?id=<?php echo $student['id']; ?>">Edit</a> |
                <a href="delete.php?id=<?php echo $student['id']; ?>">Delete</a>
            </td>
        </tr>
    <?php } ?>
</table>

<br>

<div class="pagination">
    <?php
    for ($i = 1; $i <= $totalPages; $i++) {
        if ($i == $page) {
            echo "<a class='active' href='index.php?page=$i'>$i</a> ";
        } else {
            echo "<a href='index.php?page=$i'>$i</a> ";
        }
    }
    ?>
</div>