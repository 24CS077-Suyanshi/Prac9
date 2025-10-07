<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize Inputs
    $name = htmlspecialchars(trim($_POST["name"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $age = htmlspecialchars(trim($_POST["age"]));

    // CSV Format
    $data = "$name,$email,$age\n";

    // Save to CSV File
    $file = fopen("data.csv", "a"); // append mode
    fwrite($file, $data);
    fclose($file);

    // Optional: Save to JSON as well
    $json_data = ["name" => $name, "email" => $email, "age" => $age];
    $json_file = 'data.json';

    if (file_exists($json_file)) {
        $existing_data = json_decode(file_get_contents($json_file), true);
    } else {
        $existing_data = [];
    }

    $existing_data[] = $json_data;
    file_put_contents($json_file, json_encode($existing_data, JSON_PRETTY_PRINT));

    echo "<h3>Thank you! Your data has been submitted.</h3>";
    echo "<a href='index.html'>Go Back</a> | <a href='display.php'>View JSON Data</a>";
    
}
?>
