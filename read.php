<?php include("db_connect.php"); ?>

<h2>Employee Records</h2>

<?php
$sql = "SELECT * FROM employees";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<table border='1'>
            <tr><th>ID</th><th>Name</th><th>Age</th><th>Department</th><th>Email</th><th>Salary</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['name']."</td>
                <td>".$row['age']."</td>
                <td>".$row['department']."</td>
                <td>".$row['email']."</td>
                <td>".$row['salary']."</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No records found.";
}

mysqli_close($conn);
?>