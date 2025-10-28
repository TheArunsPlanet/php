<?php
require_once __DIR__ . '/classes/Todo.php';


$todoObj = new Todo();

// Handle add / done / undone / delete actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (!empty($_POST['todo'])) {
        $todo = trim($_POST['todo']);
        $todoObj->add($todo);
        header("Location: todo.php");
        exit;
    }

    if (!empty($_POST['done'])) {
        $todoObj->done((int)$_POST['done']);
        header("Location: todo.php");
        exit;
    }

    if (!empty($_POST['undone'])) {
        $todoObj->undone((int)$_POST['undone']);
        header("Location: todo.php");
        exit;
    }

    if (!empty($_POST['delete'])) {
        $todoObj->delete((int)$_POST['delete']);
        header("Location: todo.php");
        exit;
    }
}

$todos = $todoObj->getAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Todo List</title>
    <link rel="stylesheet" href="styles/styles.css">
</head>
<body>
<div class="container">
    <h1>Todo List</h1>

    <form action="todo.php" method="post" class="add-form">
        <input type="text" name="todo" placeholder="Add new todo" required>
        <button type="submit">Add</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Task</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($todos)): ?>
                <tr><td colspan="4" class="no-data">No tasks yet</td></tr>
            <?php else: ?>
                <?php foreach ($todos as $index => $row): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td class="<?= $row['done'] ? 'done-text' : '' ?>">
                            <?= htmlspecialchars($row['todo']) ?>
                        </td>
                        <td><?= $row['done'] ? 'Completed' : 'Pending' ?></td>
                        <td>
                            <?php if (!$row['done']): ?>
                                <form action="todo.php" method="post">
                                    <input type="hidden" name="done" value="<?= $row['id'] ?>">
                                    <button class="btn btn-done" type="submit">Done</button>
                                </form>
                            <?php else: ?>
                                <form action="todo.php" method="post">
                                    <input type="hidden" name="undone" value="<?= $row['id'] ?>">
                                    <button class="btn btn-undone" type="submit">Undo</button>
                                </form>
                            <?php endif; ?>

                            <form action="todo.php" method="post">
                                <input type="hidden" name="delete" value="<?= $row['id'] ?>">
                                <button class="btn btn-delete" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
