<!-- Add Modal HTML -->
<div id="addCinemaModal" class="modal-container">
  <div class="">
      <div class="">
      <form action="" method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h4 class="">Add Cinema</h4>
          <button type="button" class="close">&times;</button>
        </div>
        <div class="modal-body">
            <div class="inputs-container">
                <div class="">
                    <label>Cinema Name</label>
                    <input type="text" class="" name="title" required>
                </div>
                <div class="">
                    <label>Start Date</label>
                    <input type="date" class="" name="start" required>
                </div>
                <div>
                <label>End Date</label>
                    <input type="date" class="" name="end" required>
                </div>
                <div class="">
                    <label>Movie</label>
                    <select>
                        <option value="movie-id-1">Movie Name 1</option>
                        <option value="movie-id-2">Movie Name 2</option>
                        <option value="movie-id-3">Movie Name 3</option>
                        <option value="movie-id-4">Movie Name 4</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="modal-footer">
          <input type="button" class="btn-default" value="Cancel">
          <input type="submit" name="add" class="btn-green" value="Add">
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Modal HTML -->
<div id="editCinemaModal" class="modal-container">
<div class="">
      <div class="">
        <form action="" method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h4 class="">Edit Cinema</h4>
          <button type="button" class="close">&times;</button>
        </div>
        <div id="edit-modal-body" class="modal-body">
        <div class="inputs-container">
                <div class="">
                    <label>Cinema Name</label>
                    <input type="text" class="" name="title" required>
                </div>
                <div class="">
                    <label>Start Date</label>
                    <input type="date" class="" name="start" required>
                </div>
                <div>
                <label>End Date</label>
                    <input type="date" class="" name="end" required>
                </div>
                <div class="">
                    <label>Movie</label>
                    <select>
                        <option value="movie-id-1">Movie Name 1</option>
                        <option value="movie-id-2">Movie Name 2</option>
                        <option value="movie-id-3">Movie Name 3</option>
                        <option value="movie-id-4">Movie Name 4</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="modal-footer">
          <input type="button" class="btn-default" value="Cancel">
          <input type="submit" name="edit" class="btn-yellow" value="Update">
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Delete Modal HTML -->
<div id="deleteCinemaModal" class="modal-container">
  <div class="">
    <div class="">
      <form action="" method="get">
        <div class="modal-header">
          <h4 class="">Delete Cinema</h4>
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        </div>
        <div id="delete-modal-body" class="modal-body">
          <p>Are you sure you want to delete this Cinema?</p>
          <p class="text-warning"><small>This action cannot be undone.</small></p>
        </div>
        <div class="modal-footer">
          <input type="button" class="btn-default" value="Cancel">
          <input type="submit" name="delete" class="btn-red" value="Delete">
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Page Mask -->
<div id="page-mask" class="transition"></div>