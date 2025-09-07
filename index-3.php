<?php
// index.php - Main page to view and add tasks
include 'config.php';
?>

<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Study Planner</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        form { max-width: 400px; }
        input[type="text"], input[type="date"], textarea { width: 100%; padding: 8px; margin-bottom: 10px; }
        button { padding: 10px; background-color: #4CAF50; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #032dffff; }
        .actions a { margin-right: 10px; color: #333; text-decoration: none; }
        .completed { text-decoration: line-through; color: gray; }
    </style>
</head>
<body>
    <h1>Study Planner</h1>

    <!-- Form to add new task -->
    <h2>Add New Task</h2>
    <form action="add_task.php" method="POST">
        <label for="name">Task Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="description">Description:</label>
        <textarea id="description" name="description"></textarea>

        <label for="due_date">Due Date:</label>
        <input type="date" id="due_date" name="due_date" required>

        <button type="submit">Add Task</button>
    </form>

    <!-- List of tasks -->
    <h2>Tasks</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Due Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php
        $sql = "SELECT * FROM tasks ORDER BY due_date ASC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $status = $row['completed'] ? 'Completed' : 'Pending';
                $class = $row['completed'] ? 'class="completed"' : '';
                echo "<tr $class>";
                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['description']) . "</td>";
                echo "<td>" . $row['due_date'] . "</td>";
                echo "<td>" . $status . "</td>";
                echo "<td class='actions'>";
                if (!$row['completed']) {
                    echo "<a href='mark_complete.php?id=" . $row['id'] . "'>Mark Complete</a>";
                }
                echo "<a href='edit_task.php?id=" . $row['id'] . "'>Edit</a>";
                echo "<a href='delete_task.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure?\")'>Delete</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No tasks found.</td></tr>";
        }
        $conn->close();
        ?>
    </table>
</body>
</html>