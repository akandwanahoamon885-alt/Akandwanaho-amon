<?php include("db_connect.php"); ?>

<form method="POST">
    Enter Employee ID to Delete: <input type="number" name="id" required><br><br>
    <input type="submit" name="delete" value="Delete Employee">
</form>

<?php
if (isset($_POST['delete'])) {
    $id = $_POST['id'];

    $sql = "DELETE FROM employees WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        echo "✅ Record deleted successfully!";
    } else {
        echo "❌ Error: " . mysqli_error($conn);
    }
}
mysqli_close($conn);
?>