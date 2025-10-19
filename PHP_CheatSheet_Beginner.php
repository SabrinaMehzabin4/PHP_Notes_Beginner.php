🟢 1. PHP Basics

<?php
echo "Hello World!"; // Output text
$age = 23; // Variable
$name = "Mehzabin";
echo "My name is $name and I am $age years old.";
?>

note:
Variables start with $.
Strings use " " or ' '.
Concatenation: . (dot)
................................................................................
🟡 2. Operators

$a = 10;
$b = 5;

echo $a + $b; // Addition
echo $a - $b; // Subtraction
echo $a * $b; // Multiplication
echo $a / $b; // Division

// Comparison
if($a > $b) echo "a is greater";

// Logical
if($a > 0 && $b > 0) echo "Both positive";


💡note:
 Operators Types: Arithmetic, Comparison, Logical, Assignment
......................................................................................

 🔵 3. Conditional Statements

$marks = 75;

if($marks >= 80){
    echo "Grade A";
}elseif($marks >= 60){
    echo "Grade B";
}else{
    echo "Grade C";
}

💡 Tip: Always close conditions with {} if multiple lines.
....................................................................................
🟣 4. Loops:

for($i = 1; $i <= 5; $i++){
    echo "Number: $i <br>";
}

$names = ["Mehzabin", "Radowan", "Nishi"];
foreach($names as $name){
    echo $name . "<br>";
}

$i = 1;
while($i <= 3){
    echo $i;
    $i++;
}

💡 Loops: for, while, do...while, foreach
...............................................................................
🟠 5. Arrays

$hobbies = ["painting", "coding", "reading"];
echo $hobbies[0]; // painting
array_push($hobbies, "singing"); // add
array_pop($hobbies); // remove last
echo count($hobbies); // total items

$student = [
  "name" => "Mehzabin",
  "age" => 23,
  "country" => "Bangladesh"
];
echo $student["name"]; // Mehzabin

💡 Array Types: Indexed, Associative, Multidimensional
.................................................................................
🔴 6. Functions

function greet($name = "Guest"){ // default parameter
    return "Hello, $name!";
}

echo greet("Mehzabin");

function add($a, $b){
    return $a + $b;
}
echo add(5, 10);


💡 Tip: return sends data back.
Default parameter gives a value if none is passed.
................................................................................

⚪ 7. Pass by Reference

function increase(&$num){
    $num += 10;
}
$value = 5;
increase($value);
echo $value; // 15


💡 Adds “&” to modify the original variable.
................................................................................
🟤 8. Forms ($_GET & $_POST)

<!-- form.html -->
<form method="POST" action="welcome.php">
  Name: <input type="text" name="username">
  <input type="submit">
</form>

<!-- welcome.php -->
<?php
echo "Welcome " . $_POST["username"];
?>


💡 $_GET = shows data in URL,
$_POST = hides data (more secure)
...............................................................................
🧩 9. String Functions

$text = "Hello World";
echo strlen($text);     // 11
echo strrev($text);     // dlroW olleH
echo strtoupper($text); // HELLO WORLD
echo strtolower($text); // hello world
echo str_replace("World", "PHP", $text); // Hello PHP
.............................................................................
⏰ 10. Date & Time

echo date("Y-m-d"); // 2025-10-05
echo date("h:i:s A"); // 07:30:15 PM

💡 Y = Year, m = Month, d = Day, h:i:s = Hour:Minute:Second
...............................................................................
⚠️ 11. Error Handling

$age = 15;
if($age < 18){
    trigger_error("Not allowed, under 18", E_USER_WARNING);
}

💡 Use try...catch in advanced PHP for exception handling.
.................................................................................
🧱 12. File Includes

// header.php
echo "<h1>Welcome to My Site</h1>";

// index.php
include "header.php";
echo "Home Page Content";

💡 include continues even if file missing,
require stops execution if missing.