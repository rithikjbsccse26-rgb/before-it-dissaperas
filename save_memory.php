
<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}

$title = trim($_POST["title"] ?? "");
$place = trim($_POST["place"] ?? "");
$category = trim($_POST["category"] ?? "");
$story = trim($_POST["story"] ?? "");
$memoryDate = $_POST["memoryDate"] ?? date("Y-m-d");

if ($title === "" || $place === "" || $category === "" || $story === "") {
    exit("Please complete all required fields.");
}

$image = "";

if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES["photo"]["error"] !== UPLOAD_ERR_OK) {
        exit("Photo upload failed.");
    }

    if ($_FILES["photo"]["size"] > 1024 * 1024) {
        exit("Photo must be smaller than 1 MB.");
    }

    $allowedTypes = ["image/jpeg", "image/png", "image/gif", "image/webp"];
    $fileType = mime_content_type($_FILES["photo"]["tmp_name"]);

    if (!in_array($fileType, $allowedTypes, true)) {
        exit("Please upload a JPG, PNG, GIF or WEBP image.");
    }

    $imageData = base64_encode(file_get_contents($_FILES["photo"]["tmp_name"]));
    $image = "data:" . $fileType . ";base64," . $imageData;
}

$id = "user-" . time() . "-" . bin2hex(random_bytes(4));

$stmt = $conn->prepare(
    "INSERT INTO memories (id, title, place, category, story, image, memory_date)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "sssssss",
    $id,
    $title,
    $place,
    $category,
    $story,
    $image,
    $memoryDate
);

if ($stmt->execute()) {
    echo "<h1>Memory saved successfully!</h1>";
    echo "<p>Your memory has been stored in the MySQL database.</p>";
    echo '<p><a href="share.html">Add another memory</a></p>';
    echo '<p><a href="memories.html">Visit the memory archive</a></p>';
} else {
    echo "Could not save memory: " . htmlspecialchars($stmt->error);
}

$stmt->close();
$conn->close();
?>
