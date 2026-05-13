<!--  This is just so not everything is inside StudentUpdate.php, for organizing -->

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header to_maroon text-white">
            <h5 class="modal-title">Update Record</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form method="POST" id="editForm">
				<?php echo $username; ?>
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