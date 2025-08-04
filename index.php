<?php

include 'vendor/autoload.php';

use Ronelo\StudentManagement\Core\Database;
use Ronelo\StudentManagement\Model\StudentModel;

$db = new Database;
$student = new StudentModel;

// Handle form actions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
           case 'create':
    if (
        !empty($_POST['id']) &&
        !empty($_POST['fullname']) &&
        !empty($_POST['yearlevel']) &&
        !empty($_POST['course']) &&
        !empty($_POST['section'])
    ) {
        $student->id = $_POST['id'];
        $student->fullname = $_POST['fullname'];
        $student->yearlevel = $_POST['yearlevel'];
        $student->course = $_POST['course'];
        $student->section = $_POST['section'];
        $student->create();
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        echo "<script>alert('All fields are required!');</script>";
    }
    break;

            case 'update':
                $student->id = $_POST['id'];
                $student->fullname = $_POST['fullname'];
                $student->yearlevel = $_POST['yearlevel'];
                $student->course = $_POST['course'];
                $student->section = $_POST['section'];
                $student->update();
                break;
                
            case 'delete':
                $student->id = $_POST['id'];
                $student->delete();

                header("Location: " . $_SERVER['PHP_SELF']);
                exit();

                break;
        }
    }
}


$students = $student->read();
?>

<!DOCTYPE >
<html>
<head>
    <title>Student Management</title>
   <link rel="stylesheet" href="style.css">

</head>
<body>


<h1><strong><em>Student Management</em></strong></h1>
<br>
<h2><strong>Create Student</strong></h2>

<form method="post" autocomplete="off">
    <input type="hidden" name="action" value="create">

    <table border="5" cellpadding="5" cellspacing="1">
        <tr>
            <td><label for="id">ID:</label></td>
            <td><input type="text" name="id" id="id"></td>
        </tr>
        <tr>
            <td><label for="fullname">Full Name:</label></td>
            <td><input type="text" name="fullname" id="fullname"></td>
        </tr>
        <tr>
            <td><label for="yearlevel">Year Level:</label></td>
            <td><input type="text" name="yearlevel" id="yearlevel"></td>
        </tr>
        <tr>
            <td><label for="course">Course:</label></td>
            <td><input type="text" name="course" id="course"></td>
        </tr>
        <tr>
            <td><label for="section">Section:</label></td>
            <td><input type="text" name="section" id="section"></td>
        </tr>
        <tr>
            <td colspan="5" align="center">
                <input type="submit" value="Create">
            </td>
        </tr>
    </table>
</form>
<br>

<h2><strong><em>Update Student</em></strong></h2>
<form method="post" autocomplete="off">
    <input type="hidden" name="action" value="update">

    <table border="5" cellpadding="5" cellspacing="1">
        <tr>
            <td><label for="id">ID:</label></td>
            <td><input type="text" name="id" id="id"></td>
        </tr>
        <tr>
            <td><label for="fullname">Full Name:</label></td>
            <td><input type="text" name="fullname" id="fullname"></td>
        </tr>
        <tr>
            <td><label for="yearlevel">Year Level:</label></td>
            <td><input type="text" name="yearlevel" id="yearlevel"></td>
        </tr>
        <tr>
            <td><label for="course">Course:</label></td>
            <td><input type="text" name="course" id="course"></td>
        </tr>
        <tr>
            <td><label for="section">Section:</label></td>
            <td><input type="text" name="section" id="section"></td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" value="Update">
            </td>
        </tr>
    </table>
</form>
<br>

<h2><strong><em>All Students</em></strong></h2>
<?php if ($students): ?>
    <table border="5" cellspacing="5" style="border-color: darkgray;">
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Year Level</th>
            <th>Course</th>
            <th>Section</th>
            <th>Action</th> <!-- Add new column for Delete -->
        </tr>
        <?php foreach ($students as $row): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['yearlevel'] ?></td>
                <td><?= $row['course'] ?></td>
                <td><?= $row['section'] ?></td>
                <td>
 <style>
    td {
        padding: 0; 
        margin: 0;
        text-align: center;
        vertical-align: middle;
    }

    form {
        margin: 0;
        padding: 0;
    }

    .delete-btn {
        display: block;
        width: 100%;
        height: 100%;
        padding: 6px 0;
        margin: 0;
        box-sizing: border-box;
        background-color: white;
        border: 2px solid red;
        color: red;
        font-weight: bold;
        cursor: pointer;
    }
 </style>
    <form method="post" onsubmit="return confirm('Are you sure you want to delete this student?')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <input type="submit" value="Delete">
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>No students found.</p>
<?php endif; ?>
<br>
<br>
<br>
<div class="container">
    <div><img src="php.png" alt="" width="400"></div>
    <div><img src="database.jpg" alt=""></div>
    <div><img src="html.png" alt="" width="400"></div>
</div>
</body>
</html>
