<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); ?>

<main>
    <div class="card">
        <?php $show_item_save = false; ?>
        <?php $this->load->view('admin/common/breadcrumbs_view'); ?>

        <div class="card-inner">
            <?php if (@$this->session->flashdata('deleted_item')) { ?>
                <div class="alert alert-success">Deleted #<?= @$this->session->flashdata('deleted_item'); ?></div>
            <?php } ?>

            <div class="table-header">
                <h5><?= $this->controller_name; ?></h5>
                <a href="/<?= @$GLOBALS['admin_root_url'] . $this->unit ?>/create" class="btn btn-blue right">+ Add new</a>
            </div>

            <table class="bordered highlight">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Alias</th>
                        <th>Status</th>
                        <th>Type</th>
                        <th class="right-align">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($this->db->order_by('sort_order ASC')->get($this->unit)->result_array() as $row) { ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= htmlspecialchars($row['alias']); ?></td>
                            <?php if (@$this->general_fields['status'] and @$this->privileges['edit']) { ?>
                                <td class="text-center">
                                    <div class="switch">
                                        <label>
                                            <input type="checkbox" class="item_switch_js" data-field="status" data-id="<?= $row['id']; ?>" <?= (($row['status'] == 1) ? ' checked' : ''); ?>>
                                            <span class="lever"></span>
                                        </label>
                                    </div>
                                </td>
                            <?php } else { ?>
                                <td><?= ($row['status']) ? 'On' : 'Off'; ?></td>
                            <?php } ?>
                            <td><?= @$this->fields_depends['type'][$row['type']]['name']; ?></td>
                            <td class="right-align">
                                <a href="/<?= @$GLOBALS['admin_root_url'] . $this->unit ?>/edit/<?= $row['id']; ?>" class="btn-small btn-floating waves-effect waves-light blue"><i class="material-icons">edit</i></a>
                                <a href="/<?= @$GLOBALS['admin_root_url'] . $this->unit ?>/delete/<?= $row['id']; ?>" class="btn-small btn-floating waves-effect waves-light red" onclick="return confirm('Are you sure you want to delete this item?')"><i class="material-icons">delete</i></a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>