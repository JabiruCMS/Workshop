<div class="reference-row">
    <button type="button" class="btn btn-default" data-toggle="modal" data-target="#reference-modal">Open a dialog</button>
    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#reference-modal-danger"><i class="fa fa-trash"></i> Open a delete confirmation</button>
</div>

<div class="modal fade" id="reference-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Dialog title</h4>
            </div>
            <div class="modal-body">
                <p>The content of the dialog.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" data-dismiss="modal">Save</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade modal-danger" id="reference-modal-danger" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Confirmation</h4>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this record?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline btn-flat" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-outline btn-flat" data-dismiss="modal"><i class="fa fa-trash"></i> Delete</button>
            </div>
        </div>
    </div>
</div>
