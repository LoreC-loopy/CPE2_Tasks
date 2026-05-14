<?php
// This index.php, delete/index.php, is similar but does not have same job as the main index.php

require_once __DIR__ . "/../config.php";

function request_delete()
{
    global $showDeleteConfirm, $pendingDeleteId, $pendingDeleteName, $pendingDeleteCourse, $pendingDeleteEmail, $model;

    // Delete button clicked — fetch and store all record values for display in modal
    if (isset($_POST['delete_menu'])) {
        $id  = intval($_POST['delete_menu']);
        $rec = $model->getRecordByID($id);

        if (!empty($rec)) {
            $data                = $rec[0];
            $pendingDeleteId     = $data['id'];
            $pendingDeleteName   = $data['name'];
            $pendingDeleteCourse = $data['course'];
            $pendingDeleteEmail  = $data['email'];
        }

        $showDeleteConfirm = true;
    }
}

function confirming_delete()
{
    global $model;

    // User confirmed deletion in modal
    if (isset($_POST['confirm_delete'])) {
        $id = intval($_POST['confirm_delete']);
        $model->recordDelete($id);

        set_flash("Record deleted.");
        header("Location: index.php");
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    request_delete();
    confirming_delete();
}

$records = $model->getAllRecords();

if ($isAdmin && !$isLeaving)
{
    require "StudentDelete.php";
}
else
{
    header("Location: ../index.php");
    exit();
}
?>
