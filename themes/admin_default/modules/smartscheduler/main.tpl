<!-- BEGIN: main -->

<!-- FILTER BAR -->
<div class="well">
<form action="{FILTER_ACTION}" method="get" class="form-inline">
  <input type="hidden" name="{NV_LANG_VARIABLE}" value="{NV_LANG_DATA}">
  <input type="hidden" name="{NV_NAME_VARIABLE}" value="{MODULE_NAME}">
  <input type="hidden" name="{NV_OP_VARIABLE}" value="{OP_NAME}">

  <div class="form-group">
    <label class="control-label">{LANG.location}</label>
    <select class="form-control input-sm" name="location_id" onchange="this.form.submit()">
      <option value="0">-- {LANG.all} --</option>
      <!-- BEGIN: filter_location_opt -->
      <option value="{LOC.id}"{LOC.sel2}>{LOC.name}</option>
      <!-- END: filter_location_opt -->
    </select>
  </div>

  <div class="form-group">
    <label class="control-label">{LANG.service}</label>
    <select class="form-control input-sm" name="service_id" onchange="this.form.submit()">
      <option value="0">-- {LANG.all} --</option>
      <!-- BEGIN: filter_service_opt -->
      <option value="{SVC.id}"{SVC.sel2}>{SVC.name}</option>
      <!-- END: filter_service_opt -->
    </select>
  </div>

  <div class="form-group">
    <label class="control-label">{LANG.stylist}</label>
    <select class="form-control input-sm" name="stylist_id" onchange="this.form.submit()">
      <option value="0">-- {LANG.all} --</option>
      <!-- BEGIN: filter_stylist_opt -->
      <option value="{STY.id}"{STY.sel2}>{STY.name}</option>
      <!-- END: filter_stylist_opt -->
    </select>
  </div>

  <div class="form-group">
    <label class="control-label">{LANG.status}</label>
    <select class="form-control input-sm" name="status" onchange="this.form.submit()">
      <option value="-1">-- {LANG.all} --</option>
      <!-- BEGIN: filter_status_opt -->
      <option value="{STAT.key}"{STAT.sel2}>{STAT.title}</option>
      <!-- END: filter_status_opt -->
    </select>
  </div>

  <div class="form-group">
    <label class="control-label">{LANG.from}</label>
    <input type="date" class="form-control input-sm" name="date_from" value="{FILTER_FROM}">
  </div>
  <div class="form-group">
    <label class="control-label">{LANG.to}</label>
    <input type="date" class="form-control input-sm" name="date_to" value="{FILTER_TO}">
  </div>

  <div class="form-group">
    <input type="text" name="q" value="{FILTER_KEYWORD}" placeholder="{LANG.customer_name} / {LANG.note}..." class="form-control input-sm">
  </div>

  <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-search"></i> {GLANG.search}</button>
  <a href="{FILTER_ACTION}" class="btn btn-danger btn-sm">{GLANG.reset}</a>
</form>
</div>

<!-- BULK BAR -->
<div class="clearfix" style="margin-bottom:8px;">
  <div class="pull-left">
    <button type="button" class="btn btn-default btn-sm" id="btn-select-all"><i class="fa fa-check-square-o"></i> {LANG.select_all}</button>
    <button type="button" class="btn btn-default btn-sm" id="btn-unselect-all"><i class="fa fa-square-o"></i> {LANG.unselect_all}</button>
    <button type="button" class="btn btn-danger btn-sm" id="btn-delete-selected"><i class="fa fa-trash"></i> {GLANG.delete}</button>
  </div>
</div>

<!-- LIST -->
<div class="table-responsive">
  <table class="table table-striped table-bordered table-hover">
    <thead>
      <tr>
        <th style="width:3%" class="text-center"><input type="checkbox" id="chk-all"></th>

        <th style="width:10%" class="text-nowrap">
          <a href="{SORT.DATE_URL}" class="nv-sort">
            <span>{LANG.date}</span>
            <span class="nv-sort-icon">{SORT.DATE_ICON}</span>
          </a>
          /
          <a href="{SORT.TIME_URL}" class="nv-sort">
            <span>{LANG.time}</span>
            <span class="nv-sort-icon">{SORT.TIME_ICON}</span>
          </a>
        </th>

        <th style="width:10%" class="text-nowrap">
          <a href="{SORT.END_URL}" class="nv-sort">
            <span>{LANG.end_time}</span>
            <span class="nv-sort-icon">{SORT.END_ICON}</span>
          </a>
        </th>

        <th style="width:14%" class="text-nowrap">
          <a href="{SORT.LOC_URL}" class="nv-sort">
            <span>{LANG.location}</span>
            <span class="nv-sort-icon">{SORT.LOC_ICON}</span>
          </a>
        </th>

        <th style="width:14%" class="text-nowrap">
          <a href="{SORT.SVC_URL}" class="nv-sort">
            <span>{LANG.service}</span>
            <span class="nv-sort-icon">{SORT.SVC_ICON}</span>
          </a>
        </th>

        <th style="width:14%" class="text-nowrap">
          <a href="{SORT.STY_URL}" class="nv-sort">
            <span>{LANG.stylist}</span>
            <span class="nv-sort-icon">{SORT.STY_ICON}</span>
          </a>
        </th>

        <th style="width:16%" class="text-nowrap">
          <a href="{SORT.CUS_URL}" class="nv-sort">
            <span>{LANG.customer_name}</span>
            <span class="nv-sort-icon">{SORT.CUS_ICON}</span>
          </a>
        </th>

        <th style="width:10%" class="text-nowrap">
          <a href="{SORT.STATUS_URL}" class="nv-sort">
            <span>{LANG.status}</span>
            <span class="nv-sort-icon">{SORT.STATUS_ICON}</span>
          </a>
        </th>

        <th style="width:6%" class="text-nowrap text-center">
          <a href="{SORT.WEIGHT_URL}" class="nv-sort">
            <span>{LANG.order}</span>
            <span class="nv-sort-icon">{SORT.WEIGHT_ICON}</span>
          </a>
        </th>

        <th style="width:7%" class="text-center text-nowrap">{LANG.function}</th>
      </tr>
    </thead>
    <tbody>
      <!-- BEGIN: loop -->
      <tr>
        <td class="text-center"><input type="checkbox" class="appt-select" value="{ROW.id}"></td>
        <td>{ROW.date_f}<br><small class="text-muted">{ROW.time_f}</small></td>
        <td>{ROW.end_f}</td>
        <td>{ROW.location_name}</td>
        <td>{ROW.service_name}</td>
        <td>{ROW.stylist_name}</td>
        <td><strong>{ROW.customer_name}</strong><br><small class="text-muted">{ROW.note}</small></td>
        <td>
          <select id="status_{ROW.id}" class="form-control input-sm"
                  onchange="nv_change_appt_status('{ROW.id}', '{NV_CHECK_SESSION}')">
            <!-- BEGIN: status_opt -->
            <option value="{STATROW.key}"{STATROW.sel}>{STATROW.title}</option>
            <!-- END: status_opt -->
          </select>
        </td>
        <td class="text-center">
          <select id="change_weight_{ROW.id}" onchange="nv_change_appt_weight('{ROW.id}', '{NV_CHECK_SESSION}');" class="form-control input-sm">
            <!-- BEGIN: weight -->
            <option value="{WEIGHT.w}"{WEIGHT.selected}>{WEIGHT.w}</option>
            <!-- END: weight -->
          </select>
        </td>
        <td class="text-center text-nowrap">
          <a class="btn btn-sm btn-default" href="{ROW.url_edit}"><i class="fa fa-edit"></i> {GLANG.edit}</a>
          <a class="btn btn-sm btn-danger" href="javascript:void(0);" onclick="nv_delete_appt('{ROW.id}', '{NV_CHECK_SESSION}');"><i class="fa fa-trash"></i> {GLANG.delete}</a>
        </td>
      </tr>
      <!-- END: loop -->
    </tbody>
  </table>
</div>

<!-- BEGIN: generate_page -->
<div class="clearfix"></div>
<div class="text-center">{GENERATE_PAGE}</div>
<!-- END: generate_page -->

<div id="form-holder"></div>

<!-- ERROR -->
<!-- BEGIN: error -->
<div class="alert alert-danger">{ERROR}</div>
<!-- END: error -->

<h2><i class="fa fa-calendar" aria-hidden="true"></i> {CAPTION}</h2>
<p class="text-info"><span class="fa-required text-danger">(<em class="fa fa-asterisk"></em>)</span> {LANG.is_required}</p>

<div class="panel panel-default">
  <div class="panel-body">
    <form method="post" action="{FORM_ACTION}" class="form-horizontal">

      <div class="form-group">
        <label class="col-sm-6 control-label" for="customer_name">{LANG.customer_name}
          <span class="fa-required text-danger">(<em class="fa fa-asterisk"></em>)</span>:
        </label>
        <div class="col-sm-18 col-lg-10">
          <input type="text" id="customer_name" name="customer_name" value="{DATA.customer_name}" class="form-control" required>
        </div>
      </div>

      <div class="form-group">
        <label class="col-sm-6 control-label">{LANG.location}</label>
        <div class="col-sm-18 col-lg-10">
          <select class="form-control" name="location_id" id="form_location">
            <option value="0">-- {LANG.select} --</option>
            <!-- BEGIN: location_opt -->
            <option value="{LOC.id}"{LOC.sel1}>{LOC.name}</option>
            <!-- END: location_opt -->
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="col-sm-6 control-label">{LANG.service}</label>
        <div class="col-sm-18 col-lg-10">
          <select class="form-control" name="service_id">
            <option value="0">-- {LANG.select} --</option>
            <!-- BEGIN: service_opt -->
            <option value="{SVC.id}"{SVC.sel1}>{SVC.name}</option>
            <!-- END: service_opt -->
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="col-sm-6 control-label">{LANG.stylist}</label>
        <div class="col-sm-18 col-lg-10">
          <select class="form-control" name="stylist_id" id="form_stylist">
            <option value="0">-- {LANG.select} --</option>
            <!-- BEGIN: stylist_opt -->
            <option value="{STY.id}"{STY.sel1}>{STY.name}</option>
            <!-- END: stylist_opt -->
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="col-sm-6 control-label" for="customer_id">{LANG.customer_id}</label>
        <div class="col-sm-18 col-lg-10">
          <input type="number" min="0" id="customer_id" name="customer_id" value="{DATA.customer_id}" class="form-control" placeholder="0">
          <span class="help-block">{LANG.customer_id_help}</span>
        </div>
      </div>

      <div class="form-group">
        <label class="col-sm-6 control-label">{LANG.date}</label>
        <div class="col-sm-18 col-lg-10">
          <input type="date" class="form-control" name="date" value="{DATA.date}">
        </div>
      </div>

      <div class="form-group">
        <label class="col-sm-6 control-label">{LANG.time}</label>
        <div class="col-sm-18 col-lg-10">
          <input type="time" class="form-control" name="time" value="{DATA.time}">
        </div>
      </div>

      <div class="form-group">
        <label class="col-sm-6 control-label">{LANG.end_time}</label>
        <div class="col-sm-18 col-lg-10">
          <input type="time" class="form-control" name="end_time" value="{DATA.end_time}">
        </div>
      </div>

      <div class="form-group">
        <label class="col-sm-6 control-label">{LANG.status}</label>
        <div class="col-sm-18 col-lg-10">
          <select class="form-control" name="status">
            <!-- BEGIN: form_status_opt -->
            <option value="{STAT.key}"{STAT.sel1}>{STAT.title}</option>
            <!-- END: form_status_opt -->
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="col-sm-6 control-label" for="note">{LANG.note}</label>
        <div class="col-sm-18 col-lg-10">
          <input type="text" id="note" name="note" value="{DATA.note}" class="form-control" placeholder="">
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

<!-- Scroll khi cần -->
<!-- BEGIN: scroll -->
<script>
$(window).on('load', function(){
  $('html, body').animate({ scrollTop: $('#form-holder').offset().top }, 200, function(){
    $('#customer_name').focus();
  });
});
</script>
<!-- END: scroll -->

<!-- CSS cho icon sort -->
<style>
  a.nv-sort { color:#337ab7; text-decoration:none; }
  a.nv-sort:hover { text-decoration:underline; }
  .nv-sort-icon { margin-left:4px; position: relative;}
  .nv-sort-icon .fa-sort-asc { position: absolute; top: 0; left: 0; }
  .nv-sort-icon .fa-sort-desc { position: absolute; bottom: 0; left: 0; }
</style>

<!-- JS AJAX -->
<script>
(function(){
  var ADMIN_ACTION = '{FORM_ACTION}'.replace(/&amp;/g, '&').replace(/(\?|&)id=\d+/, '');

  window.nv_change_appt_weight = function(id, checksess){
    var newWeight = $('#change_weight_' + id).val();
    $.post(ADMIN_ACTION, { changeweight: checksess, id: id, new_weight: newWeight }, function(res){
      if(res === 'OK_' + id){ location.reload(); } else { alert(res); }
    }).fail(function(){ alert('Network error'); });
  };

  window.nv_change_appt_status = function(id, checksess){
    var st = $('#status_' + id).val();
    $.post(ADMIN_ACTION, { changestatus: checksess, id: id, status: st }, function(res){
      if(res !== 'OK'){ alert(res); }
    }).fail(function(){ alert('Network error'); });
  };

  window.nv_delete_appt = function(id, checksess){
    if(!confirm('{LANG.confirm_delete}')) return;
    $.post(ADMIN_ACTION, { delete: checksess, id: id }, function(res){
      if(res === 'OK'){ location.reload(); } else { alert(res); }
    }).fail(function(){ alert('Network error'); });
  };

  // Bulk
  var $chkAll = $('#chk-all');
  $('#btn-select-all').on('click', function(){ $('.appt-select').prop('checked', true); $chkAll.prop('checked', true); });
  $('#btn-unselect-all').on('click', function(){ $('.appt-select').prop('checked', false); $chkAll.prop('checked', false); });
  $chkAll.on('change', function(){ $('.appt-select').prop('checked', this.checked); });
  $(document).on('change', '.appt-select', function(){ if(!this.checked){ $chkAll.prop('checked', false); } });

  $('#btn-delete-selected').on('click', function(){
    var ids = $('.appt-select:checked').map(function(){ return $(this).val(); }).get();
    if(ids.length === 0){ alert('{LANG.no_selected}'); return; }
    if(!confirm('{LANG.confirm_delete_selected}'.replace('%d', ids.length))){ return; }
    $.post(ADMIN_ACTION, { bulkdelete: '{NV_CHECK_SESSION}', ids: ids.join(',') }, function(resp){
      try{
        var data = (typeof resp === 'string') ? JSON.parse(resp) : resp;
        if(data.ok){
          var msg = [];
          if(data.deleted && data.deleted.length){ msg.push('{LANG.deleted_n}'.replace('%d', data.deleted.length)); }
          if(data.notfound && data.notfound.length){ msg.push('{LANG.notfound_ids}'.replace('%s', data.notfound.join(', '))); }
          alert(msg.join('\n') || '{LANG.done}');
          location.reload();
        } else {
          alert('Lỗi: ' + (data.msg || 'Không thực hiện được'));
        }
      } catch(e){
        alert('Có lỗi không mong muốn: ' + resp);
      }
    }).fail(function(){ alert('Network error'); });
  });

  // ==== Load stylists for FORM when location changes (filter tại chỗ) ====
  function loadStylistsForForm(locId, selectedId){
    var url = ADMIN_ACTION;
    url += (url.indexOf('?')>-1 ? '&' : '?') + 'ajx=stylists&token={NV_CHECK_SESSION}&location_id=' + (locId || 0);

    $.get(url, function(resp){
      var $sel = $('#form_stylist');
      $sel.empty().append('<option value="0">-- {LANG.select} --</option>');
      if(resp && resp.ok && resp.items){
        resp.items.forEach(function(it){
          var sel = (parseInt(selectedId) === parseInt(it.id)) ? ' selected' : '';
          $sel.append('<option value="'+it.id+'"'+sel+'>'+it.name+'</option>');
        });
      }
    }).fail(function(){ alert('Network error'); });
  }

  // bind change
  $('#form_location').on('change', function(){
    loadStylistsForForm(this.value, 0);
  });

})();
</script>

<!-- END: main -->
