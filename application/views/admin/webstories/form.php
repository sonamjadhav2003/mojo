<!DOCTYPE html>
<html>
<head>
    <title><?= $page_title ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f5f6fa; }
        .form-box { max-width: 500px; background: #fff; padding: 24px; border-radius: 6px; }
        label { display: block; margin-top: 14px; font-weight: bold; font-size: 14px; }
        input[type=text] { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .error { color: #e74c3c; font-size: 13px; }
        .btn-save { margin-top: 20px; background: #2f3542; color: #fff; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>

    <h1><?= $page_title ?></h1>

    <div class="form-box">
        <?= validation_errors('<div class="error">', '</div>') ?>

       <form action="<?= base_url('admin/webstories/save') ?>" method="post">

            <label>Story Title</label>
            <input type="text" name="title" value="<?= set_value('title') ?>">

            <label>Category</label>
            <input type="text" name="category" value="<?= set_value('category') ?>">

            <label>Author</label>
            <input type="text" name="author" value="<?= set_value('author') ?>">

            <button type="submit" class="btn-save">Save & Continue</button>
        </form>
    </div>

</body>
</html>