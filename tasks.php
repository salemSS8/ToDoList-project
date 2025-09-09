<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_task'])) {
    $task_name = trim($_POST['task_name']);
    if (!empty($task_name)) {
        $sql = "INSERT INTO tasks (task_name) VALUES (:task_name)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['task_name' => $task_name]);
        header('Location: index.php');
    }
}

if (isset($_POST['toggle_status'])) {
    $id = $_POST['task_id'];
    $status = $_POST['current_status'] === 'pending' ? 'completed' : 'pending';
    
    $sql = "UPDATE tasks SET status = :status WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['status' => $status, 'id' => $id]);
    header('Location: index.php');
}

if (isset($_POST['delete_task'])) {
    $id = $_POST['task_id'];
    $sql = "DELETE FROM tasks WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    header('Location: index.php');
}
?> 