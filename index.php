<?php require_once 'tasks.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>To-Do List</h1>
        
        <form class="add-task-form" method="POST" action="">
            <input type="text" name="task_name" placeholder="Add a new task..." required>
            <button type="submit" name="add_task">Add Task</button>
        </form>

        <div class="task-list">
            <?php
            $sql = "SELECT * FROM tasks ORDER BY created_at DESC";
            $stmt = $pdo->query($sql);
            while ($task = $stmt->fetch(PDO::FETCH_ASSOC)):
            ?>
                <div class="task-item <?php echo $task['status']; ?>">
                    <span class="task-name"><?php echo htmlspecialchars($task['task_name']); ?></span>
                    <div class="task-actions">
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                            <input type="hidden" name="current_status" value="<?php echo $task['status']; ?>">
                            <button type="submit" name="toggle_status" class="status-btn">
                                <?php echo $task['status'] === 'pending' ? '☐' : '☑'; ?>
                            </button>
                        </form>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                            <button type="submit" name="delete_task" class="delete-btn">🗑️</button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html> 