<!-- Delete Modal HTML -->
<div id="deleteReviewModal" class="modal-container">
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
          <input id="delete" type="submit" name="delete" class="btn-red" value="Delete">
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Page Mask -->
<div id="page-mask" class="transition"></div>