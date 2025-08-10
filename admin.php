<h1>admin dashboard</h1>
<?php
echo "<script>alert('Hello welcome');</script>";

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "interview";

$conn = mysqli_connect($host, $user, $pass , $dbname);

$qry = "SELECT * FROM users";
$result = mysqli_query($conn, $qry);

if (mysqli_num_rows($result) >0) {
    echo "<table border='1' style='width: 50%; text-align: center; margin: auto; BORDER-COLLAPSE: collapse; bordercolor: black; border:10px solid black;'>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Role</th>
            </tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>" . $row['id'] . "</td>
                <td>" . $row['email'] . "</td>
                <td>" . $row['role'] . "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No users found.";
}
?>