<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/StudentModel.php";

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


// Leaving function have no purpose in main index.php but is essential for other index.php from other subfolders
function leaving()
{
	return isset($_GET['leave']);
}

$isLeaving = leaving();

// ==================== Helper Functions ======================

function set_flash(string $msg): void {
    $_SESSION['flash_message'] = $msg;
}

function get_flash(): string {
    $m = $_SESSION['flash_message'] ?? '';
    if (isset($_SESSION['flash_message'])) unset($_SESSION['flash_message']);
    return $m;
}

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
?>