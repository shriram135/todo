<?php
require_once 'db.php';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_tasks'])) {
    if (!empty($_POST['completed_tasks'])) {
        foreach ($_POST['completed_tasks'] as $task_id) {
            $stmt = $conn->prepare("UPDATE tasks SET status = 1 WHERE id = ?");
            $stmt->bind_param("i", $task_id);
            $stmt->execute();
        }
    }
}

// Handle task filter
$category = $_GET['category'] ?? 'daily';
$stmt = $conn->prepare("SELECT * FROM tasks WHERE category = ?");
$stmt->bind_param("s", $category);
$stmt->execute();
$result = $stmt->get_result();
$tasks = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>To-Do App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">

    <h2 class="mb-4 text-center">📝 To-Do Task Manager</h2>

    <!-- Add Task -->
    <form method="POST" action="add_task.php" class="row g-3 mb-4">
        <div class="col-md-6">
            <input type="text" name="title" class="form-control" placeholder="Enter your task" required>
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select" required>
                <option value="">Select Category</option>
                <option value="daily">Daily</option>
                <option value="weekly">Weekly</option>
                <option value="monthly">Monthly</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">Add Task</button>
        </div>
    </form>

    <!-- Filter Buttons -->
    <div class="mb-4 text-center">
        <a href="?category=daily" class="btn btn-outline-dark me-2 <?= $category == 'daily' ? 'active' : '' ?>">Daily</a>
        <a href="?category=weekly" class="btn btn-outline-dark me-2 <?= $category == 'weekly' ? 'active' : '' ?>">Weekly</a>
        <a href="?category=monthly" class="btn btn-outline-dark <?= $category == 'monthly' ? 'active' : '' ?>">Monthly</a>
    </div>

    <!-- Task List -->
    <form method="POST">
        <table class="table table-bordered bg-white">
            <thead class="table-secondary">
                <tr>
                    <th>#</th>
                    <th>Task</th>
                    <th>Status</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($tasks) === 0): ?>
                    <tr>
                        <td colspan="4" class="text-center">No tasks found for <?= htmlspecialchars($category) ?>.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($tasks as $index => $task): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($task['title']) ?></td>
                            <td>
                                <?php if ($task['status']): ?>
                                    ✅ Completed
                                <?php else: ?>
                                    <input type="checkbox" name="completed_tasks[]" value="<?= $task['id'] ?>">
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="delete_task.php?id=<?= $task['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if (count($tasks) > 0): ?>
            <button type="submit" name="update_tasks" class="btn btn-success mt-2">Submit</button>
        <?php endif; ?>
    </form>
</div>
</body>
</html>
