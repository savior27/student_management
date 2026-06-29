<?php
$hash = password_hash("166008", PASSWORD_DEFAULT); // automatically salted and secure
echo $hash;
?>