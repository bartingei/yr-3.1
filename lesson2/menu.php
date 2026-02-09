<?php
/**---Main menu--- 
 * code to take input for a value using switch
 *  calculate 
 * display value
 * exit the program*/

$choice = 2;

echo "--- MAIN MENU --- <br>";
switch($choice){
    case 1:
        echo "You have selected option 1";
        break;
    case 2:
        echo "You have selected option 2";
         include 'evenodd.php';
        break;
    case 3:
        echo "You have selected option 3";
        break;
    default:
        echo "Invalid option selected";
        
}

?>

