<?php
echo "<h2>Registration Details</h2>";

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collect form data
    $firstname = isset($_POST["firstname"]) ? htmlspecialchars(trim($_POST["firstname"])) : "";
    $lastname = isset($_POST["lastname"]) ? htmlspecialchars(trim($_POST["lastname"])) : "";
    $regnumber = isset($_POST["regnumber"]) ? htmlspecialchars(trim($_POST["regnumber"])) : "";
    $department = isset($_POST["department"]) ? htmlspecialchars(trim($_POST["department"])) : "";
    $gender = isset($_POST["gender"]) ? htmlspecialchars(trim($_POST["gender"])) : "";

    // Handle units (checkboxes)
    $units = "";
    if (isset($_POST["units"]) && is_array($_POST["units"])) {
        $units = implode(", ", array_map('htmlspecialchars', $_POST["units"]));
    }

    // Handle file upload
    $photoInfo = "No photo uploaded";
    if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) {
        $fileName = $_FILES["photo"]["name"];
        $fileSize = $_FILES["photo"]["size"];
        $fileType = $_FILES["photo"]["type"];
        $photoInfo = "File: $fileName ($fileType, " . round($fileSize / 1024, 2) . " KB)";
    }

    // Display the collected data
    echo "<div style='border:1px solid #ccc; padding:15px; max-width:500px; margin:auto;'>";
    echo "<p><strong>First Name:</strong> " . ($firstname ? $firstname : "Not provided") . "</p>";
    echo "<p><strong>Last Name:</strong> " . ($lastname ? $lastname : "Not provided") . "</p>";
    echo "<p><strong>Registration Number:</strong> " . ($regnumber ? $regnumber : "Not provided") . "</p>";
    echo "<p><strong>Department:</strong> " . ($department ? $department : "Not selected") . "</p>";
    echo "<p><strong>Gender:</strong> " . ($gender ? ucfirst($gender) : "Not selected") . "</p>";

    if ($units) {
        echo "<p><strong>Selected Units:</strong> " . $units . "</p>";
    } else {
        echo "<p><strong>Selected Units:</strong> None selected</p>";
    }

    echo "<p><strong>Photo:</strong> " . $photoInfo . "</p>";
    echo "</div>";

    // Optional: Save to database or file
    // saveToFile($firstname, $lastname, $regnumber, $department, $gender, $units);

} else {
    echo "<p style='color:red;'>No form data submitted. Please go back and fill the registration form.</p>";
}

// Optional function to save data to a file
function saveToFile($firstname, $lastname, $regnumber, $department, $gender, $units)
{
    $data = date("Y-m-d H:i:s") . "," .
        $firstname . "," .
        $lastname . "," .
        $regnumber . "," .
        $department . "," .
        $gender . "," .
        $units . "\n";

    file_put_contents("registrations.csv", $data, FILE_APPEND);
}

// Back link
echo "<br><a href='javascript:history.back()'>Go Back to Form</a>";
?>