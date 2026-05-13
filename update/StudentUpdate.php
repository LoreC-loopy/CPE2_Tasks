<!doctype html>
<!--  When you call update folder, this is the html that will be called first by update/index.php  -->

<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="../CSS/style.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-primary px-4 to_maroon">
  <div class="container-fluid d-flex justify-content-between align-items-center">
	<span class="navbar-brand mb-0 h1">Record System</span>
	<div class="d-flex align-items-center gap-3 user-info">
	  <span class="text-white">Logged in as: <strong><?php echo htmlspecialchars($_SESSION['username'] ?? 'Guest'); ?></strong></span>
	  <a href="?leave" class="btn btn-outline-light btn-sm">Dashboard</a>
	</div>
  </div>
</nav>

<div class="container mt-4">
  <div class="p-4 bg-white border rounded shadow-sm mb-4">
	<h2>Dashboard</h2>
	<p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['username'] ?? 'Guest'); ?></strong>!</p>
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
						<th>ID</th>
						<th>Name</th>
						<th>Course</th>
						<th>Email</th>
						<th style="width: 150px;">Action</th>
					</tr>
				  </thead>
				  <tbody>
					<?php if (empty($records)) { ?>
						<tr>
							<td colspan="<?= $isAdmin ? 5 : 4; ?>" class="text-center text-muted py-3">No records available.</td>
						</tr>
					<?php } else { ?>
						<?php foreach ($records as $record): ?>
							<tr>
								<td><?= (htmlspecialchars($record['id'])+100); ?></td>
								<td><?= htmlspecialchars($record['name']); ?></td>
								<td><?= htmlspecialchars($record['course']); ?></td>
								<td><?= htmlspecialchars($record['email']); ?></td>
								<td class="d-flex gap-2">
									<button type="submit" name="edit_menu" value="<?= $record['id']?>" class="btn btn-sm btn-warning">Edit</button>
								</td>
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

<?php require "EditModal.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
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
</script>

</body>
</html>
