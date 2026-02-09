<?php

$servername = "localhost";
$username = "root";
$password = "1234";
$dbname = "tablestaff";

$conn = mysqli_connect($servername, $username, $password, $dbname);

//check connection
if($conn){
    // echo "Connection successful";
} else {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT emp_number,first_name,second_name, department, salary  FROM users "; //LIMIT 10
$result = mysqli_query($conn, $sql);

if($result){
    if(mysqli_num_rows($result) > 0){
        //output data of each row
        while($row = mysqli_fetch_assoc($result)){
            echo "Employee Number: " . $row["emp_number"]. " - Name: " . $row["first_name"]. " " . $row["second_name"]. " - Department: " . $row["department"]. " - Salary: " . $row["salary"]. "<br>";
        }
    } else {
        echo "0 results";
    }
} else {
    echo "Query failed: " . mysqli_error($conn);
} 
mysqli_close($conn);
?>