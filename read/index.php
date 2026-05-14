<?php
// This index.php, read/index.php, is similar but does not have same job as the main index.php

require_once __DIR__ . "/../config.php";

function request_read()
{
    global $showReadModal, $pendingReadId, $pendingReadName, $pendingReadCourse, $pendingReadEmail, $model;

    // Read button clicked — fetch and store all record values for display in modal
    if (isset($_POST['read_menu'])) {
        $id  = intval($_POST['read_menu']);
        $rec = $model->getRecordByID($id);

        if (!empty($rec)) {
            $data              = $rec[0];
            $pendingReadId     = $data['id'];
            $pendingReadName   = $data['name'];
            $pendingReadCourse = $data['course'];
            $pendingReadEmail  = $data['email'];
        }

        $showReadModal = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    request_read();
}

$records = $model->getAllRecords();

if ($isAdmin && !$isLeaving)
{
    require "StudentRead.php";
}
else
{
    header("Location: ../index.php");
    exit();
}
?>
