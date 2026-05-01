<?php
$to="soumosantra588@gmail.com";
$subject="for the experience";
$messeege="Soumyajit santra";
$headers="from: soumyajitsantra699@gmail.com";
if(mail($to,$subject,$messeege,$headers)){
    echo "meesge sent suuccessfully";
}else{
   echo  "meesege not send";
}
?>