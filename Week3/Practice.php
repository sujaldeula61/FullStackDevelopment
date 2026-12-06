<?php
$photos=[
[
	"image"=>"image/Batman.jpg",
	"caption"=>"Picture of Batman",
	"photographer"=>"Sushant KC"
],
[
	"image"=>"image/Salman Khan.jpg",
	"caption"=>"Picture of html",
	"photographer"=>"Ram Shrestha"

],
[
	"image"=>"image/Spiderman.jpg",
	"caption"=>"Picture of php",
	"photographer"=>"Sita Karki"

],
[
	"image"=>"image/Superman.jpg",
	"caption"=>"Picture of js",
	"photographer"=>"Shreya Adhikari"
],
[
	"image"=>"image/Sushant kc.jpg",
	"caption"=>"Picture of mysql",
	"photographer"=>"Amrita Bhatt"

],
]


?>
<!DOCTYPE html>
<html>
<head>
<title>Extra Class Content</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<h1>My Gallery</h1>
<div class="gallery">
	<?php foreach ($photos as $photo):?>

	<figure>
		<img src="<?=$photo["image"]?>"alt="<?=$photo["caption"]?>">


		<figcaption>
			<strong><?=$photo["caption"]?></strong>
			<h6>Photo by:<?=$photo["photographer"]?></h6>


		</figcaption>
	</figure>
	<?php endforeach; ?>
</div>

</body>
</html>