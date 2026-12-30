<?php
require "db.php";

$students = [];
$search = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];

    $sql = "SELECT * FROM students
            WHERE name LIKE ? OR email LIKE ? OR major LIKE ?";
    $stmt = $pdo->prepare($sql);

    $value = "%" . $search . "%";
    $stmt->execute([$value, $value, $value]);

    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<h1>Search Students</h1>

<form method="get">
    <input type="text" name="search" placeholder="Search by name, email or major"
        value="<?php echo $search; ?>">
    <button type="submit">Search</button>
    <a href="index.php">Back</a>
</form>

<?php if (isset($_GET['search'])) { ?>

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

        <?php if (count($students) > 0) { ?>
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
        <?php } else { ?>
            <tr>
                <td colspan="7">No students found</td>
            </tr>
        <?php } ?>
    </table>

<?php } ?>