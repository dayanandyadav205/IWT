<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>PHP Decision</title>
</head>

<body>
    <?php
    include '../include/header.php';
    ?>
    <main>
        <h1>PHP Decision</h1>
        <h2>If else conditions</h2>
        <h1>PHP Simple Program 2</h1>
        <form action="" method="POST">
            <input type="text" name="fname" placeholder="first name">
            <input type="number" name="percentage" placeholder="percentage">
            <br>
            <input type="submit" name="submit">
        </form>
    </main>
    <?php
    if (isset($_POST['submit'])) {
        $fname =  $_POST['fname'];
        $percentage = $_POST['percentage'];

        echo "Hello " . $fname . "<br/>";

        if ($percentage > 60) {
            echo "You are passed with first division";
        } else {
            echo "You are not passed in first division";
        }
    }
    ?>

    <?php


    // include '../include/footer.php'; 
    ?>

</body>

</html>