<?php

//

$dayOftheWeek = date('l');

switch ($dayOftheWeek) {
    case 'Monday':
        $message = 'Monday Blues';
        $color = 'blue';
        break;
    case 'Tuesday':
        $message = 'Tuesday Green';
        $color = 'green';
        break;
    case 'Wednesday':
        $message = 'Wednesday Yellow';
        $color = 'yellow';
        break;
    case 'Thursday':
        $message = 'Thursday Orange';
        $color = 'orange';
        $textColor = 'black';
        break;
    case 'Friday':
        $message = 'Friday Red';
        $color = 'red';
        break;
    case 'Saturday':
        $message = 'Saturday Purple';
        $color = 'purple';
        break;
    case 'Sunday':
        $message = 'Sunday Pink';
        $color = 'pink';
        break;
    default:
        $message = 'Invalid day';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Day | What is HTML?</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: <?php echo $color; ?>;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
    </style>
</head>

<body>
    <h1 style="color: <?php echo $textColor; ?>;"><?php echo $message; ?></h1>
</body>

</html>