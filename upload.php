<?php
include 'header.php';

//------------------------------- Custom Function .................................................

function uploadPortfolioFile($file) { //$file = $_FILES['portfolio'] =  'name' => 'portfolio.pdf', 'size' = ]

    // Allowed file types
    $allowedTypes = ['pdf', 'jpg', 'png'];

    // Max file size = 2MB //converting to bytes
    $maxSize = 2 * 1024 * 1024;

    // Getting file name
    $originalName = $file['name'];

    // Getting file size
    $fileSize = $file['size'];

    // Getting file extension
    $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    // Checking file type
    $fileTypeFound = false; 

    foreach ($allowedTypes as $type) {
        if ($fileExt == $type) {
        $fileTypeFound = true; 
        break;     
        }
    }

    if (!$fileTypeFound) {
        throw new Exception("Invalid file type. Only PDF, JPG, PNG allowed.");
    }

    // Checking file size
    if ($fileSize > $maxSize) {
        throw new Exception("File size exceeds 2MB.");
    }

    // Renaming file (using string functions)
    $newFileName = "portfolio_" . time() . "." . $fileExt; //Renaming file for unique fileName: portfolio_1700000000.pdf

    // Upload directory path
    $uploadDir = "uploads/";

    // Checking if uploads folder exists
    if (!is_dir($uploadDir)) { //is_dir() = checks if this folder exists
        throw new Exception("Upload directory not found.");
    }

    // Final file path for storing file
    $destination = $uploadDir . $newFileName;

    // Moving uploaded file from temporary folder to our folder //Why move -> When a file is uploaded via a form, PHP puts it in a temporary folder : /tmp/php12345 , since, This temp file is not inside our project folder, so VS Code can’t see it. and PHP deletes this temp file automatically at the end of the request.
    if (!move_uploaded_file($file['tmp_name'], $destination)) { //$_FILES['portfolio']['tmp_name'] = temporary folder storage location
        throw new Exception("Failed to upload file.");
    }

    // Returning fileName after successful execution
    return $newFileName;
}

//.................................................................................................

// Handling form submission
if (isset($_POST['submit'])) { //If form is submitted by post method then call our functions

    try {
        $uploadedFileName = uploadPortfolioFile($_FILES['portfolio']);
        echo "<script>alert('File uploaded successfully: $uploadedFileName');</script>";
    } catch (Exception $e) {
        echo "<script>alert('" . $e->getMessage() . "');</script>";
    }
}

?>

<!-- HTML Form................................................................. -->
<h2>Upload Portfolio</h2>

<form action="" method="post" enctype="multipart/form-data">
    <label>Upload Portfolio (PDF / JPG / PNG):</label><br><br>
    <input type="file" name="portfolio"><br><br>

    <input type="submit" name="submit" value="Upload File">
</form>

<?php
include 'footer.php';
?>
