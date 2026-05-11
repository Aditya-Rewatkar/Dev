<?php
// Creating an array
$subjects = array("DBMS", "PHP", "Java", "Python", "OS");

// Displaying array values
echo "<h2>Values stored in array are:</h2>";

for($i = 0; $i < count($subjects); $i++)
{
    echo $subjects[$i] . "<br>";
}
?>