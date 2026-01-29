<?php
$conn = new mysqli("localhost", "root", "", "mywebsite3");
if ($conn->connect_error) die("Connection failed");
?>
<h2>Contact Us</h2>
<p>Reach us at:</p>
<ul>
    <li>John Doe — Email: john@example.com — Phone: 012345678</li>
    <li>Sara Kim — Email: sara@example.com — Phone: 098765432</li>
</ul>
