<!DOCTYPE html>
<html>
<head>
    <title>Tasks</title>
</head>
<body>
    <h1>Tasks</h1>
    <a href="/tasks/create">Create Task</a>
    <hr />

    <?php if (empty($tasks)): ?>
        <p>No tasks found.</p>
    <?php else: ?>
        <table border="1" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($tasks as $task): ?>
                <tr>
                    <td><?php echo $escape($task->id); ?></td>
                    <td><?php echo $escape($task->title); ?></td>
                    <td><?php echo $escape($task->status); ?></td>
                    <td>
                        <a href="/tasks/<?php echo $escape($task->id); ?>">View</a>
                        <a href="/tasks/<?php echo $escape($task->id); ?>/edit">Edit</a>
                        <form method="POST" action="/tasks/<?php echo $escape($task->id); ?>/delete">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
    
    <hr />
    <a href="/">Back to Home</a>
</body>
</html>
