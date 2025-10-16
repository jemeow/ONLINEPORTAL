<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Announcements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2 class="mb-4 text-center">📢 Announcements</h2>

    <?php if (empty($announcements)): ?>
        <div class="alert alert-info text-center">No announcements available.</div>
    <?php else: ?>
        <div class="list-group">
            <?php foreach ($announcements as $item): ?>
                <div class="list-group-item">
                    <h5><?= esc($item['title']) ?></h5>
                    <small class="text-muted"><?= esc($item['created_at']) ?></small>
                    <p class="mt-2"><?= esc($item['content']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</body>
</html>
