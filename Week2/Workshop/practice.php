<?php
$name="Buff";
$age=21;
$image="image/Spiderman.jpg";
$new="I am Spiderman";

$resources=[
"title"=>"CSS layout guide",
"image"=>"image/Spiderman.jpg"
];
?>

<!DOCTYPE html>
<html>
<head>
<title>Week2-acessing values from php variables in html</title>

<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Title:<?=$resources["title"]?></h1>
<h1><?=$name ?></h1>
<h3>My age is:<?=$age ?></h3>
<img src="<?=$image?>" alt="<?= $new?>"/>
<img src="<?=$resources["image"]?>"/>
</body>
</html>