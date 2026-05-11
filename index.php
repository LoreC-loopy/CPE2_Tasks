<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require "StudentModel.php";

// -------------------- Flash helpers (PRG) --------------------
function set_flash(string $msg): void {
    $_SESSION['flash_message'] = $msg;
}

function get_flash(): string {
    $m = $_SESSION['flash_message'] ?? '';
    if (isset($_SESSION['flash_message'])) unset($_SESSION['flash_message']);
    return $m;
}

// Initialize variables
$res       = ""; 
$model     = new StudentModel();
$records   = [];
$usernames = [];
$passwords = [];
$id        = 0;
$name = $course = $email = "";

// Confirmation UI state
$showDeleteConfirm = false;
$pendingDeleteIds  = [];
$pendingDeleteNames = [];
$isBulkPending = false;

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

// If there is a flash message from a previous action, show it
$res = get_flash();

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
		
            set_flash("Logged in successfully.");
            header("Location: index.php");
            exit();
        } else {
            $res = "Invalid username or password.";
        }
    }
}

function request_delete()
{
    global $showDeleteConfirm, $pendingDeleteIds, $pendingDeleteNames, $isBulkPending, $model, $res;

    // Single delete request
    if (isset($_POST['request_single_delete'])) {
        $id = intval($_POST['request_single_delete']);
        $pendingDeleteIds = [$id];
        $isBulkPending = false;

        // Fetch record info for display
        $rec = $model->getRecordByID($id);
        if (!empty($rec)) {
            $data = $rec[0];
            $pendingDeleteNames = [ $data['name'] . ' (ID ' . $data['id'] . ')' ];
        } else {
            $pendingDeleteNames = [ 'ID ' . $id ];
        }

        $showDeleteConfirm = true;
    }

    // Bulk delete request
    if (isset($_POST['request_bulk_delete'])) {
        $ids = $_POST['selected_ids'] ?? [];
        $ids = array_map('intval', $ids);
        $ids = array_values(array_filter($ids));

        if (empty($ids)) {
            $res = "No records selected to delete.";
            return;
        }

        $pendingDeleteIds = $ids;
        $isBulkPending = true;

        // Fetch names for display
        $pendingDeleteNames = [];
        foreach ($ids as $id) {
            $rec = $model->getRecordByID($id);
            if (!empty($rec)) {
                $pendingDeleteNames[] = $rec[0]['name'] . ' (ID ' . $id . ')';
            } else {
                $pendingDeleteNames[] = 'ID ' . $id;
            }
        }

        $showDeleteConfirm = true;
    }

    // Confirmed single delete
    if (isset($_POST['confirm_single_delete'])) {
        $id = intval($_POST['confirm_single_delete']);
        $model->recordDelete($id);
		
        set_flash("Record deleted.");
        header("Location: index.php");
        exit();
    }

    // Confirmed bulk delete
    if (isset($_POST['confirm_bulk_delete'])) {
        $idsCsv = $_POST['confirm_bulk_delete']; // comma separated ids
        $ids = array_filter(array_map('intval', explode(',', $idsCsv)));
        $count = 0;
        foreach ($ids as $sid) {
            $model->recordDelete($sid);
            $count++;
        }
		
        set_flash("Successfully deleted $count records.");
        header("Location: index.php");
        exit();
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
        set_flash("Successfully deleted $count records.");
        header("Location: index.php");
        exit();
	}

    // single delete
    if (isset($_POST['single_delete'])) {
        $model->recordDelete($_POST['single_delete']);
        set_flash("Record deleted.");
        header("Location: index.php");
        exit();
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
            set_flash("Record updated");
            header("Location: index.php");
            exit();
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
                set_flash("Record created successfully");
                header("Location: index.php");
                exit();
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
	
	// Handle delete request
    request_delete();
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