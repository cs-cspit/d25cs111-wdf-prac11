<!DOCTYPE html>
<head>
    <title>Simple Student DB</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 700px;
            margin: 30px auto;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 8px #ccc;
        }
        h2 {
            color: #333;
            border-bottom: 2px solid #555;
            padding-bottom: 5px;
        }
        form {
            margin-bottom: 25px;
            background: #fff;
            padding: 15px;
            border-radius: 6px;
            box-shadow: 0 0 5px #ddd;
        }
        input[type="text"], input[type="email"], input[type="date"] {
            padding: 6px;
            width: 90%;
            margin: 6px 0 12px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }
        input[type="submit"], a {
            background-color: #4CAF50;
            color: white;
            padding: 7px 14px;
            text-decoration: none;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        input[type="submit"]:hover, a:hover {
            background-color: #45a049;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            background: #fff;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 0 5px #ddd;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px 12px;
            text-align: left;
            font-size: 14px;
        }
        th {
            background-color: #f2f2f2;
            color: #333;
        }
        a.delete-link {
            background-color: #e74c3c;
            padding: 5px 10px;
            color: white;
            border-radius: 4px;
            font-size: 13px;
        }
        a.delete-link:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<?php
// Connect to MySQL
$conn = mysqli_connect("localhost", "root", "", "student_db");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Insert student
if (isset($_POST['add'])) {
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $email      = $_POST['email'];
    $dob        = $_POST['dob'];

    $sql = "INSERT INTO students (first_name, last_name, email, dob) VALUES ('$first_name', '$last_name', '$email', '$dob')";
    mysqli_query($conn, $sql);
}

// Delete student
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM students WHERE id=$id";
    mysqli_query($conn, $sql);
}

// Search
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT * FROM students WHERE first_name LIKE '%$search%' OR last_name LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM students";
}

$result = mysqli_query($conn, $sql);
?>


<body>

<h2>Add Student</h2>
<form method="post" action="">
    First Name: <input type="text" name="first_name" required><br><br>
    Last Name: <input type="text" name="last_name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    DOB: <input type="date" name="dob" required><br><br>
    <input type="submit" name="add" value="Add Student">
</form>

<!-- <h2>Search Students</h2>
<form method="get" action="">
    Name: <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>">
    <input type="submit" value="Search">
    <a href="index.php">Reset</a>
</form> -->

<h2>Student List</h2>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th><th>First Name</th><th>Last Name</th><th>Email</th><th>DOB</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['first_name']); ?></td>
            <td><?php echo htmlspecialchars($row['last_name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo $row['dob']; ?></td>
            <!-- <td><a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this student?');">Delete</a></td> -->
        </tr>
    <?php } ?>
</table>

</body>
</html>

<?php mysqli_close($conn); ?>
