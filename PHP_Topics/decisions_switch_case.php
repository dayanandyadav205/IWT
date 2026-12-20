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
    <main>
        <h1>Decisions & Looping</h1>
        <h2>Switch case</h2>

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

        switch (true) {
            case ($percentage > 60 && $percentage <= 100): {
                    echo "You are passed with first division";
                    break;
                }

            case ($percentage > 40 && $percentage <= 60): {
                    echo "You are passed in second division";
                    break;
                }

            case ($percentage > 30 && $percentage <= 40): {
                    echo "You are passed in third division";
                    break;
                }

            default: {
                    echo "You are failed";
                }
        }
    }
    ?>

    <?php
    // include '../include/footer.php'; 
    ?>

</body>

</html>