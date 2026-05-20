<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload File</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <div class="card">
        <h1>Unggah File</h1>

        <?php
        if (isset($_GET['msg'])) {
            if ($_GET['msg'] == 'success')
                echo '<div class="message success">File berhasil diunggah!</div>';
            elseif ($_GET['msg'] == 'deleted')
                echo '<div class="message success">File berhasil dihapus!</div>';
            elseif ($_GET['msg'] == 'error')
                echo '<div class="message error">Gagal mengunggah file.</div>';
            elseif ($_GET['msg'] == 'type')
                echo '<div class="message error">Hanya file gambar yang diperbolehkan!</div>';
        }
        ?>

        <form action="upload.php" method="POST" enctype="multipart/form-data">
            <div class="upload-area">
                <p style="margin-bottom:12px; color:#718096;">Pilih gambar (JPG, JPEG, PNG, GIF, WEBP)</p>
                <input type="file" name="fileToUpload" accept="image/*"><br>
            </div>
            <input type="submit" value="Unggah File" name="submit">
        </form>
    </div>

    <div class="card">
        <h2>File yang Diunggah</h2>
        <?php
        $files = glob("uploads/*");
        $imageTypes = ['jpg','jpeg','png','gif','webp','bmp'];
        if (empty($files)) {
            echo '<p class="no-files">Belum ada file yang diunggah.</p>';
        } else {
            echo '<ul class="file-list">';
            foreach ($files as $file) {
                $name = basename($file);
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                echo '<li class="file-item">';
                echo '<div class="file-info">';
                if (in_array($ext, $imageTypes)) {
                    echo '<img src="' . $file . '" alt="' . htmlspecialchars($name) . '">';
                }
                echo '<span class="file-name">' . htmlspecialchars($name) . '</span>';
                echo '</div>';
                echo '<a href="delete.php?file=' . urlencode($name) . '" class="btn-delete" onclick="return confirm(\'Hapus file ini?\')">Hapus</a>';
                echo '</li>';
            }
            echo '</ul>';
        }
        ?>
    </div>

</div>
</body>
</html>