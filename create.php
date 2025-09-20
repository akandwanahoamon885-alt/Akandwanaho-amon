<?php include("db_connect.php"); ?>

<form method="POST">
    Name: <input type="text" name="name" pattern ="[A-Za-z\s]+" title="Name should contain only letters and spaces" required><br><br>
    Age: <input type="number" name="age" step="1" min="18" max="65" title="Age must be a whole number" required><br><br>
    Department: <input type="text" name="department" pattern ="[A-Za-z\s]+" title="Department name should contain only letters and spaces" required><br><br>
    Email: <input type="email" name="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2}$" title="Please enter a valid email address(e.g., user@example.com" required><br><br>
    Salary: <input type="number" step="0.01" name="salary" required><br><br>
    <input type="submit" name="save" value="Add Employee">
</form>

<?php
if (isset($_POST['save'])) {
    $name  = $_POST['name'];
    $age   = $_POST['age'];
    $dept  = $_POST['department'];
    $email = $_POST['email'];
    $salary = $_POST['salary'];

    // Validation
    if (!is_numeric($age)) {
        echo "❌ Error: Age must be a number.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "❌ Error: Invalid email format.";
    } elseif (!is_numeric($salary)) {
        echo "❌ Error: Salary must be a number.";
    } else {
        //Check if email already exists
        $check = mysqli_prepare($conn, "SELECT id FROM employees WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            echo "❌ Error: Email already exists!";
        } else {
            // Insert new employee
            $stmt = mysqli_prepare($conn, "INSERT INTO employees (name, age, department, email, salary) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sissd", $name, $age, $dept, $email, $salary);

            if (mysqli_stmt_execute($stmt)) {
                echo "✅ Employee added successfully!";
            } else {
                echo "❌ Error: " . mysqli_error($conn);
            }

            mysqli_stmt_close($stmt);
        }
        mysqli_stmt_close($check);
    }
}
mysqli_close($conn);
?>