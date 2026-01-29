<?php
$conn = new mysqli("localhost", "root", "", "mywebsite3");
if ($conn->connect_error) die("Connection failed");

$result = $conn->query("SELECT name, phone, email FROM users");
?>

<h2>User List</h2>
<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Name</th>
        <th>Phone</th>
        <th>Email</th>
    </tr>
    <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['email']; ?></td>
        </tr>
    <?php } ?>
</table>
