<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Verify POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Post request method required");
}

// Check if files were uploaded
if (empty($_FILES)) {
    exit('$_FILES is empty - is file_uploads enabled in php.ini?');
}

// Check upload errors
if ($_FILES["file"]["error"] !== UPLOAD_ERR_OK) {
    switch ($_FILES["file"]["error"]) {
        case UPLOAD_ERR_PARTIAL: exit("File only partially uploaded");
        case UPLOAD_ERR_NO_FILE: exit("No file was uploaded");
        case UPLOAD_ERR_EXTENSION: exit("File upload stopped by PHP extension");
        case UPLOAD_ERR_FORM_SIZE: exit("File exceeds form MAX_FILE_SIZE");
        case UPLOAD_ERR_INI_SIZE: exit("File exceeds server upload limit");
        case UPLOAD_ERR_NO_TMP_DIR: exit("Missing temporary folder");
        case UPLOAD_ERR_CANT_WRITE: exit("Failed to write to disk");
        default: exit("Unknown upload error");
    }
}

// File size check (1MB)
if ($_FILES["file"]["size"] > 1048576) {
    exit("File too large (max 1MB)");
}

// Verify temporary file
if (!file_exists($_FILES["file"]["tmp_name"])) {
    exit("Temporary file missing");
}

// MIME type validation
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime_type = $finfo->file($_FILES["file"]["tmp_name"]);
$allowed_mimes = ["application/pdf"];

if (!in_array($mime_type, $allowed_mimes)) {
    exit("Invalid file type. Only PDFs are allowed. Detected type: $mime_type");
}

// File extension check
$ext = strtolower(pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION));
if ($ext !== "pdf") {
    exit("Invalid file extension. Only .pdf files are allowed");
}

// Prepare destination
$upload_dir = __DIR__ . "/upload/";
if (!is_dir($upload_dir)) {
    if (!mkdir($upload_dir, 0755, true)) {
        exit("Failed to create upload directory");
    }
}

// Sanitize filename (without making unique)
$filename = preg_replace('/[^a-zA-Z0-9\.\-_]/', '', $_FILES["file"]["name"]);
$destination = $upload_dir . $filename;

// Check if file already exists
if (file_exists($destination)) {
    exit("File already exists");
}

// Move the file
if (move_uploaded_file($_FILES["file"]["tmp_name"], $destination)) {
    echo "File successfully uploaded to: " . htmlspecialchars($destination);
} else {
    $error = error_get_last();
    exit("Failed to move file. Error: " . print_r($error, true));
}
?>