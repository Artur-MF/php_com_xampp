<?php
header('Content-type: application/json');
header("Access-Control-Allow-Origin: *"); 
$host = "localhost";
$uname = "root";
$pwd = "";
$database = "dbcarros";
$con = mysqli_connect($host, $uname, $pwd, $database);

$data=array(); 
$q=mysqli_query($con, "SELECT * FROM tblcarros WHERE fabricante NOT IN ('fiat', 'chevrolet')"); 


while ($row=mysqli_fetch_array($q)){		
    $data[]=$row; 
}
echo json_encode($data); 

?>