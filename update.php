
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f8;
    margin: 0;
    padding: 0;
}
form {
    background: #fff;
    max-width: 400px;
    margin: 40px auto;
    padding: 30px 25px 20px 25px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
form input[type="number"],
form input[type="text"],
form input[type="email"] {
    width: 100%;
    padding: 8px 10px;
    margin: 6px 0 16px 0;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
    font-size: 15px;
}
form input[type="submit"] {
    padding: 10px 18px;
    border: none;
    border-radius: 4px;
    background: #3498db;
    color: #fff;
    font-size: 15px;
    cursor: pointer;
    margin-right: 10px;
    transition: background 0.2s;
}
form input[type="submit"]:hover {
    background: #217dbb;
}
form input[name="delete"] {
    background: #e74c3c;
}
form input[name="delete"]:hover {
    background: #c0392b;
}
.message {
    max-width: 400px;
    margin: 10px auto;
    padding: 10px;
    border-radius: 4px;
    font-size: 15px;
}
.message.success {
    background: #d4efdf;
    color: #229954;
}
.message.error {
    background: #f9ebea;
    color: #c0392b;
}
</style>

<?php include("db_connect.php"); ?>

<form method="POST">
    <label for="id">Employee ID:</label>
    <input type="number" name="id" id="id" required>

    <label for="department">New Department:</label>
    <input type="text" name="department" id="department" pattern="[A-Za-z\s]+" title="Department name should contain only letters and spaces" required>

    <label for="email">New Email:</label>
    <input type="email" name="email" id="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2}$" title="Please enter a valid email address(e.g., user@example.com" required>

    <label for="salary">New Salary:</label>
    <input type="number" step="0.01" name="salary" id="salary" required>

    <input type="submit" name="update" value="Update Employee">
    <input type="submit" name="delete" value="Delete Employee">
</form>

<?php
if (isset($_POST['update'])) {
    $id   = $_POST['id'];
    $dept = $_POST['department'];
    $email = $_POST['email'];
    $salary = $_POST['salary'];

    //Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo '<div class="message error"> Error: Invalid email format.</div>';
    } elseif (!is_numeric($salary)) {
        echo '<div class="message error"> Error: Salary must be a number.</div>';
    } else {
        //Check if email already exists for another employee
        $check = mysqli_prepare($conn, "SELECT id FROM employees WHERE email = ? AND id != ?");
        mysqli_stmt_bind_param($check, "si", $email, $id);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            echo '<div class="message error"> Error: Email already exists for another employee!</div>';
        } else {
            //Update record
            $sql = "UPDATE employees SET department=?, email=?, salary=? WHERE id=?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ssdi", $dept, $email, $salary, $id);

            if (mysqli_stmt_execute($stmt)) {
                echo '<div class="message success"> Record updated successfully!</div>';
            } else {
                echo '<div class="message error"> Error: ' . mysqli_error($conn) . '</div>';
            }

            mysqli_stmt_close($stmt);
        }
        mysqli_stmt_close($check);
    }
}
// ...existing code...
?>