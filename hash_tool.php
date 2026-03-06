<?php
// Set the password you want to hash here
$passwordToHash = "start123"; 

// Generate the hash
$hashedPassword = password_hash($passwordToHash, PASSWORD_DEFAULT);

echo "<h2>Password Hashing Tool</h2>";
echo "<p><strong>Original Password:</strong> " . htmlspecialchars($passwordToHash) . "</p>";
echo "<p><strong>Generated Hash:</strong> <code>" . $hashedPassword . "</code></p>";
echo "<hr>";
echo "<p>Copy the hash above and paste it into your PostgreSQL 'users' table.</p>";
?>