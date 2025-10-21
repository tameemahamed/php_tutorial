<?php
include 'dbcon.php';

$division_id = 5;

$sql = "Select * from divisions where id = ?";
$stmt = $connection->prepare($sql);

$stmt->bind_param('i', $division_id);

$stmt->execute();
$results = $stmt->get_result();

// Check if there are any rows
if ($results->num_rows > 0) {
    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    echo "<tr>";
    
    // Get column names dynamically
    $fields = $results->fetch_fields();
    foreach ($fields as $field) {
        echo "<th>" . htmlspecialchars($field->name) . "</th>";
    }
    echo "</tr>";

    // Reset result pointer and fetch all rows
    $results->data_seek(0);
    while ($row = $results->fetch_assoc()) {
        echo "<tr>";
        foreach ($row as $value) {
            echo "<td>" . htmlspecialchars($value) . "</td>";
        }
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<p>No divisions found.</p>";
}

?>

