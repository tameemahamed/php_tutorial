<?php
// Functions
function sum($a, $b) {
    return $a + $b;
}

$result = sum(3, 5);

echo "Result is {$result}";

// Recursion ex: factorial
function fact($number) {
    if($number == 1 || $number == 0) {
        return 1;
    }
    return $number*fact($number-1);
}

// n*(n-1)*(n-2)....*3*2*1
// n*fact(n-1)
// n*(n-1)*fact(n-2)
// base case: 1


// corner case: 0
// 0*-1*-2*-3....
// stack overflow


// Recursion ex: fibonacci 
$f = [
    1 => 1,
    2 => 1
];

function fib($number) {
    global $f; 
    if($f[$number]){
        return $f[$number];
    }

    $f[$number] = fib($number-1) + fib($number-2);

    return $f[$number];
}

// 1 1 2 3 5 8 13 21 34
// 9 -> 8 -> 7 -> 6 -> 5 -> 4 -> 3 -> 2 
// return 2->1 
// fib(3) = fib(2)+fib(1)

// function pass by reference
function addFive(&$number){
    $number+=5; 
}


// Variable length Argument Lists
function showlist(...$items) { // passing as array
    foreach($items as $item) {
        echo $item . " ";
    }
}

// Arrow function
$hfiouwaehfi = fn($a, $b) => $a + $b;
echo "<br>" .$hfiouwaehfi(5, 3); // Output: 8

// Anonymous Functions (Closures)
$mul = function($a, $b) {
    return $a*$b;
}



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>The result is <?php echo sum(4, 9) ?></p>
    <p>Factorial is <?php echo fact(0) ?></p>
    <p>fibonacci is <?php echo fib(10) ?></p>

    <form action="form_action.php" method="POST">
        <label for="name">Name: </label>
        <input type="text" id="name" name="name" required>
        <br>
        <br>
        <label for="age">Age: </label>
        <input type="text" id="age" name="age" required>
        <br>
        <br>
        <input type="submit" value="Submit">
    </form>

    <!-- Read from a text file -->
    <?php
        $filename = "abc.txt";
        if(file_exists($filename)){
            echo file_get_contents($filename). "<br>";
        }
    ?>

    <!-- function passs by reference -->
    <p>
        <?php 
            $num = 2;
            addFive($num);
            echo $num;
        ?>
    </p>

    <!-- Variable length Argument Lists -->
    <p>
        The list is: <br>
        <?php showlist("abc", 12, 5.36, "ppppp", 987) ?>
    </p>
    <p>
        Multiplication is :
        <?php 
            // can do the string interpolation with this
            echo "here it is {$mul(5, 7)}";
        ?>
    </p>
</body>
</html>