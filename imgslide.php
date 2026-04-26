<?php
$total_no_img = 15;
$current = isset($_GET['img']) ? (int)$_GET['img'] : 0;

if (isset($_GET['action'])) {
    if ($_GET['action'] == 'next') {
        $current++;
        if ($current >= $total_no_img) $current = 0;
    }
    if ($_GET['action'] == 'previous') {
        $current--;
        if ($current < 0) $current = $total_no_img - 1;
    }
}
$image = "images/im" . $current . ".jpg";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Image Slider</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="slider-container">
        <img src="<?php echo $image; ?>" alt="Slider Image">

        <a class="arrow left" href="imgslide.php?img=<?php echo $current; ?>&action=previous">❮</a>

        <a class="arrow right" href="imgslide.php?img=<?php echo $current; ?>&action=next">❯</a>
    </div>

    <div class="btn-container">
        <a href="index.html" class="btn">Back to Home</a>
    </div>

</body>
</html>