<!--  This is just so not everything is inside StudentCreate.php, for organizing -->

<!-- Create Student Modal -->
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
