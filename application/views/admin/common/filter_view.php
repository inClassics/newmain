<div>
    <label>
        <select name="per_page" id="per_page" class="form-control input-sm filter" onchange="filter();">
            <option value="10">10</option>
            <option value="25" <?= ((@$_GET['per_page'] == 25) ? ' selected' : '') ?>>25</option>
            <option value="50" <?= ((@$_GET['per_page'] == 50) ? ' selected' : '') ?>>50</option>
            <option value="100" <?= ((@$_GET['per_page'] == 100) ? ' selected' : '') ?>>100</option>
            <option value="500" <?= ((@$_GET['per_page'] == 500) ? ' selected' : '') ?>>500</option>
        </select>
    </label>
    <?php
    if (count(@$this->fields) > 0) {
        foreach ($this->fields as $field_name => $field_array) {
            if (@$field_array['filter'] == true) {
    ?>
                <?php if (@$field_array['type'] == 'select') { ?>
                    <label>
                        <select name="search[<?= $field_name ?>]" id="filter_<?= $field_name ?>" class="form-control filter input-sm" onchange="filter();" style="max-width:200px;">
                            <option value="">... <?= $field_array['label'] ?></option>
                            <?php foreach ($field_array['options'] as $value) { ?>
                                <option value="<?= $value['id'] ?>" <?= ((is_numeric(@$_GET['search'][$field_name]) and @$_GET['search'][$field_name] == $value['id']) ? ' selected' : '') ?>><?= $value['name'] ?></option>
                            <?php } ?>
                        </select>
                    </label>
                <?php } else if (@$field_array['type'] == 'text') { ?>
                    <label>
                        <input type="text" name="search[<?= $field_name ?>]" id="filter_<?= $field_name ?>" class="form-control filter input-sm" onchange="filter();" style="max-width:200px;" placeholder="... <?= $field_array['label'] ?>" value="<?= htmlspecialchars(urlencode(@$_GET['search'][$field_name])); ?>">
                    </label>
                <?php } else if (@$field_array['type'] == 'date') { ?>
                    <label>
                        <input type="text" name="search[<?= $field_name ?>]" id="filter_<?= $field_name ?>" class="form-control filter input-sm date_dotted" onchange="filter();" style="max-width:200px;" placeholder="... <?= $field_array['label'] ?>" value="<?= htmlspecialchars(@$_GET['search'][$field_name]); ?>">
                    </label>
                <?php } ?>
    <?php }
        }
    } ?>
    <?php
    if (@$this->multi_language == true and count(@$this->fields_lang) > 0) {
        foreach ($this->fields_lang as $field_name => $field_array) {
            if (@$field_array['filter'] == true and @$field_array['type'] == 'select') { ?>
                <label>
                    <select name="search[<?= $field_name ?>]" id="filter_<?= $field_name ?>" class="form-control filter input-sm" onchange="filter();">
                        <option value="">...<?= $field_array['label'] ?></option>
                        <?php foreach ($field_array['options'] as $value) { ?>
                            <option value="<?= $value['id'] ?>" <?= ((@$_GET['search'][$field_name] == $value['id']) ? ' selected' : '') ?>><?= $value['name'] ?></option>
                        <?php } ?>
                    </select>
                </label>
    <?php }
        }
    } ?>
    <script>
        function filter() {
            var search = '';
            $('.filter').each(function() {
                var val = $(this).val();
                var name = $(this).attr('name');
                if (search == '') {
                    search = "?" + name + "=" + val;
                } else {
                    search = search + "&" + name + "=" + val;
                }
            });
            location.href = "<?= base_url() . $this->config->item('administrator_folder') . $unit . '/index/'; ?>" + search + "";
        }
    </script>
</div>