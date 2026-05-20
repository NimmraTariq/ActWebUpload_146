<?php
if (isset($_GET['file'])) {
    $file = basename($_GET['file']);
    $path = "uploads/" . $file;
    if (file_exists($path)) {
        unlink($path);
        header("Location: index.php?msg=deleted");
    } else {
        header("Location: index.php?msg=error");
    }
}
exit;
?>