<?php
include 'config.php';

$alters = [
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS phone VARCHAR(20) DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS emergency_contact VARCHAR(20) DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS nid VARCHAR(50) DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS occupation VARCHAR(100) DEFAULT NULL",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS status VARCHAR(20) NOT NULL DEFAULT 'pending'"
];

foreach ($alters as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "Column added successfully: $sql \n";
    } else {
        echo "Error altering table: " . $conn->error . "\n";
    }
}

$conn->close();
?>