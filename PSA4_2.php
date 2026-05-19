<!DOCTYPE html>
<html>
<head>
    <title>String Functions in PHP</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>

<?php

$names = array(
    "chrisa",
    "john doe",
    "maria clara",
    "andrew",
    "sophia",
    "daniel",
    "angelica",
    "patrick",
    "victoria",
    "charles",
    "isabella",
    "michael",
    "katherine",
    "nathaniel",
    "alexander",
    "jessica",
    "benjamin",
    "samantha",
    "christopher",
    "gabriella"
);

echo "<table>";
echo "<tr>
        <th>Name</th>
        <th>Number of characters</th>
        <th>Uppercase first character</th>
        <th>Replace vowels with @</th>
        <th>Position of letter a</th>
        <th>Reverse name</th>
      </tr>";

foreach($names as $name){

    // Number of characters including spaces
    $length = strlen($name);

    // Uppercase first character
    $uppercase = ucfirst($name);

    // Replace vowels with @
    $replace = preg_replace('/[aeiouAEIOU]/', '@', $name);

    // Position of letter a
    $position = strpos(strtolower($name), "a");

    if($position !== false){
        $position = $position + 1;
    } else {
        $position = "Not Found";
    }

    // Reverse name
    $reverse = strrev($name);

    echo "<tr>
            <td>$name</td>
            <td>$length</td>
            <td>$uppercase</td>
            <td>$replace</td>
            <td>$position</td>
            <td>$reverse</td>
          </tr>";
}

echo "</table>";

?>

</body>
</html>