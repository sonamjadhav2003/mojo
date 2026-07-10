<!DOCTYPE html>
<html>
<head>
    <title><?= $page_title ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f5f6fa; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: 10px 14px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #2f3542; color: #fff; }
        .status-draft { color: #e67e22; font-weight: bold; }
        .status-published { color: #27ae60; font-weight: bold; }
        .btn { padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 13px; margin-right: 4px; }
        .btn-new { background: #2f3542; color: #fff; display: inline-block; margin-bottom: 20px; }
    </style>
</head>
<body>

    <h1><?= $page_title ?></h1>

<a href="<?= base_url('admin/webstories/create') ?>" class="btn btn-new">+ Create New Story</a>

    <table>
        <thead>
            <tr>
                <th>Cover</th>
                <th>Title</th>
                <th>Category</th>
                <th>Author</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($stories) > 0): ?>
                <?php foreach ($stories as $story): ?>
                    <tr>
                        <td>—</td>
                        <td><?= htmlspecialchars($story->title) ?></td>
                        <td><?= htmlspecialchars($story->category) ?></td>
                        <td><?= htmlspecialchars($story->author) ?></td>
                        <td class="status-<?= $story->status ?>">
                            <?= ucfirst($story->status) ?>
                        </td>
                        <td><?= date('d M Y', strtotime($story->created_at)) ?></td>
                        <td>
                            <a href="#" class="btn" style="background:#dfe4ea;">Edit</a>
                            <a href="#" class="btn" style="background:#dfe4ea;">Preview</a>
                            <a href="#" class="btn" style="background:#ff6b6b; color:#fff;">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7">No stories yet. Click "Create New Story" to add one.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>