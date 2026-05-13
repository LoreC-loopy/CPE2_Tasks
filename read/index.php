
<?php
// This index.php, update/index.php, is similar but does not have same job as the main index.php

// require_once is similar to normal require but only sets up all variables and functions once
require_once __DIR__ . "/../config.php";

// For read, it is only displaying of all records so no other functions needed except for getAllRecords
$records = $model->getAllRecords();

if ($isAdmin && !$isLeaving)
{
	require ".php";  // NOTE: create a new .php file for create
}
else
{
    header("Location: ../index.php");
    exit();
}

?>