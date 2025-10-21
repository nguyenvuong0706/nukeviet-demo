<!-- BEGIN: main -->

<!-- Thanh lọc -->
<div id="serviceFilter" class="form-inline well">
<form action="{FILTER_ACTION}" method="get" class="form-inline">
  <input type="hidden" name="{NV_LANG_VARIABLE}" value="{NV_LANG_DATA}">
  <input type="hidden" name="{NV_NAME_VARIABLE}" value="{MODULE_NAME}">
  <input type="hidden" name="{NV_OP_VARIABLE}" value="{OP_NAME}">
  <div class="form-group">
    <label class="control-label sr-only" for="filter_q">{LANG.service_name}</label>
    <input type="text" id="filter_q" name="q" value="{FILTER_KEYWORD}" class="form-control input-sm" placeholder="{LANG.service_name}...">
  </div>
  <button type="submit" class="btn btn-primary btn-sm">
    <i class="fa fa-search"></i> {GLANG.search}
  </button>
  <a href="{FILTER_ACTION}" class="btn btn-danger btn-sm">{GLANG.reset}</a>
</form>
</div>

<!-- Hành động hàng loạt -->
<div class="clearfix" style="margin-bottom:8px;">
  <div class="pull-left">
    <button type="button" class="btn btn-default btn-sm" id="btn-select-all"><i class="fa fa-check-square-o"></i> {LANG.select_all}</button>
    <button type="button" class="btn btn-default btn-sm" id="btn-unselect-all"><i class="fa fa-square-o"></i> {LANG.unselect_all}</button>
    <button type="button" class="btn btn-danger btn-sm" id="btn-delete-selected"><i class="fa fa-trash"></i> {GLANG.delete}</button>
  </div>
</div>

<!-- Danh sách -->
<div class="table-responsive">
  <table class="table table-striped table-bordered table-hover">
    <thead>
      <tr>
        <th style="width:5%;text-align:center" class="text-nowrap">
          <input type="checkbox" id="chk-all">
        </th>
        <th style="width:10%" class="text-nowrap">
          <a href="{SORT.WEIGHT_URL}" class="nv-sort">
            <span>{LANG.order}</span>
            <span class="nv-sort-icon">{SORT.WEIGHT_ICON}</span>
          </a>
        </th>
        <th style="width:35%" class="text-nowrap">
          <a href="{SORT.NAME_URL}" class="nv-sort">
            <span>{LANG.service_name}</span>
            <span class="nv-sort-icon">{SORT.NAME_ICON}</span>
          </a>
        </th>
        <th style="width:20%" class="text-nowrap text-right">
          <a href="{SORT.PRICE_URL}" class="nv-sort">
            <span>{LANG.price}</span>
            <span class="nv-sort-icon">{SORT.PRICE_ICON}</span>
          </a>
        </th>
        <th style="width:20%" class="text-nowrap text-right">
          <a href="{SORT.DURA_URL}" class="nv-sort">
            <span>{LANG.duration_min}</span>
            <span class="nv-sort-icon">{SORT.DURA_ICON}</span>
          </a>
        </th>
        <th style="width:10%" class="text-center text-nowrap">{LANG.function}</th>
      </tr>
    </thead>
    <tbody>
      <!-- BEGIN: loop -->
      <tr>
        <td class="text-center">
          <input type="checkbox" class="svc-select" value="{ROW.id}">
        </td>
        <td class="text-center">
          <select id="change_weight_{ROW.id}" onchange="nv_change_service_weight('{ROW.id}', '{NV_CHECK_SESSION}');" class="form-control input-sm">
            <!-- BEGIN: weight -->
            <option value="{WEIGHT.w}"{WEIGHT.selected}>{WEIGHT.w}</option>
            <!-- END: weight -->
          </select>
        </td>
        <td>
          <strong>{ROW.name}</strong>
        </td>
        <td class="text-right">{ROW.price_f} <small>VND</small></td>
        <td class="text-right">{ROW.duration_min} <small>min</small></td>
        <td class="text-center text-nowrap">
          <a class="btn btn-sm btn-default" href="{ROW.url_edit}"><i class="fa fa-edit"></i> {GLANG.edit}</a>
          <a class="btn btn-sm btn-danger" href="javascript:void(0);" onclick="nv_delete_service('{ROW.id}', '{NV_CHECK_SESSION}');">
            <i class="fa fa-trash"></i> {GLANG.delete}
          </a>
        </td>
      </tr>
      <!-- END: loop -->
    </tbody>
  </table>
</div>

<!-- BEGIN: generate_page -->
<div class="clearfix"></div>
<div class="text-center">
  {GENERATE_PAGE}
</div>
<!-- END: generate_page -->

<div id="form-holder"></div>

<!-- Thông báo lỗi -->
<!-- BEGIN: error -->
<div class="alert alert-danger">{ERROR}</div>
<!-- END: error -->

<h2><i class="fa fa-scissors" aria-hidden="true"></i> {CAPTION}</h2>
<p class="text-info"><span class="fa-required text-danger">(<em class="fa fa-asterisk"></em>)</span> {LANG.is_required}</p>

<div class="panel panel-default">
  <div class="panel-body">
    <form method="post" action="{FORM_ACTION}" class="form-horizontal">

      <!-- Tên dịch vụ -->
      <div class="form-group">
        <label class="col-sm-6 control-label" for="svc_name">{LANG.service_name}
          <span class="fa-required text-danger">(<em class="fa fa-asterisk"></em>)</span>:
        </label>
        <div class="col-sm-18 col-lg-10">
          <input type="text" id="svc_name" name="name" value="{DATA.name}" class="form-control" required>
        </div>
      </div>

      <!-- Giá -->
      <div class="form-group">
        <label class="col-sm-6 control-label" for="svc_price">{LANG.price} (VND)</label>
        <div class="col-sm-18 col-lg-10">
          <input type="number" min="0" step="1000" id="svc_price" name="price" value="{DATA.price}" class="form-control" placeholder="0">
        </div>
      </div>

      <!-- Thời lượng -->
      <div class="form-group">
        <label class="col-sm-6 control-label" for="svc_duration">{LANG.duration_min}</label>
        <div class="col-sm-18 col-lg-10">
          <input type="number" min="5" max="480" step="5" id="svc_duration" name="duration_min" value="{DATA.duration_min}" class="form-control">
          <span class="help-block">{LANG.duration_help}</span>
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

<!-- Scroll về form khi cần -->
<!-- BEGIN: scroll -->
<script>
$(window).on('load', function(){
  $('html, body').animate({ scrollTop: $('#form-holder').offset().top }, 200, function(){
    $('#svc_name').focus();
  });
});
</script>
<!-- END: scroll -->

<!-- CSS cho icon sort -->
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

<!-- JS AJAX -->
<script>
(function(){
  var ADMIN_ACTION = '{FORM_ACTION}'.replace(/&amp;/g, '&').replace(/(\?|&)id=\d+/, '');

  window.nv_change_service_weight = function(id, checksess){
    var newWeight = $('#change_weight_' + id).val();
    $.post(ADMIN_ACTION, {
      changeweight: checksess, id: id, new_weight: newWeight
    }, function(res){
      if(res === 'OK_' + id){ location.reload(); } else { alert(res); }
    }).fail(function(){ alert('Network error'); });
  };

  window.nv_delete_service = function(id, checksess){
    if(!confirm('{LANG.confirm_delete}')) return;
    $.post(ADMIN_ACTION, {
      delete: checksess, id: id
    }, function(res){
      if(res === 'OK'){
        location.reload();
      } else if(res.indexOf('HAS_APPOINTMENT_') === 0){
        alert('{LANG.has_appointment}');
      } else {
        alert(res);
      }
    }).fail(function(){ alert('Network error'); });
  };

  // Bulk select/delete
  var $chkAll = $('#chk-all');

  $('#btn-select-all').on('click', function(){
    $('.svc-select').prop('checked', true);
    $chkAll.prop('checked', true);
  });

  $('#btn-unselect-all').on('click', function(){
    $('.svc-select').prop('checked', false);
    $chkAll.prop('checked', false);
  });

  $chkAll.on('change', function(){
    $('.svc-select').prop('checked', this.checked);
  });

  $(document).on('change', '.svc-select', function(){
    if(!this.checked){ $chkAll.prop('checked', false); }
  });

  $('#btn-delete-selected').on('click', function(){
    var ids = $('.svc-select:checked').map(function(){ return $(this).val(); }).get();
    if(ids.length === 0){
      alert('{LANG.no_selected}');
      return;
    }
    if(!confirm('{LANG.confirm_delete_selected}'.replace('%d', ids.length))){
      return;
    }
    $.post(ADMIN_ACTION, {
      bulkdelete: '{NV_CHECK_SESSION}',
      ids: ids.join(',')
    }, function(resp){
      try{
        var data = (typeof resp === 'string') ? JSON.parse(resp) : resp;
        if(data.ok){
          var msg = [];
          if(data.deleted && data.deleted.length){ msg.push('{LANG.deleted_n}'.replace('%d', data.deleted.length)); }
          if(data.blocked && data.blocked.length){ msg.push('{LANG.blocked_ids}'.replace('%s', data.blocked.join(', '))); }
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

})();
</script>

<!-- END: main -->
