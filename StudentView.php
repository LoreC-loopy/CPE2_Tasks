<!doctype html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<style>
		.record-alert {
			position: fixed;
			top: 20px;
			left: 50%;
			transform: translateX(-50%);
			min-width: 600px;
			text-align: center;
		}
		
		.to_maroon {
			background-color: #800000 !important;
		}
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
      <span class="navbar-brand mb-0 h1">Record System</span>
      <div class="d-flex align-items-center gap-3">
        <span class="text-white">Logged in as: <strong><?php echo htmlspecialchars($username ?? 'Guest'); ?></strong></span>
        <a href="?logout" class="btn btn-outline-light btn-sm">Logout</a>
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
        <div class="card-header bg-primary text-white to_maroon">
          <h3 class="mb-0">Record Management Table</h3>
        </div>

        <div class="card-body">
			<form method="POST" action="">
				<div class="d-flex justify-content-between align-items-center mb-3">
				
				<!--=========== ADMIN RIBBON BUTTONS ===========-->
				<?php if ($isAdmin) { ?>
						<button type="submit" name="create_menu" class="btn btn-outline-secondary">Add Record</button>
						<button type="submit" name="bulk_delete" class="btn btn-danger" onclick="return confirm('Delete selected records?')">Delete Selected</button>
						
						<!-- ALERT -->
						<div class="record-alert">
							<?php if (!empty($res)) { ?>
								<div id="status-alert" class="alert alert-success m-3 align-middle record-alert"><?= htmlspecialchars($res) ?></div>
							<?php } ?>
						</div>
				<?php } ?>
				<span class="text-muted" style="margin-left: auto;">Total Records: <strong><?= count($records); ?></strong></span>
				</div>

				<div class="table-responsive">
					<table class="table table-bordered table-striped align-middle">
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
										<td>
											<button type="submit" name="edit_menu" value="<?= $record['id']?>" class="btn btn-sm btn-warning">Edit</button>
											<button type="submit" name="single_delete" value="<?= $record['id'] ?>" class="btn btn-sm btn-danger"
												onclick="return confirm('Delete the selected record?')">Delete</button>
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
	
	
	<!-- ================================== EDIT FORM ================================== -->
	<?php if (isset($_POST['edit_menu'])) { ?>
		<div class="container d-flex justify-content-center align-items-center" 
			style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 9999; pointer-events: auto;">
			<div class="card shadow p-4" style="width: 380px;">
				<h3 class="text-center mb-3">Update Record</h3>
				<form method="POST">
					<input type="text" name="name" id="name" required  style="width:80%; margin-bottom:5px"
						   value="<?php echo $name ? htmlspecialchars($name) : ''; ?>">
					<br>
					<select name="course" id="course" style="width:80%; margin-bottom:5px">
						<option value="BSIT" <?php echo ($course === "BSIT") ? "selected" : ""; ?>>BSIT</option>
						<option value="BSCS" <?php echo ($course === "BSCS") ? "selected" : ""; ?>>BSCS</option>
						<option value="BSIS" <?php echo ($course === "BSIS") ? "selected" : ""; ?>>BSIS</option>
					</select>
					<br style="margin-bottom:5px">
					<input type="email" name="email" id="email"  style="width:80%; margin-bottom:5px"
						   value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">

					<div style="text-align: center; margin-top:10px">
					<button type="submit" name="edit_record" value="<?= $_POST['edit_menu']?>" class="btn btn-primary w-40 to_maroon">Save</button>
					<button type="submit" name="close_edit" class="btn btn-primary w-40 to_maroon">Cancel</button>
					</div>
				</form>
			</div>
		</div>
	<?php } ?>
	
	
		<!-- ================================== CREATE FORM ================================== -->
	<?php if (isset($_POST['create_menu'])) { ?>
		<div class="container d-flex justify-content-center align-items-center" 
			style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 9999; pointer-events: auto;">
			<div class="card shadow p-4" style="width: 380px;">
				<h3 class="text-center mb-3">Update Record</h3>
				<form method="POST">
					<input type="text" name="name" id="name" required  style="width:80%; margin-bottom:5px" placeholder="Name">
					<br>
					<select name="course" id="course" style="width:80%; margin-bottom:5px">
						<option value="BSIT">BSIT</option>
						<option value="BSCS">BSCS</option>
						<option value="BSIS">BSIS</option>
					</select>
					<br style="margin-bottom:5px">
					<input type="email" name="email" id="email"  style="width:80%; margin-bottom:5px" placeholder="example@gmail.com">

					<div style="text-align: center; margin-top:10px">
					<button type="submit" name="create_record" class="btn btn-primary w-40 to_maroon">Add</button>
					<a href="index.php" class="btn btn-secondary w-40 to_maroon">Cancel</a>
					</div>
				</form>
			</div>
		</div>
	<?php } ?>
<?php } ?>


<script>
    // select all by checkbox
    const selectAll = document.getElementById('selectAll');
    if(selectAll) {
        selectAll.addEventListener('change', function() {
            document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = this.checked);
        });
    }
	
	
	const alertBox = document.getElementById('status-alert');
    if (alertBox) {
        // Wait 2500ms (2.5 seconds)
        setTimeout(() => {
            alertBox.classList.add('fade');
            // give some time before start to vanish, then remove
            setTimeout(() => {
                alertBox.remove();
            }, 500); 

        }, 2500);
    }
</script>

</body>
</html>