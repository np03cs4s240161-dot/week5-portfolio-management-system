<?php
require 'header.php';
require 'functions.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES['portfolio'])) {
    try {
        $message = uploadPortfolioFile($_FILES['portfolio']);
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>

<h2>Upload Portfolio</h2>
<p><strong><?= $message ?></strong></p>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="portfolio"><br><br>
    <input type="submit" value="Upload File">
</form>

<?php require 'footer.php'; ?>
