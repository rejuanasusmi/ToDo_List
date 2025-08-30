<?php
session_start();

// Initialize tasks array if not exists
if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}

// Add new task
if (isset($_POST['add_task'])) {
    $task_name = trim($_POST['task_name']);
    $task_type = trim($_POST['task_type']);
    $task_date = trim($_POST['task_date']);
    
    if ($task_name != "") {
        $_SESSION['tasks'][] = [
            'name' => $task_name,
            'type' => $task_type,
            'date' => $task_date,
            'status' => 'Ongoing'
        ];
    }
}

// Mark task as complete
if (isset($_GET['complete'])) {
    $id = $_GET['complete'];
    if (isset($_SESSION['tasks'][$id])) {
        $_SESSION['tasks'][$id]['status'] = 'Completed';
    }
}

// Delete task
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if (isset($_SESSION['tasks'][$id])) {
        unset($_SESSION['tasks'][$id]);
        $_SESSION['tasks'] = array_values($_SESSION['tasks']); // Reindex
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>To-Do List Dashboard</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #74ebd5, #9face6);
            margin: 0;
            padding: 0;
        }
        header {
            background: #4e54c8;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 26px;
            font-weight: bold;
            box-shadow: 0 3px 6px rgba(0,0,0,0.2);
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
        }
        .task-form {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .task-form input, .task-form select {
            flex: 1;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
            transition: 0.3s;
        }
        .task-form input:focus, .task-form select:focus {
            border-color: #4e54c8;
        }
        .task-form button {
            background: #4e54c8;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 20px;
            cursor: pointer;
            transition: 0.3s;
        }
        .task-form button:hover {
            background: #6a11cb;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 14px;
            text-align: center;
        }
        th {
            background: #4e54c8;
            color: white;
            font-weight: 600;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .btn {
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn-complete {
            background: #28a745;
            color: white;
        }
        .btn-complete:hover {
            background: #218838;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        .btn-delete:hover {
            background: #c82333;
        }
        .status-ongoing {
            color: #ff9800;
            font-weight: bold;
        }
        .status-completed {
            color: #28a745;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <header>📝 To-Do List Dashboard</header>
    <div class="container">
        <div class="task-form">
            <form method="POST" style="width:100%;display:flex;gap:10px;flex-wrap:wrap;">
                <input type="text" name="task_name" placeholder="Task Name" required>
                <input type="date" name="task_date">
                <select name="task_type">
                    <option value="Work">Work</option>
                    <option value="Study">Study</option>
                    <option value="Personal">Personal</option>
                </select>
                <button type="submit" name="add_task">➕ Add Task</button>
            </form>
        </div>

        <table>
            <tr>
                <th>#</th>
                <th>Task</th>
                <th>Type</th>
                <th>Deadline</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php if (!empty($_SESSION['tasks'])): ?>
                <?php foreach ($_SESSION['tasks'] as $index => $task): ?>
                    <tr>
                        <td><?= $index+1 ?></td>
                        <td><?= htmlspecialchars($task['name']) ?></td>
                        <td><?= htmlspecialchars($task['type']) ?></td>
                        <td><?= htmlspecialchars($task['date']) ?></td>
                        <td class="<?= $task['status'] == 'Completed' ? 'status-completed' : 'status-ongoing' ?>">
                            <?= htmlspecialchars($task['status']) ?>
                        </td>
                        <td>
                            <?php if ($task['status'] == 'Ongoing'): ?>
                                <a class="btn btn-complete" href="?complete=<?= $index ?>">✔ Complete</a>
                            <?php endif; ?>
                            <a class="btn btn-delete" href="?delete=<?= $index ?>">🗑 Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6">No tasks yet. Add one above 👆</td></tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
