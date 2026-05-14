<!--  This is just so not everything is inside StudentDelete.php, for organizing -->

<!-- Edit Student Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Edit Student Record</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="POST" id="editForm">
          <!-- Hidden ID field to know which record to update -->
          <input type="hidden" name="student_id" id="edit_student_id" value="<?php echo isset($currentID) ? $currentID : ''; ?>">

          <p class="text-muted mb-3">Update the information below to modify the student record.</p>

          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" 
                   value="<?php echo isset($editName) ? htmlspecialchars($editName) : ''; ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Course</label>
            <input type="text" name="course" class="form-control" 
                   value="<?php echo isset($editCourse) ? htmlspecialchars($editCourse) : ''; ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" 
                   value="<?php echo isset($editEmail) ? htmlspecialchars($editEmail) : ''; ?>" required>
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" name="update_student" class="btn btn-primary">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
