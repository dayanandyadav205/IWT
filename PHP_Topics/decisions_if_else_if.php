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
        <h2>if.....else...if conditions</h2>


        <form action="" method="POST">
            <input type="text" name="fname" placeholder="first name">
            <input type="number" name="percentage" placeholder="percentage">
            <br>
            <input type="submit" name="submit">
        </form>

        <?php
        if (isset($_POST['submit'])) {
            $fname =  $_POST['fname'];
            $percentage = $_POST['percentage'];

            echo "Hello " . $fname . "<br/>";

            if ($percentage > 60 && $percentage <= 100) {
                echo "You are passed with first division";
            } else if ($percentage > 40 && $percentage <= 60) {
                echo "You are passed in second division";
            } else if ($percentage > 30 && $percentage <= 40) {
                echo "You are passed in third division";
            } else {
                echo "You are failed";
            }
        }
        ?>

        <?php
        // include '../include/footer.php'; 
        ?>

</body>

</html>