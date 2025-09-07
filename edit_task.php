<?php
// edit_task.php - Page to edit a task
include 'config.php';

$id = $_GET['id'];
$sql = "SELECT * FROM tasks WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$task = $result->fetch_assoc();

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 400px; }
        input[type="text"], input[type="date"], textarea { width: 100%; padding: 8px; margin-bottom: 10px; }
        button { padding: 10px; background-color: #4CAF50; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #45a049; }
    </style>
</head>
<body>
    <h1>Edit Task</h1>
    <form action="update_task.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $task['id']; ?>">
        
        <label for="name">Task Name:</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($task['name']); ?>" required>

        <label for="description">Description:</label>
        <textarea id="description" name="description"><?php echo htmlspecialchars($task['description']); ?></textarea>

        <label for="due_date">Due Date:</label>
        <input type="date" id="due_date" name="due_date" value="<?php echo $task['due_date']; ?>" required>

        <button type="submit">Update Task</button>
    </form>
</body>
</html>

<?php
$conn->close();
?>