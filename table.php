<?php
$server_name = "localhost";
$username = "root";
$password = "";
$db_name = "number";

$conn = mysqli_connect($server_name, $username, $password, $db_name);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

$create_table_sql = "CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    age INT NOT NULL,
    city VARCHAR(100) NOT NULL,
    PRIMARY KEY (id)
)";

if (!mysqli_query($conn, $create_table_sql)) {
    die("Table creation failed: " . mysqli_error($conn));
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $age = filter_input(INPUT_POST, "age", FILTER_VALIDATE_INT);
    $city = trim($_POST["city"] ?? "");

    if ($name === "" || $age === false || $age < 1 || $city === "") {
        $message = "Please enter a valid name, age, and city.";
    } else {
        $insert_sql = "INSERT INTO users (name, age, city) VALUES (?, ?, ?)";
        $insert_stmt = mysqli_prepare($conn, $insert_sql);

        if (!$insert_stmt) {
            die("Insert query failed: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($insert_stmt, "sis", $name, $age, $city);

        if (!mysqli_stmt_execute($insert_stmt)) {
            die("Insert failed: " . mysqli_stmt_error($insert_stmt));
        }

        mysqli_stmt_close($insert_stmt);
        header("Location: " . $_SERVER["PHP_SELF"]);
        exit;
    }
}

$select_sql = "SELECT id, name, age, city FROM users ORDER BY id";
$select_result = mysqli_query($conn, $select_sql);

if (!$select_result) {
    die("Select query failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Insert and Select Users</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 8px;
            border: 1px solid #777;
        }
        form {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <h1>Users</h1>

    <?php if ($message !== ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Name:
            <input type="text" name="name" required>
        </label>
        <label>Age:
            <input type="number" name="age" min="1" required>
        </label>
        <label>City:
            <input type="text" name="city" required>
        </label>
        <button type="submit">Insert</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>City</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($select_result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["id"]); ?></td>
                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["age"]); ?></td>
                    <td><?php echo htmlspecialchars($row["city"]); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
