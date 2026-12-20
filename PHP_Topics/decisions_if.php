<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Decisions & Looping</title>
</head>

<body>
    <?php
    include '../include/header.php'; 
    ?>

    <h1>Decisions & Looping</h1>

    <h1>PHP Decision</h1>
    <h2>If conditions</h2>
    <h1>PHP Simple Program 2</h1>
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

        if ($percentage > 60) {
            echo "You are passed with first division";
        }
    }
    ?>

    <?php
    // include '../include/footer.php'; 
    ?>

</body>

</html>