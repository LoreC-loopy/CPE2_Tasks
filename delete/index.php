
<?php
// This index.php, update/index.php, is similar but does not have same job as the main index.php

// require_once is similar to normal require but only sets up all variables and functions once
require_once __DIR__ . "/../config.php";

// Calls only the functions involving delete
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	request_delete();
	delete_logic();
}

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