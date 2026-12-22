<div class="card page-wrapper p-4">
    <div class="card-header">
        <h4>Add New URI to CSRF Protection Exclude List</h4>
    </div>
    <div class="card-body">

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <?= form_open('admin/setting/manage_csrf_excludes') ?>  <!-- Adjust URL to match your controller/method -->

            <div class="form-group">
                <label for="uri"><strong>New Endpoint URI</strong></label>
                <input type="text" name="uri" id="uri" class="form-control" 
                       placeholder="e.g. admin/delivery_boys/add_delivery_boy" 
                       required autocomplete="off">
                <small class="form-text text-muted mt-2">
                    You can enter exact paths or regex patterns like <code>admin/delivery_boys/[a-z_-]+</code>
                </small>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fa fa-plus"></i> Add to Exclude List
            </button>

        <?= form_close() ?>
    </div>
</div>