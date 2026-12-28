<form class="form-horizontal" onsubmit="return false">
    <div class="form-group">
        <label for="reference-h-name" class="col-sm-2 control-label">Name</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="reference-h-name" placeholder="Name">
        </div>
    </div>
    <div class="form-group">
        <label for="reference-h-role" class="col-sm-2 control-label">Roles (selectize)</label>
        <div class="col-sm-10">
            <select class="selectize" id="reference-h-role" multiple>
                <option value="admin" selected>Admin</option>
                <option value="editor" selected>Editor</option>
                <option value="author">Author</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <div class="col-sm-offset-2 col-sm-10">
            <button type="submit" class="btn btn-primary btn-flat">Save</button>
            <button type="reset" class="btn btn-default btn-flat">Reset</button>
        </div>
    </div>
</form>
