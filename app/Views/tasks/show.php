<!DOCTYPE html>
<html>
<head>
    <title><?php echo $escape($task->title); ?></title>
</head>
<body>
    <h1><?php echo $escape($task->title); ?></h1>
    <p><strong>Status:</strong> <?php echo $escape($task->status); ?></p>
    <p><strong>Description:</strong></p>
    <p><?php echo $escape($task->description); ?></p>

    <hr />
    <a href="/tasks/<?php echo $escape($task->id); ?>/edit">Edit</a>
    <a href="/tasks">Back to Tasks</a>

    <form method="POST" action="/tasks/<?php echo $escape($task->id); ?>/delete">
        <button type="submit">Delete</button>
    </form>
</body>
</html>
