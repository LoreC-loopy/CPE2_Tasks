<!--  This is just so not everything is inside StudentDelete.php, for organizing -->

<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header bg-danger text-white">
            <h5 class="modal-title">Delete Record</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form method="POST" id="deleteForm">
              <input type="hidden" name="confirm_delete" id="confirm_delete_value" value="">

              <p class="text-muted mb-3">You are about to delete the following record. This action cannot be undone.</p>

              <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" value="<?php echo isset($pendingDeleteName) ? htmlspecialchars($pendingDeleteName) : ''; ?>" disabled>
              </div>
              <div class="mb-3">
                <label class="form-label">Course</label>
                <input type="text" class="form-control" value="<?php echo isset($pendingDeleteCourse) ? htmlspecialchars($pendingDeleteCourse) : ''; ?>" disabled>
              </div>
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="text" class="form-control" value="<?php echo isset($pendingDeleteEmail) ? htmlspecialchars($pendingDeleteEmail) : ''; ?>" disabled>
              </div>

              <div class="d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-danger">Confirm Delete</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>
</div>
