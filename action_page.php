<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first = $_POST['firstname'];
    $last = $_POST['lastname'];

    // Append data to names.txt
    $file = fopen("names.txt", "a");
    fwrite($file, "First Name: $first, Last Name: $last\n");
    fclose($file);

    echo "Name saved successfully!";
}
?>
