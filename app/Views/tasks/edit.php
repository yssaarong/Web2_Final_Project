<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
</head>
<body>
    <h1>Edit Task</h1>

    <?php if (!empty($errors)): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo $escape($error); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" action="/tasks/<?php echo $escape($task->id); ?>">
        <label for="title">Title:</label><br />
        <input type="text" id="title" name="title" value="<?php echo $escape($task->title); ?>" /><br /><br />

        <label for="description">Description:</label><br />
        <textarea id="description" name="description" rows="4" cols="50"><?php echo $escape($task->description); ?></textarea><br /><br />

        <label for="status">Status:</label><br />
        <select id="status" name="status">
            <option value="pending" <?php echo $task->status === 'pending' ? 'selected' : ''; ?>>Pending</option>
            <option value="completed" <?php echo $task->status === 'completed' ? 'selected' : ''; ?>>Completed</option>
        </select><br /><br />

        <button type="submit">Update Task</button>
        <a href="/tasks">Cancel</a>
    </form>

    <hr />
    <form method="POST" action="/tasks/<?php echo $escape($task->id); ?>/delete">
        <button type="submit">Delete Task</button>
    </form>
</body>
</html>
