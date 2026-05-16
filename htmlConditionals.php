<?php

/* Conditional Statements in PHP 
$age = 20;

if ($age >= 20) {
    echo "You can vote & drink";
} elseif ($age >= 18) {
    echo "You can vote";
} else {
    echo "You cannot vote";
}

if ($age >= 20) {
    echo "You can vote & drink";
} else {
    if ($age >= 18) {
        echo "You can vote";
    }
}
*/

$isLoggedIn = true;
$name = null;

$messages = ["MAGLOGIN KA TOOOL"];

$x = 10;
$y = '10';
var_dump($x === $y);

//empt() function checks if a variable is empty or not
// isset checks if a variable is set and is not null

//COMPARISON OPERATORS
// == is equal to, it checks only the value
// === is identical to, it checks both value and datatypes
// != is not equal to
// !== is not identical to
// <> is not equal to
// < is less than
// > is greater than
// <= is less than or equal to
// >= is greater than or equal to

//LOGICAL OPERATORS
// && both are true
// and both are true
// || either is true atleast one is true
// or either is true atleast one is true
// xor either is true but not both; only one is true
// ! negation; not true


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>PHP Game!</title>
</head>

<body class="bg-gray-100">
    <header class="bg-blue-500 text-white p-4">
        <div class="container mx-auto">
            <h1 class="text-3xl font-semibold">Conditionals</h1>
        </div>
    </header>
    <div class="container mx-auto p-4 mt-4">
        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
            <!-- Output -->
            <?php if ($isLoggedIn): ?>
                <?php if (isset($name)): ?>
                    <h1 class="text-3xl"><?php echo "Welcome, " . $name; ?></h1>
                <?php elseif ($isLoggedIn): ?>
                    <h1 class="text-3xl">Welcome, Guest</h1>
                <?php endif; ?>
            <?php else: ?>
                <h1 class="text-3xl">Please Login</h1>
            <?php endif; ?>

            <?php if ($isLoggedIn && $name): ?>
                <h1 class="text-3xl"><?php echo "Welcome, " . $name; ?></h1>
            <?php elseif ($isLoggedIn): ?>
                <h1 class="text-3xl">Welcome, Guest</h1>
            <?php else: ?>
                <h1 class="text-3xl">Please Login</h1>
            <?php endif; ?>



        </div>
    </div>
</body>

</html>