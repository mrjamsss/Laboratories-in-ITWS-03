<?php
/*
 Camel Case function studentRecord (Parameter1, Parameter2){
    Code echo "Hello";
}
*/


// Ternary Operator Example; SHORTCUT
//echo $grade > 90 ? "High Score" : "Low Score";

//NULL COALESCING OPERATIOR
//?? checks if the variable is Null


$favoriteColor = 'blue';

$color = $favoriteColor ?? 'red';

echo $color;

$listings = [
    [
        'id' => 1,
        'title' => 'Software Engineer',
        'description' => 'We are seeking for a skilled software engineer to join our team.',
        'salary' => 80000,
        'location' => 'Japan',
        'tags' => ['PHP', 'JavaScript', 'MySQL']
    ],
    [
        'id' => 2,
        'title' => 'Web Developer',
        'description' => 'We are looking for a talented web developer to create and maintain our website.',
        'salary' => 60000,
        'location' => 'Canada',
        'tags' => ['HTML', 'CSS', 'JavaScript']
    ],
    [
        'id' => 3,
        'title' => 'Data Analyst',
        'description' => 'We are in need of a data analyst to analyze and interpret complex data sets.',
        'salary' => 70000,
        'location' => 'Europe',
        'tags' => []
    ],
    [
        'id' => 4,
        'title' => 'Web Designer',
        'description' => 'We are seeking a creative web designer to develop visually appealing and user-friendly websites.',
        'salary' => 55000,
        'location' => 'Los Angeles',
        'tags' => ['UI/UX Design', 'Figma', 'Adobe XD']
    ],
    [
        'id' => 5,
        'title' => 'Mobile App Developer',
        'description' => 'We are looking for a skilled mobile app developer to build cross-platform applications.',
        'salary' => 85000,
        'location' => 'New York',
        'tags' => ['React Native', 'iOS', 'Android']
    ]
];


//FUNCTIONS

function sayHello($name, $age)
{
    echo "Hello, $name! You are $age years old.";
}

sayHello("Jorald", 25);

function add($a, $b)
{
    return $a + $b;
}

$result = add(5, 3);
echo $result;

function testing()
{
    $x = 10; //local scope
}


$y = 10;

function test()
{
    $y = 10; //global scope
}
echo $y;

function testt()
{
    global $y; //global scope but bad code
}
echo $y;

//SPLAT OPERATOR uses ...

function sum(...$numbers)
{
    return array_sum($numbers);
}
echo sum(1, 2, 3, 4, 5);


//Constant define(vName, output) and const || define is global during run time and const is local during compile time
define("SITE_NAME", "My Website");
echo SITE_NAME;

const TAXT_RATE = 0.12;
echo TAXT_RATE;

//HELPER FUNCTIONS
function formatSalary($salary)
{
    return '$' . number_format($salary);
}

//Anonymous Function | Function na walang pangalan
$formatSalary = fn($salary) => '$' . number_format($salary, 2);

//Anonymous Function
$var = function ($a, $b) {
    return $a + $b;
};

//Arrow Function
$add = fn($a, $b) => $a + $b;
echo $add(5, 10);

$hello = function () {
    echo "Hello, World!";
};
// $hello();

// Callback function
function run($greet)
{
    $greet();
}
run($hello);


$kaibigan = "Lyka";
// Closure
$kumusta = function () use ($kaibigan) {
    echo "Kumusta ka $kaibigan?";
};
$kumusta();

//named function - gagamitin kapag may pangalan
// Anonymous function - kapag ililipat lang ng website ganon pwede to
//Arrow fn - kapag kagaya ng helper function pwede na to


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Job Listings</title>
</head>

<body class="bg-gray-100">

    <header class="bg-blue-500 text-white p-4">
        <div class="container mx-auto">
            <h1 class="text-3xl font-semibold">Job Listings</h1>
        </div>
    </header>

    <div class="container mx-auto p-4 mt-4">
        <!-- Output -->
        <?php foreach ($listings as $index => $job): ?>
            <div class="md my-4">
                <div class=" <?php if ($index % 2 === 0): ?>)
                    bg-purple-200
                <?php else: ?>
                    bg-blue-200
                <?php endif; ?>
                rounded-lg shadow-md">
                    <div class="p-4">
                        <h2 class="text-xl font-semibold"><?php echo $job['title']; ?></h2>
                        <p class="text-gray-700 text-lg mt-2"><?php echo $job['description']; ?></p>

                        <ul class="mt-4">
                            <li class="mb-2">
                                <strong>Salary: <?php echo $formatSalary($job['salary']); ?></strong>
                            </li>
                            <li class="mb-2">
                                <strong>Location: </strong>
                                <?php echo $job['location']; ?>
                                <?php echo $job['location'] === 'New York' ? '<span class="text-white bg-blue-500 px-2 py-1 ml-2 rounded-full text-xs">Remote</span>' : '<span class="text-white bg-green-500 px-2 py-1 ml-2 rounded-full text-xs">Onsite</span>'; ?>
                            </li>
                            <?php if (!empty($job['tags'])): ?>
                                <li class="mb-2">
                                    <strong>Tags: </strong><?php echo implode(', ', $job['tags']); ?>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            <?php endforeach; ?>
            </div>
    </div>

</body>

</html>