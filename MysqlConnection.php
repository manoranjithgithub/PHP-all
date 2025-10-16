<?php
$connection = mysqli_connect("localhost", "root", "password", "studentdb");
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}
else{
    echo "Connected successfully";
}
//  $query = "select * from std_table";
//  $stmt = mysqli_query($connection, $query);
// while($row = mysqli_fetch_array($stmt, MYSQLI_ASSOC)){
//     echo $row['std_name']. '</br>';
// }
?>