<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Best Destinations in Philippines</title>

<!-- Icons -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<link rel="stylesheet" href="style.css" />
</head>

<body>

<div class="story-wrapper">

    <!-- Left Slide Icon -->
    <button class="slide-btn left">
        <i class="fa-solid fa-chevron-left"></i>
    </button>

    <!-- Stories -->
    <div class="container">

        <div class="column">
            <?php include 'bio1.php'; ?>
        </div>

        <div class="column">
            <?php include 'bio2.php'; ?>
        </div>

        <div class="column">
            <?php include 'bio3.php'; ?>
        </div>

        <div class="column">
            <?php include 'bio4.php'; ?>
        </div>

        <div class="column">
            <?php include 'bio5.php'; ?>
        </div>

    </div>

    <!-- Right Slide Icon -->
    <button class="slide-btn right">
        <i class="fa-solid fa-chevron-right"></i>
    </button>

</div>

</body>
</html>