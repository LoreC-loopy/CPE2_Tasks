<!doctype html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .to_maroon {
            background-color: #800000 !important;
        }

        .table-responsive { overflow-x: auto; }

        .modal .form-control, .modal .form-select {
            width: 100%;
        }

        .card-header .status-alert {
            margin-left: 1rem;
        }

        .navbar .navbar-brand { font-weight: 600; }
        .navbar .user-info { white-space: nowrap; }

        .admin-actions > * { margin-right: .5rem; }
    </style>
</head>

<body>

<!--=========== LOGIN PAGE ===========-->
<?php if (!$logged_in) { ?>
  <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow p-4" style="width: 380px;">
      <h3 class="text-center mb-3">Login</h3>

      <!-- ALERT -->
      <?php if (!empty($res)) { ?>
        <div id="status-alert" class="alert alert-danger"><?php echo htmlspecialchars($res); ?></div>
      <?php } ?>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
      </form>

      <p class="text-muted small mt-3 mb-0 text-center">
        Use default accounts: admin / admin or user / user
      </p>
    </div>
  </div>

<!--=========== DASHBOARD ===========-->
<?php } else { ?>
    <nav class="navbar navbar-dark bg-primary px-4 to_maroon">
      <div class="container-fluid d-flex justify-content-between align-items-center">
        <span class="navbar-brand mb-0 h1">Record System</span>
        <div class="d-flex align-items-center gap-3 user-info">
          <span class="text-white">Logged in as: <strong><?php echo htmlspecialchars($username ?? 'Guest'); ?></strong></span>
          <a href="?logout" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
      </div>
    </nav>

    <div class="container mt-4">
      <div class="p-4 bg-white border rounded shadow-sm mb-4">
        <h2>Dashboard</h2>
        <p>Welcome, <strong><?php echo htmlspecialchars($username ?? 'User'); ?></strong>!</p>
        <p class="mb-0">This is a protected page. Only logged-in users can access this page.</p>
      </div>
    </div>

    <div class="container py-3">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white to_maroon d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center">
            <h3 class="mb-0 me-3">Record Management Table</h3>

            <?php if (!empty($res)) { ?>
              <div id="status-alert" class="alert alert-success mb-0 status-alert"><?= htmlspecialchars($res) ?></div>
            <?php } ?>
          </div>

          <div class="d-flex align-items-center">
            <?php if ($isAdmin) { ?>
              <div class="admin-actions d-flex align-items-center me-3">
                <!-- Note: buttons remain visible but actual POST happens from the single form below -->
                <button type="submit" form="recordsForm" name="create_menu" class="btn btn-outline-light btn-sm me-2">Add Record</button>
                <button type="submit" form="recordsForm" name="request_bulk_delete" class="btn btn-danger btn-sm">Delete Selected</button>
              </div>
            <?php } ?>
            <span class="text-light small">Total Records: <strong><?= count($records); ?></strong></span>
          </div>
        </div>

        <div class="card-body">
            <!-- SINGLE FORM wraps both the admin actions and the table so selected_ids[] is posted -->
            <form method="POST" action="" id="recordsForm">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                      <thead class="table-dark">
                        <tr>
                            <!-- CHECKBOX COLUMN FOR ADMIN -->
                            <?php if ($isAdmin) { ?>
                            <th style="width: 60px;"><input type="checkbox" id="selectAll" class="form-check-input"></th>
                            <?php } ?>

                            <th>ID</th>
                            <th>Name</th>
                            <th>Course</th>
                            <th>Email</th>

                            <!-- ACTION COLUMN FOR ADMIN -->
                            <?php if ($isAdmin) { ?>
                            <th style="width: 150px;">Action</th>
                            <?php } ?>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if (empty($records)) { ?>
                            <tr>
                                <td colspan="<?= $isAdmin ? 6 : 4; ?>" class="text-center text-muted py-3">No records available.</td>
                            </tr>
                        <?php } else { ?>
                            <?php foreach ($records as $record): ?>
                                <tr>
                                    <!-- CHECKBOX FOR ADMIN -->
                                    <?php if ($isAdmin) { ?>
                                    <td>
                                        <input type="checkbox" name="selected_ids[]" class="form-check-input row-checkbox" value="<?= htmlspecialchars($record['id']); ?>">
                                    </td>
                                    <?php } ?>
                                    <td><?= (htmlspecialchars($record['id'])+100); ?></td>
                                    <td><?= htmlspecialchars($record['name']); ?></td>
                                    <td><?= htmlspecialchars($record['course']); ?></td>
                                    <td><?= htmlspecialchars($record['email']); ?></td>

                                    <!-- ACTION BUTTONS FOR ADMIN -->
                                    <?php if ($isAdmin) {?>
                                        <td class="d-flex gap-2">
                                            <button type="submit" name="edit_menu" value="<?= $record['id']?>" class="btn btn-sm btn-warning">Edit</button>

                                            <!-- single delete opens confirmation request -->
                                            <button type="submit" name="request_single_delete" value="<?= htmlspecialchars($record['id']); ?>" class="btn btn-sm btn-danger">Delete</button>
                                        </td>
                                    <?php }?>
                                </tr>
                            <?php endforeach; ?>
                        <?php }?>
                      </tbody>
                    </table>
                </div>
            </form>
        </div>
      </div>
    </div>


    <!-- ================================== EDIT MODAL ================================== -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header to_maroon text-white">
            <h5 class="modal-title">Update Record</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form method="POST" id="editForm">
              <input type="hidden" name="edit_record" id="edit_record_value" value="">
              <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" id="name_edit" class="form-control" required value="<?php echo $name ? htmlspecialchars($name) : ''; ?>">
              </div>
              <div class="mb-3">
                <label class="form-label">Course</label>
                <select name="course" id="course_edit" class="form-select">
                  <option value="BSIT" <?php echo ($course === "BSIT") ? "selected" : ""; ?>>BSIT</option>
                  <option value="BSCS" <?php echo ($course === "BSCS") ? "selected" : ""; ?>>BSCS</option>
                  <option value="BSIS" <?php echo ($course === "BSIS") ? "selected" : ""; ?>>BSIS</option>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" id="email_edit" class="form-control" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
              </div>

              <div class="d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-primary to_maroon">Save</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- ================================== CREATE MODAL ================================== -->
    <div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header to_maroon text-white">
            <h5 class="modal-title">Add Record</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form method="POST" id="createForm">
              <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" id="name_create" class="form-control" required placeholder="Name">
              </div>
              <div class="mb-3">
                <label class="form-label">Course</label>
                <select name="course" id="course_create" class="form-select">
                  <option value="BSIT">BSIT</option>
                  <option value="BSCS">BSCS</option>
                  <option value="BSIS">BSIS</option>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" id="email_create" class="form-control" placeholder="example@gmail.com">
              </div>

              <div class="d-flex justify-content-end gap-2">
                <button type="submit" name="create_record" class="btn btn-primary to_maroon">Add</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
	
	<!-- ================================== DELETE CONFIRMATION ================================== -->
	<?php if (!empty($showDeleteConfirm)) : ?>
	  <div class="position-fixed top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center"
		   style="z-index: 1050; background: rgba(0,0,0,0.45);">
		<div class="card shadow" style="max-width: 640px; width: 95%;">
		  <div class="card-header to_maroon text-white d-flex justify-content-between align-items-center">
			<h5 class="mb-0">Confirm Delete</h5>
			<form method="GET" action="index.php" class="m-0">
			  <button type="submit" class="btn btn-sm btn-light">Close</button>
			</form>
		  </div>

		  <div class="card-body">
			<?php if ($isBulkPending): ?>
			  <p class="mb-2">You're about to delete <strong><?= count($pendingDeleteIds); ?></strong> record(s). This action cannot be undone.</p>
			<?php else: ?>
			  <p class="mb-2">You're about to delete the following record. This action cannot be undone.</p>
			<?php endif; ?>

			<div style="max-height: 220px; overflow:auto; padding-right:6px;">
			  <ul class="mb-0">
				<?php foreach ($pendingDeleteNames as $n): ?>
				  <li><?= htmlspecialchars($n); ?></li>
				<?php endforeach; ?>
			  </ul>
			</div>

			<div class="mt-3 d-flex justify-content-end gap-2">
			  <?php if ($isBulkPending): ?>
				<form method="POST" class="d-inline">
				  <input type="hidden" name="confirm_bulk_delete" value="<?= htmlspecialchars(implode(',', $pendingDeleteIds)); ?>">
				  <button type="submit" class="btn btn-danger">Yes, delete <?= count($pendingDeleteIds); ?></button>
				</form>
			  <?php else: ?>
				<form method="POST" class="d-inline">
				  <input type="hidden" name="confirm_single_delete" value="<?= htmlspecialchars($pendingDeleteIds[0]); ?>">
				  <button type="submit" class="btn btn-danger">Yes, delete</button>
				</form>
			  <?php endif; ?>

			  <form method="GET" action="index.php" class="d-inline">
				<button type="submit" class="btn btn-secondary">Cancel</button>
			  </form>
			</div>
		  </div>
		</div>
	  </div>
	<?php endif; ?>

<?php } ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // select all by checkbox
    const selectAll = document.getElementById('selectAll');
    if(selectAll) {
        selectAll.addEventListener('change', function() {
            document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = this.checked);
        });
    }

    // auto-hide header alert after 2.5s
    const alertBox = document.getElementById('status-alert');
    if (alertBox) {
        setTimeout(() => {
            alertBox.classList.add('fade');
            setTimeout(() => alertBox.remove(), 500);
        }, 2500);
    }

    // Show modals when server-side conditions are present.
    // If PHP set edit/create, echo a small script to open the modal and set values.
    <?php if (isset($_POST['edit_menu'])): ?>
        (function() {
            const editModal = new bootstrap.Modal(document.getElementById('editModal'));
            document.getElementById('edit_record_value').value = "<?= htmlspecialchars($_POST['edit_menu']); ?>";
            editModal.show();
        })();
    <?php endif; ?>

    <?php if (isset($_POST['create_menu'])): ?>
        (function() {
            const createModal = new bootstrap.Modal(document.getElementById('createModal'));
            createModal.show();
        })();
    <?php endif; ?>
	
	<?php if (isset($_POST['create_menu'])): ?>
        (function() {
            const deleteCard = new bootstrap.Modal(document.getElementById('delete_card'));
            deleteCard.show();
        })();
    <?php endif; ?>
</script>

</body>
</html>
