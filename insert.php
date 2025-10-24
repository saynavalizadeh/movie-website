<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>افزودن خبر و سریال</title>
</head>
<body>
    <h2>مدیریت محتوا</h2>

    <!-- پیام موفقیت یا خطا -->
    <?php if (isset($_GET['msg'])): ?>
        <p style="color:green;">
            <?php if ($_GET['msg'] == 'news_ok') echo "✅ خبر با موفقیت اضافه شد."; ?>
            <?php if ($_GET['msg'] == 'series_ok') echo "✅ سریال با موفقیت اضافه شد."; ?>
        </p>
    <?php endif; ?>

    <hr>

    <!-- فرم افزودن خبر -->
    <h3>افزودن خبر جدید</h3>
    <form action="insert_process.php" method="POST" enctype="multipart/form-data">
        <label>عنوان خبر:</label><br>
        <input type="text" name="title" required><br><br>

        <label>محتوا:</label><br>
        <textarea name="content" rows="5" cols="40" required></textarea><br><br>

        <label>دسته‌بندی:</label><br>
        <select name="category" required>
            <option value="movies">فیلم و سریال</option>
            <option value="actors">اخبار بازیگران</option>
        </select><br><br>

        <label>عکس:</label><br>
        <input type="file" name="image"><br><br>

        <button type="submit" name="insert_news">ثبت خبر</button>
    </form>

    <hr>

    <!-- فرم افزودن سریال -->
    <h3>افزودن سریال برتر</h3>
    <form action="insert_process.php" method="POST" enctype="multipart/form-data">
        <label>عنوان سریال:</label><br>
        <input type="text" name="title" required><br><br>

        <label>توضیحات:</label><br>
        <textarea name="description" rows="5" cols="40" required></textarea><br><br>

        <label>عکس:</label><br>
        <input type="file" name="image"><br><br>

        <button type="submit" name="insert_series">ثبت سریال</button>
    </form>
</body>
</html>
