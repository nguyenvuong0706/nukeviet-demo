<!-- BEGIN: main -->
<h2><i class="fa fa-clock-o"></i> {LANG.timeslot_manager}</h2>

<!-- Error -->
<!-- BEGIN: error -->
<div class="alert alert-danger">{ERROR}</div>
<!-- END: error -->

<!-- List -->
<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead>
            <tr>
                <th class="w50 text-center">
                <a href="{SORT.WEIGHT_URL}" class="nv-sort">
                    <span>{LANG.order}</span> <span class="nv-sort-icon">{SORT.WEIGHT_ICON}</span>
                </a>
                </th>
                <th class="w250">
                <a href="{SORT.MIN_URL}" class="nv-sort">
                    <span>{LANG.slot_minutes}</span> <span class="nv-sort-icon">{SORT.MIN_ICON}</span>
                </a>
                </th>
                <th class="w150 text-center">
                <a href="{SORT.STATUS_URL}" class="nv-sort">
                    <span>{LANG.status}</span> <span class="nv-sort-icon">{SORT.STATUS_ICON}</span>
                </a>
                </th>
                <th class="w100 text-center">{LANG.function}</th>
            </tr>
        </thead>

        <tbody>
            <!-- BEGIN: loop -->
            <tr>
                <td class="text-center">
                    <select id="change_weight_{ROW.id}" class="form-control input-sm"
                        onchange="nv_change_slot_weight('{ROW.id}', '{NV_CHECK_SESSION}')">
                        <!-- BEGIN: weight -->
                        <option value="{WEIGHT.w}" {WEIGHT.selected}>{WEIGHT.w}</option>
                        <!-- END: weight -->
                    </select>
                </td>

                <td><strong>{ROW.slot_minutes}</strong> <small>min</small></td>

                <td class="text-center">
                    <input name="status" id="change_status_{ROW.id}" value="1" type="checkbox" {ROW.status_checked}
                        onclick="nv_change_slot_status('{ROW.id}', '{NV_CHECK_SESSION}');">
                </td>

                <td class="text-center">
                    <a class="btn btn-sm btn-default" href="{ROW.url_edit}">
                        <i class="fa fa-edit"></i> {GLANG.edit}
                    </a>
                    <button type="button" class="btn btn-sm btn-danger"
                        onclick="nv_delete_slot('{ROW.id}', '{NV_CHECK_SESSION}')">
                        <i class="fa fa-trash"></i> {GLANG.delete}
                    </button>
                </td>
            </tr>
            <!-- END: loop -->
        </tbody>
    </table>
</div>

<hr>
<style>
  a.nv-sort { color:#337ab7; text-decoration:none; }
  a.nv-sort:hover { text-decoration:underline; }
  .nv-sort-icon { margin-left:4px; position: relative;}
  .nv-sort-icon .fa-sort-asc {
    position: absolute;
    top: 0;
    left: 0;
  }
  .nv-sort-icon .fa-sort-desc {
    position: absolute;
    bottom: 0;
    left: 0;
  }
</style>

<!-- Add/Edit Form -->
<h2><i class="fa fa-th-large" aria-hidden="true"></i> {LANG.add}</h2>

<div class="panel panel-default">
    <div class="panel-body">
        <form action="{FORM_ACTION}" method="post" class="form-horizontal">
            <div class="form-group">
                <label class="col-sm-6 control-label" for="ts_minutes">{LANG.slot_minutes} <span
                        class="fa-required text-danger">(<em class="fa fa-asterisk"></em>)</span>:</label>
                <div class="col-sm-18 col-lg-10">
                    <input type="number" id="ts_minutes" name="slot_minutes" min="5" max="480" step="5"
                        value="{DATA.slot_minutes}" class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-6 control-label"></label>
                <div class="col-sm-18 col-lg-10">
                    <input type="checkbox" name="status" value="1" {CHECKED_STATUS}> {GLANG.active}
                </div>
            </div>
            <div class="row">
                <div class="col-sm-18 col-sm-offset-6">
                    <input type="hidden" name="save" value="{NV_CHECK_SESSION}">
                    <button type="submit" class="btn btn-primary">{GLANG.submit}</button>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
    (function () {
        var ADMIN_ACTION = '{FORM_ACTION}'.replace(/&amp;/g, '&').replace(/(\?|&)id=\d+/, '');

        window.nv_change_slot_weight = function (id, checksess) {
            var newW = document.getElementById('change_weight_' + id).value;
            $.post(ADMIN_ACTION, {
                changeweight: checksess,
                id: id,
                new_weight: newW
            }, function (res) {
                if (res === 'OK_' + id) {
                    location.reload();
                } else {
                    alert(res);
                }
            }).fail(function () {
                alert('Network error');
            });
        };

        window.nv_change_slot_status = function (id, checksess) {
            $.post(ADMIN_ACTION, {
                changestatus: checksess,
                id: id
            }, function (res) {
                if (res !== 'OK') {
                    alert('Update failed: ' + res);
                }
            }).fail(function () {
                alert('Network error');
            });
        };

        window.nv_delete_slot = function (id, checksess) {
            if (!confirm('{LANG.confirm_delete}')) return;
            $.post(ADMIN_ACTION, {
                delete: checksess,
                id: id
            }, function (res) {
                if (res === 'OK') {
                    location.reload();
                } else {
                    alert(res);
                }
            }).fail(function () {
                alert('Network error');
            });
        };
    })();
</script>
<!-- END: main -->