
<?php
// This index.php, update/index.php, is similar but does not have same job as the main index.php

// require_once is similar to normal require but only sets up all variables and functions once
require_once __DIR__ . "/../config.php";

// Calls only the functions involving update or edit, such as edit_form and editing_record
function edit_form()
{
	global $model, $id, $name, $course, $email;
	
	if (isset($_POST['edit_menu'])) {
		$to_edit = $model->getRecordByID($_POST['edit_menu']);
		if (!empty($to_edit)) {
			$data   = $to_edit[0];
			$id     = $data['id'];
			$name   = $data['name'];
			$course = $data['course'];
			$email  = $data['email'];
		}
	}
}

function editing_record()
{
	global $id, $name, $course, $email, $model, $res, $records;
	
	if (isset($_POST['edit_record'])) {
		if (isset(($_POST['name'])) && isset($_POST['course']) && isset($_POST['email'])) {
			$id     = $_POST['edit_record'];
			$name   = $model->cleanInput($_POST['name']);
			$course = $model->cleanInput($_POST['course']);
			$email  = $model->cleanInput($_POST['email']);
			
			$model->recordEdit($id, $name, $course, $email);
            set_flash("Record updated");
            header("Location: index.php");
            exit();
		} else {
            $res = "All fields must have value.";
        }
	}
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	edit_form();
	editing_record();

}

$records = $model->getAllRecords();

if ($isAdmin && !$isLeaving)
{
	require "StudentUpdate.php";
}
else
{
    header("Location: ../index.php");
    exit();
}

?>