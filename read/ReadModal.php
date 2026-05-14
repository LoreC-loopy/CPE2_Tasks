<!--  This is just so not everything is inside StudentRead.php, for organizing -->

<div class="modal fade" id="readModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title">View Record</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body">

              <p class="text-muted mb-3">Viewing the selected student record.</p>

              <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" class="form-control" value="<?php echo isset($pendingReadName) ? htmlspecialchars($pendingReadName) : ''; ?>" disabled>
              </div>

              <div class="mb-3">
                <label class="form-label">Course</label>
                <input type="text" class="form-control" value="<?php echo isset($pendingReadCourse) ? htmlspecialchars($pendingReadCourse) : ''; ?>" disabled>
              </div>

              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="text" class="form-control" value="<?php echo isset($pendingReadEmail) ? htmlspecialchars($pendingReadEmail) : ''; ?>" disabled>
              </div>

              <div class="d-flex justify-content-end gap-2">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              </div>

          </div>
        </div>
      </div>
</div>
