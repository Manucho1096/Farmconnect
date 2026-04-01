<?php

$price=$_GET['price'];

if($price < 50){
echo "Increase price (High demand)";
}else{
echo "Good pricing";
}
?>