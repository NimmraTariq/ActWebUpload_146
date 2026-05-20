<?php
$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

// Only allow image formats
$allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
if (!in_array($fileType, $allowed)) {
    header("Location: index.php?msg=type");
    exit;
}

// Check if file already exists
if (file_exists($target_file)) {
    $uploadOk = 0;
}

// Check file size (500KB max)
if ($_FILES["fileToUpload"]["size"] > 500000) {
    $uploadOk = 0;
}

if ($uploadOk == 0) {
    header("Location: index.php?msg=error");
    exit;
} else {
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        header("Location: index.php?msg=success");
    } else {
        header("Location: index.php?msg=error");
    }
}
exit;
?>