<!doctype html>
<!-- When you call create folder, this is the html called by create/index.php via require -->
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
      <a href="../index.php" class="btn btn-outline-light btn-sm">Dashboard</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <div class="p-4 bg-white border rounded shadow-sm mb-4">
    <h2>Create Records</h2>
    <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['username'] ?? 'Guest'); ?></strong>!</p>
    <p class="mb-0">Use the button below to register a new student into the system.</p>
  </div>
</div>

<div class="container py-3">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white to_maroon d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center">
        <h3 class="mb-0 me-3">Student Registration</h3>

        <?php if (!empty($res)) { ?>
          <div id="status-alert" class="alert alert-danger mb-0 status-alert"><?= htmlspecialchars($res) ?></div>
        <?php } ?>
      </div>

      <div class="d-flex align-items-center gap-3">
        <span class="text-light small">Total Records: <strong><?= count($records); ?></strong></span>
        <!-- Trigger Modal Button -->
        <button type="button" class="btn btn-success btn-sm shadow-sm fw-bold" data-bs-toggle="modal" data-bs-target="#createModal">
            + Add New Student
        </button>
      </div>
    </div>

    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle mb-0">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Course</th>
              <th>Email</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($records)) { ?>
              <tr>
                <td colspan="4" class="text-center text-muted py-3">No records available.</td>
              </tr>
            <?php } else { ?>
              <?php foreach ($records as $record): ?>
                <tr>
                  <td><?= (htmlspecialchars($record['id']) + 100); ?></td>
                  <td><?= htmlspecialchars($record['name']); ?></td>
                  <td><?= htmlspecialchars($record['course']); ?></td>
                  <td><?= htmlspecialchars($record['email']); ?></td>
                </tr>
              <?php endforeach; ?>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Component -->
<?php require "CreateModal.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Auto-hide alert box logic
    const alertBox = document.getElementById('status-alert');
    if (alertBox) {
        setTimeout(() => {
            alertBox.classList.add('fade');
            setTimeout(() => alertBox.remove(), 500);
        }, 2500);
    }
</script>

</body>
</html>
