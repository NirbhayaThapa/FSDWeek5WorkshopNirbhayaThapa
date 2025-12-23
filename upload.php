<?php
include 'header.php';
include 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $uploadedFile = uploadPortfolioFile($_FILES['portfolio']);
        echo "<p>File uploaded successfully: $uploadedFile</p>";
    } catch (Exception $e) {
        echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<form method="post" enctype="multipart/form-data">
    <label>Select Portfolio File (PDF, JPG, PNG | Max 2MB):</label><br><br>
    <input type="file" name="portfolio"><br><br>
    <input type="submit" value="Upload File">
</form>

<?php include 'footer.php'; ?>
