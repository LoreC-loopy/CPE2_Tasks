<!doctype html>
<!--  When you call delete folder, this is the html that will be called first by delete/index.php  -->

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
                  <td colspan="5" class="text-center text-muted py-3">No records available.</td>
                </tr>
              <?php } else { ?>
                <?php foreach ($records as $record): ?>
                  <tr>
                    <td><?= (htmlspecialchars($record['id']) + 100); ?></td>
                    <td><?= htmlspecialchars($record['name']); ?></td>
                    <td><?= htmlspecialchars($record['course']); ?></td>
                    <td><?= htmlspecialchars($record['email']); ?></td>
                    <td class="d-flex gap-2">
                      <button type="submit" name="delete_menu" value="<?= $record['id'] ?>" class="btn btn-sm btn-danger">Delete</button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require "DeleteModal.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Auto-hide header alert after 2.5s
    const alertBox = document.getElementById('status-alert');
    if (alertBox) {
        setTimeout(() => {
            alertBox.classList.add('fade');
            setTimeout(() => alertBox.remove(), 500);
        }, 2500);
    }

    // Open delete confirm modal and set the hidden confirm_delete ID
    <?php if (isset($_POST['delete_menu']) && !empty($pendingDeleteId)): ?>
        (function() {
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            document.getElementById('confirm_delete_value').value = "<?= htmlspecialchars($pendingDeleteId); ?>";
            deleteModal.show();
        })();
    <?php endif; ?>
</script>

</body>
</html>
