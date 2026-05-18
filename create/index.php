
<?php
// This index.php, update/index.php, is similar but does not have same job as the main index.php

// require_once is similar to normal require but only sets up all variables and functions once
require_once __DIR__ . "/../config.php";

// Calls only the functions involving create
function creating_record()
{
	global $model, $res;
	
	if (isset($_POST['create_record']))
	{
		$name   = $model->cleanInput($_POST['name']);
		$course = $model->cleanInput($_POST['course']);
		$email  = $model->cleanInput($_POST['email']);
		$state  = $model->create($name, $course, $email);
        switch ($state)
        {
            case 1:
                set_flash("Record created successfully");
                header("Location: index.php");
                exit();
                break;
            default:
                $res = "Record already exist";
        }
		
	}
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	creating_record();
}

$records = $model->getAllRecords();

if ($isAdmin && !$isLeaving)
{
	require "StudentCreate.php";  // NOTE: create a new .php file for create
}
else
{
    header("Location: ../index.php");
    exit();
}

?>