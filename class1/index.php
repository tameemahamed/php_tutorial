<?php
// this is a comment
echo "<i>Hello  World!</i>"
?>
<p>Lorem ipsum, <?php echo "this is using php " ?>dolor sit amet</p>
<style>
    p {
        color: red;
    }
</style>

<p>
    php -> html -> client side 
</p>

<?php
/*
* multi line
* comments
*/

// loosely tight 
$variable = (double)12;
echo $variable . " ". gettype( $variable). "\n";

$variable = "tameem";
echo gettype($variable) . "<p></p>";

// indexed array
$fruits = array("Apple", "Banana", "Cherry", 12, 13);

foreach($fruits as $fruit) {
    echo $fruit. " ";
}
echo $fruits[1];

// Associative array
$collection = array(
    "name" => "Alice", 
    "age" => 24
);

// Merge array
$collection = $collection + array(
    "city" => "Dhaka"
);

$collection = array_merge($collection, array(

));

// remove element
unset($collection['name']);

echo "<br/>" . $collection["name"] . "<br/>";

foreach($collection as $c) {
    echo $c. " ";
}

class Car {
    public $color;
    private $chasisNumber;

    function __construct($chasisNumber){
        $this->chasisNumber /* class er bhitore */ = $chasisNumber;
    }

    public function showProductionYear(){
        echo "</br>";
        for($i = 0; $i<4; $i++) {
            echo $this->chasisNumber[$i];
        }
        echo "<br/>";
    }

}
$mycar = new Car("1998-0258-9630-7894");
$mycar->color = "red";
$mycar->showProductionYear();

echo "the color of the car is {$mycar->color}";

$mycar2 = new Car("2005-7894-9653-7520");
$mycar2->showProductionYear();

$abc = 50;
echo var_dump($abc);

echo "<br/>";
$color = "red";
switch ($color) {
    case "red":
    case "Red":
        echo "color is red";
        break;
    case "blue":
        echo "sky is blue";
        break;
    default:
        echo "Do no know that color";
}

?>