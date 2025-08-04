<?php
$new_password = "hamsii14"; // Change this to your new password
$hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
echo "Hashed Password: " . $hashed_password;
?>
 