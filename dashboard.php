<?php
include 'database.php';
$pageTitle = "Dashboard";
include 'layout.php';
?>

<h1>TechSkills Institute Dashboard</h1>

<h2>Students</h2>
<a class="button" href="students/add.php">Add Student</a>
<table>
    <tr><th>Name</th><th>Email</th><th>Course</th><th>Actions</th></tr>
    <?php
    $stmt = $conn->query("SELECT students.*, courses.course_name FROM students LEFT JOIN courses ON students.course_id = courses.course_id");
    foreach ($stmt as $row) {
        echo "<tr>
                <td>{$row['full_name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['course_name']}</td>
                <td>
                    <div class='action-buttons'>
                        <a class='edit-btn' href='students/edit.php?id={$row['student_id']}'>Edit</a>
                        <a class='delete-btn' href='students/delete.php?id={$row['student_id']}'>Delete</a>
                    </div>
                </td>
              </tr>";
    }
    ?>
</table>

<h2>Courses</h2>
<a class="button" href="courses/add.php">Add Course</a>
<table>
    <tr><th>Course Name</th><th>Actions</th></tr>
    <?php
    $stmt = $conn->query("SELECT * FROM courses");
    foreach ($stmt as $row) {
        echo "<tr>
                <td>{$row['course_name']}</td>
                <td>
                    <div class='action-buttons'>
                        <a class='edit-btn' href='courses/edit.php?id={$row['course_id']}'>Edit</a>
                        <a class='delete-btn' href='courses/delete.php?id={$row['course_id']}'>Delete</a>
                    </div>
                </td>
              </tr>";
    }
    ?>
</table>

</div>
</body>
</html>
