<!DOCTYPE html>
<html>
<head>
    <title>Create Task</title>
</head>
<body>
    <h1>Create New Task</h1>

    <?php if (!empty($errors)): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo $escape($error); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" action="/tasks">
        <label for="title">Title:</label><br />
        <input
            type="text"
            id="title"
            name="title"
            value="<?php echo $escape($old['title'] ?? ''); ?>"
        /><br /><br />

        <label for="description">Description:</label><br />
        <textarea id="description" name="description" rows="4" cols="50"><?php echo $escape($old['description'] ?? ''); ?></textarea><br /><br />

        <button type="submit">Create Task</button>
        <a href="/tasks">Cancel</a>
    </form>
</body>
</html>
