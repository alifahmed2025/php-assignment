<?php

$users = [" rAHim@gmail.com ", " kArim@outlook.com ", " sUmi@yahoo.com "];

foreach ($users as $user) {

    // Step 1: Remove extra spaces
    $user = trim($user);

    // Step 2: Split email
    $parts = explode("@", $user);

    $name = $parts[0];
    $domain = $parts[1];

    // Step 3: Format name
    $name = strtolower($name);
    $name = ucfirst($name);

    // Step 4: Output
    echo "Name: $name, Domain: $domain\n";
}

?>