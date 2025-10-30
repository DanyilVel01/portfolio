<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

   
    $entry = "Name: $name\nEmail: $email\nMessage:\n$message\n-----------------\n";

    file_put_contents('messages.txt', $entry, FILE_APPEND);

   
    echo "<h2>Thank you, $name! Your message has been saved.</h2>";
}
?>


