<!DOCTYPE html>
<html>
<head>
    <title><?= $page_title ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f5f6fa; }
        h1 { margin-bottom: 4px; }
        .sub { color: #777; margin-bottom: 24px; }

        .logo-box { background: #fff; padding: 16px; border-radius: 6px; margin-bottom: 24px; display: flex; align-items: center; gap: 16px; }
        .logo-box img { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #2f3542; }

        .slides-wrap { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 30px; }
        .slide-card { width: 180px; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,0.1); }
        .slide-card .img-wrap { width: 100%; height: 300px; background: #000 center/cover no-repeat; position: relative; }
        .slide-card .num { position: absolute; top: 6px; left: 6px; background: rgba(0,0,0,0.6); color: #fff; font-size: 12px; padding: 2px 7px; border-radius: 10px; }
        .slide-card .text { padding: 8px; font-size: 13px; }
        .slide-card .headline { font-weight: bold; }
        .slide-card .subheadline { color: #666; font-size: 12px; }
        .slide-actions { display: flex; justify-content: space-between; padding: 6px 8px; background: #f1f2f6; }
        .slide-actions a { font-size: 12px; text-decoration: none; color: #2f3542; }

        .add-card { width: 180px; height: 300px; border: 2px dashed #ccc; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #999; }

        .form-box { max-width: 500px; background: #fff; padding: 24px; border-radius: 6px; }
        label { display: block; margin-top: 14px; font-weight: bold; font-size: 14px; }
        input[type=text], input[type=file] { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .btn-save { margin-top: 20px; background: #2f3542; color: #fff; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
        .limit-msg { background: #fff3cd; padding: 12px; border-radius: 6px; color: #856404; max-width: 500px; }
        .back-link { display: inline-block; margin-bottom: 16px; }
    </style>
</head>
<body>

    <a href="<?= base_url('admin/webstories') ?>" class="back-link">&larr; Back to All Stories</a>
    <h1><?= $story->title ?></h1>
    <p class="sub"><?= $slide_count ?> / 5 slides added</p>

    <!-- LOGO -->
    <div class="logo-box">
        <?php if ($story->logo_image): ?>
            <img src="<?= base_url($story->logo_image) ?>">
            <span>Story logo set.</span>
        <?php else: ?>
            <span>No logo uploaded yet.</span>
        <?php endif; ?>

        <form action="<?= base_url('admin/webstories/upload_logo') ?>" method="post" enctype="multipart/form-data" style="margin-left:auto; display:flex; gap:8px; align-items:center;">
            <input type="hidden" name="story_id" value="<?= $story->id ?>">
            <input type="file" name="logo_image" required>
            <button type="submit" class="btn-save" style="margin-top:0;">Upload Logo</button>
        </form>
    </div>

    <!-- SLIDES -->
    <div class="slides-wrap">
        <?php foreach ($slides as $slide): ?>
            <div class="slide-card">
                <div class="img-wrap" style="background-image:url('<?= base_url($slide->background_image) ?>');">
                    <span class="num">#<?= $slide->slide_order ?></span>
                </div>
                <div class="text">
                    <div class="headline"><?= htmlspecialchars($slide->headline) ?></div>
                    <div class="subheadline"><?= htmlspecialchars($slide->subheadline) ?></div>
                </div>
                <div class="slide-actions">
                    <a href="<?= base_url('admin/webstories/move_slide/' . $slide->id . '/up') ?>">&uarr;</a>
                    <a href="<?= base_url('admin/webstories/move_slide/' . $slide->id . '/down') ?>">&darr;</a>
                    <a href="<?= base_url('admin/webstories/duplicate_slide/' . $slide->id) ?>">Copy</a>
                    <a href="<?= base_url('admin/webstories/delete_slide/' . $slide->id) ?>" onclick="return confirm('Delete this slide?')">Delete</a>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if ($slide_count < 5): ?>
            <div class="add-card">+ Add slide below</div>
        <?php endif; ?>
    </div>

    <!-- ADD SLIDE FORM -->
    <?php if ($slide_count < 5): ?>
        <div class="form-box">
            <h3>Add New Slide</h3>
            <form action="<?= base_url('admin/webstories/add_slide') ?>" method="post" enctype="multipart/form-data">
                <input type="hidden" name="story_id" value="<?= $story->id ?>">

                <label>Slide Image</label>
                <input type="file" name="background_image" required>

                <label>Headline</label>
                <input type="text" name="headline" required>

                <label>Subheadline</label>
                <input type="text" name="subheadline">

                <label>Button Text (optional)</label>
                <input type="text" name="button_text">

                <label>Button URL (optional)</label>
                <input type="text" name="button_url">

                <button type="submit" class="btn-save">Add Slide</button>
            </form>
        </div>
    <?php else: ?>
        <div class="limit-msg">Maximum of 5 slides reached for this story.</div>
    <?php endif; ?>

</body>
</html>