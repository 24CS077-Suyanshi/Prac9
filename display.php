<?php
$json_file = 'data.json';

if (file_exists($json_file)) {
    $data = json_decode(file_get_contents($json_file), true);
    echo "<h2>Submitted Records</h2>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Name</th><th>Email</th><th>Age</th></tr>";

    foreach ($data as $entry) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($entry['name']) . "</td>";
        echo "<td>" . htmlspecialchars($entry['email']) . "</td>";
        echo "<td>" . htmlspecialchars($entry['age']) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<p>No data available yet.</p>";
}
?>
