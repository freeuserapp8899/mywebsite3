<?php
$conn = new mysqli("localhost", "root", "", "mywebsite3");
if ($conn->connect_error) die("Connection failed");
?>
<h2>About Us</h2>
<p>Welcome to My Website! We are a small team passionate about providing great services.</p>
<ul>
    <li>John Doe — Founder & CEO</li>
    <li>Sara Kim — Marketing Manager</li>
    <li>Mike Lee — Developer</li>
    <li>Anna Smith — Designer</li>
    <li>David Chan — Customer Support</li>
</ul>
