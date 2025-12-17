<?php
$host='localhost';
$username='root';
$password='';
$db='form';



$connect=mysqli_connect($host,$username,$password,$db);
if($connect==true){
	echo "Connection built";
}
else{
	echo mysqli_connect_error();
}

?>