<?php 
$action = filter_input(INPUT_POST, 'action');
if ($action == NULL) {
    $action = filter_input(INPUT_GET, 'action');
    if ($action == NULL) {
        $action = 'show_tools';
    }
} 

switch ($action)
{
    case "show_tools":
        include("tools.php");
        break;
    
}
?>