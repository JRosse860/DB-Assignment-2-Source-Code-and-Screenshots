<?php
/**
 * Task Manager Application
 * Handles CRUD operations and displays tasks using a JOIN with categories
 */

include 'database.php';

/**
 * CREATE Task
 */
if (isset($_POST['add_task'])) {
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $priority = $_POST['priority'];
    $due_date = $_POST['due_date'];

    $sql = "INSERT INTO tasks (title, category_id, priority, due_date)
            VALUES ('$title', '$category_id', '$priority', '$due_date')";

    $conn->query($sql);

    header("Location: index.php");
    exit();
}

/**
 * UPDATE Task (Mark as Complete)
 */
if (isset($_GET['complete'])) {
    $id = $_GET['complete'];
    $conn->query("UPDATE tasks SET status='Complete' WHERE id=$id");

    header("Location: index.php");
    exit();
}

/**
 * DELETE Task
 */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM tasks WHERE id=$id");

    header("Location: index.php");
    exit();
}

/**
 * Retrieve Categories for Dropdown
 */
$category_result = $conn->query("SELECT * FROM categories");

/**
 * Retrieve Tasks with JOIN
 */
$result = $conn->query("
    SELECT 
        tasks.id,
        tasks.title,
        tasks.priority,
        tasks.status,
        tasks.due_date,
        tasks.created_at,
        categories.name AS category_name
    FROM tasks
    JOIN categories
    ON tasks.category_id = categories.id
    ORDER BY tasks.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>

<h1>Task Manager</h1>

<!-- Task Creation Form -->
<form method="POST">
    <input type="text" name="title" placeholder="Task title" required>

    <select name="category_id" required>
        <option value="">Select Category</option>
        <?php while($cat = $category_result->fetch_assoc()): ?>
            <option value="<?php echo $cat['id']; ?>">
                <?php echo $cat['name']; ?>
            </option>
        <?php endwhile; ?>
    </select>

    <select name="priority">
        <option value="Low">Low</option>
        <option value="Medium" selected>Medium</option>
        <option value="High">High</option>
    </select>

    <input type="date" name="due_date">

    <button type="submit" name="add_task">Add Task</button>
</form>

<!-- Task Display -->
<div class="task-container">
<?php while($row = $result->fetch_assoc()): ?>
    <div class="task-card">

        <div class="task-header">
            <h3><?php echo $row['title']; ?></h3>
            <span class="priority <?php echo strtolower($row['priority']); ?>">
                <?php echo $row['priority']; ?>
            </span>
        </div>

        <p class="category"><?php echo $row['category_name']; ?></p>

        <p class="status <?php echo strtolower($row['status']); ?>">
            <?php echo $row['status']; ?>
        </p>

        <?php if ($row['due_date']): ?>
            <p class="due">Due: <?php echo $row['due_date']; ?></p>
        <?php endif; ?>

        <div class="actions">
            <a href="?complete=<?php echo $row['id']; ?>">Complete</a>
            <a href="?delete=<?php echo $row['id']; ?>">Delete</a>
        </div>

    </div>
<?php endwhile; ?>
</div>

</body>
</html>