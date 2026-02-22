<?php 
$vUrl = $_REQUEST['yt_url'];
$splitUrl = explode("v=", $vUrl);
$id = end($splitUrl);
$api= "https://img.youtube.com/vi/$id/maxresdefault.jpg";
echo "<img src='$api'>"