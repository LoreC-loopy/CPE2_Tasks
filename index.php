<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require "StudentModel.php";

// Initialize variables
$res       = ""; 
$model     = new StudentModel();
$records   = [];
$usernames = [];
$passwords = [];
$id        = 0;
$name = $course = $email = "";

// Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

// Persist login state from Session
$logged_in = $_SESSION['logged_in'] ?? false;
$username  = $_SESSION['username'] ?? "";
$isAdmin   = ($username === "admin");


// ==================== Helper Functions ======================

function handle_login()
{
	global $model, $res, $usernames, $passwords, $logged_in, $username, $isAdmin;
	
	if (isset($_POST['login'])) {
        $inputUser = $_POST['username'] ?? '';
        $inputPass = $_POST['password'] ?? '';

        // Get arrays from model
        $usernames = $model->getUsernames();
        $passwords = $model->getPasswords();

        // Find the index of the username
        $userIndex = array_search($inputUser, $usernames);

        // Check if user exists AND the password at that same index matches
        if ($userIndex !== false && isset($passwords[$userIndex]) && $passwords[$userIndex] === $inputPass) {
            session_regenerate_id(true);
            $_SESSION['logged_in'] = $logged_in = true;
            $_SESSION['username']  = $username  = $inputUser;
            $isAdmin = ($username === "admin");
        } else {
            $res = "Invalid username or password.";
        }
    }
}


function delete_logic()
{
	global $model, $res, $records;
	
	// For multiple record to delete
	if (isset($_POST['bulk_delete']) && isset($_POST['selected_ids'])) {
		$idsToDelete = $_POST['selected_ids']; // This is an array of IDs
		$count = 0;

		foreach ($idsToDelete as $sid) {
			$model->recordDelete($sid);
			$count++;
		}
		$res = "Successfully deleted $count records.";
		
		// Refresh records after deletion
		$records = $model->getAllRecords(); 
	}

	// Single record delete
	if (isset($_POST['single_delete'])) {
		$model->recordDelete($_POST['single_delete']);
		$res     = "Record deleted.";
		$records = $model->getAllRecords();
	}
}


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
			$res     = "Record updated";
			$records = $model->getAllRecords();
		} else {
            $res = "All fields must have value.";
        }
	}
}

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
				$res = "Record created successfully";
				break;
			default:
				$res = "Record already exist";
		}
		
	}
}


// =================== Handle POST Requests =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
	// Handles login access
	handle_login();
	
	// Handles deleting one or many selected records
	delete_logic();
	
	// Handles default display of selected record on edit form fields
	edit_form();
	
	// Handles editing the record from database
	editing_record();
	
	// Handles creating new record
	creating_record();
}

// Fetch records for the table if logged in
if ($logged_in) {
    $records = $model->getAllRecords();
}

include "StudentView.php";
?>