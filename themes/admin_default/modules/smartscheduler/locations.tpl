<!-- BEGIN: main -->

<!-- Thanh lọc -->
<div id="locationFilter" class="form-inline well">
<form action="{FILTER_ACTION}" method="get" class="form-inline">
  <input type="hidden" name="{NV_LANG_VARIABLE}" value="{NV_LANG_DATA}">
  <input type="hidden" name="{NV_NAME_VARIABLE}" value="{MODULE_NAME}">
  <input type="hidden" name="{NV_OP_VARIABLE}" value="{OP_NAME}">

  <div class="form-group">
    <label class="control-label" style="margin-right:4px;">{LANG.province}</label>
    <select class="form-control input-sm" name="id_province" onchange="this.form.submit()">
      <!-- BEGIN: filter_province -->
      <option value="{PROV.key}"{PROV.selected}>{PROV.title}</option>
      <!-- END: filter_province -->
    </select>
  </div>

  <div class="form-group">
    <label class="control-label sr-only" for="filter_q">{LANG.branch_name}</label>
    <input type="text" id="filter_q" name="q" value="{FILTER_KEYWORD}" class="form-control input-sm" placeholder="{LANG.branch_name}...">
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
    <button type="button" class="btn btn-default btn-sm" id="btn-select-all"><i class="fa fa-check-square-o"></i> Chọn tất cả</button>
    <button type="button" class="btn btn-default btn-sm" id="btn-unselect-all"><i class="fa fa-square-o"></i> Bỏ chọn</button>
    <button type="button" class="btn btn-danger btn-sm" id="btn-delete-selected"><i class="fa fa-trash"></i> Xóa đã chọn</button>
  </div>
</div>

<!-- Bảng danh sách -->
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

        <th style="width:55%" class="text-nowrap">
          <a href="{SORT.NAME_URL}" class="nv-sort">
            <span>{LANG.location_name}</span>
            <span class="nv-sort-icon">{SORT.NAME_ICON}</span>
          </a>
        </th>

        <th style="width:20%" class="text-nowrap">
          <a href="{SORT.PROV_URL}" class="nv-sort">
            <span>{LANG.province}</span>
            <span class="nv-sort-icon">{SORT.PROV_ICON}</span>
          </a>
        </th>

        <th style="width:10%" class="text-center text-nowrap">{LANG.function}</th>
      </tr>
    </thead>

    <tbody>
      <!-- BEGIN: loop -->
      <tr>
        <td class="text-center">
          <input type="checkbox" class="loc-select" value="{ROW.id}">
        </td>
        <td class="text-center">
          <select id="change_weight_{ROW.id}" onchange="nv_change_location_weight('{ROW.id}', '{NV_CHECK_SESSION}');" class="form-control input-sm">
            <!-- BEGIN: weight -->
            <option value="{WEIGHT.w}"{WEIGHT.selected}>{WEIGHT.w}</option>
            <!-- END: weight -->
          </select>
        </td>
        <td>
          <strong>{ROW.name}</strong>
          <div><small class="text-muted">{ROW.address}</small></div>
          <div><small class="text-muted">{LANG.open_close}: {ROW.open_hour}:00 - {ROW.close_hour}:00 • {LANG.slot_minutes}: {ROW.slot_minutes}</small></div>
        </td>
        <td>{ROW.province_title}</td>
        <td class="text-center text-nowrap">
          <a class="btn btn-sm btn-default" href="{ROW.url_edit}"><i class="fa fa-edit"></i> {GLANG.edit}</a>
          <a class="btn btn-sm btn-danger" href="javascript:void(0);" onclick="nv_delete_location('{ROW.id}', '{NV_CHECK_SESSION}');">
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

<div id="form-holder"></div>

<!-- Thông báo lỗi -->
<!-- BEGIN: error -->
<div class="alert alert-danger">{ERROR}</div>
<!-- END: error -->
<h2><i class="fa fa-building" aria-hidden="true"></i> {CAPTION}</h2>
<p class="text-info"><span class="fa-required text-danger">(<em class="fa fa-asterisk"></em>)</span> {LANG.is_required}</p>

<div class="panel panel-default">
  <div class="panel-body">
    <form method="post" action="{FORM_ACTION}" class="form-horizontal">

      <!-- Tên địa điểm -->
      <div class="form-group">
        <label class="col-sm-6 control-label" for="element_name">{LANG.location_name}
          <span class="fa-required text-danger">(<em class="fa fa-asterisk"></em>)</span>:
        </label>
        <div class="col-sm-18 col-lg-10">
          <input type="text" id="element_name" name="name" value="{DATA.name}" class="form-control" required>
        </div>
      </div>

      <!-- Địa chỉ -->
      <div class="form-group">
        <label class="col-sm-6 control-label" for="element_address">{LANG.address}</label>
        <div class="col-sm-18 col-lg-10">
          <input type="text" id="element_address" name="address" value="{DATA.address}" class="form-control" placeholder="VD: 45 Trần Hưng Đạo, Q.5">
        </div>
      </div>

      <!-- Tỉnh/TP -->
      <div class="form-group">
        <label class="col-sm-6 control-label" for="element_id_province">{LANG.province}</label>
        <div class="col-sm-18 col-lg-10">
          <select class="form-control" name="id_province" id="element_id_province">
            <!-- BEGIN: province -->
            <option value="{PROV.key}"{PROV.selected}>{PROV.title}</option>
            <!-- END: province -->
          </select>
        </div>
      </div>

      <!-- Giờ mở/đóng (0-23) -->
      <div class="form-group">
        <label class="col-sm-6 control-label">{LANG.open_close}</label>
        <div class="col-sm-18 col-lg-10">
          <input type="number" min="0" max="23" step="1" class="form-control" name="open_hour" value="{DATA.open_hour}" placeholder="0-23">
          <span class="help-block">{LANG.open_hour_help}</span>
        </div>
      </div>
      <div class="form-group">
        <label class="col-sm-6 control-label"></label>
        <div class="col-sm-18 col-lg-10">
          <input type="number" min="0" max="23" step="1" class="form-control" name="close_hour" value="{DATA.close_hour}" placeholder="0-23">
          <span class="help-block">{LANG.close_hour_help}</span>
        </div>
      </div>

      <!-- Bước thời gian (phút) -->
      <div class="form-group">
        <label class="col-sm-6 control-label" for="element_slot">{LANG.slot_minutes}</label>
        <div class="col-sm-18 col-lg-10">
          <select id="element_slot" name="slot_minutes" class="form-control">
            <!-- BEGIN: slot_minutes -->
            <option value="{SLOT.value}" {SLOT.selected}>{SLOT.value}</option>
            <!-- END: slot_minutes -->
          </select>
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
    $('[name="title"]').focus();
  });
});
</script>
<!-- END: scroll -->

<!-- JS chung cho AJAX đổi weight/xoá + sinh alias + bulk delete -->
<script>
(function(){
  // Lấy base URL từ FORM_ACTION (đã có language/module/op & giữ filter)
  var ADMIN_ACTION = '{FORM_ACTION}'.replace(/&amp;/g, '&').replace(/(\?|&)id=\d+/, '');

  window.nv_change_location_weight = function(id, checksess){
    var newWeight = $('#change_weight_' + id).val();
    $.post(ADMIN_ACTION, {
      changeweight: checksess,
      id: id,
      new_weight: newWeight
    }, function(res){
      if(res === 'OK_' + id){ location.reload(); } else { alert(res); }
    }).fail(function(){ alert('Network error'); });
  };

  window.nv_delete_location = function(id, checksess){
    if(!confirm('{LANG.confirm_delete}')) return;
    $.post(ADMIN_ACTION, {
      delete: checksess,
      id: id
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

  // Nút sinh alias từ title (giống “kiểu này nè”)
  window.get_province_alias = function(id, checksess){
    var title = $('#element_title').val();
    if(!title){ alert('{LANG.alias_need_title}'); $('#element_title').focus(); return; }
    $.post(ADMIN_ACTION, {
      getalias: checksess,
      id: id,
      title: title
    }, function(res){
      // server trả về alias thuần (slug)
      if(res){ $('#element_alias').val(res); }
    }).fail(function(){ alert('Network error'); });
  };

  // ========= Bulk select/delete =========
  var $chkAll = $('#chk-all');

  $('#btn-select-all').on('click', function(){
    $('.loc-select').prop('checked', true);
    $chkAll.prop('checked', true);
  });

  $('#btn-unselect-all').on('click', function(){
    $('.loc-select').prop('checked', false);
    $chkAll.prop('checked', false);
  });

  $chkAll.on('change', function(){
    $('.loc-select').prop('checked', this.checked);
  });

  $(document).on('change', '.loc-select', function(){
    // nếu bỏ chọn 1 cái thì bỏ check master
    if(!this.checked){ $chkAll.prop('checked', false); }
  });

  $('#btn-delete-selected').on('click', function(){
    var ids = $('.loc-select:checked').map(function(){ return $(this).val(); }).get();
    if(ids.length === 0){
      alert('Chưa chọn bản ghi nào!');
      return;
    }
    if(!confirm('Bạn chắc chắn muốn xóa ' + ids.length + ' bản ghi đã chọn?')){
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
          if(data.deleted && data.deleted.length){
            msg.push('Đã xóa: ' + data.deleted.length + ' mục.');
          }
          if(data.blocked && data.blocked.length){
            msg.push('Bị chặn do còn lịch hẹn: ' + data.blocked.join(', '));
          }
          if(data.notfound && data.notfound.length){
            msg.push('Không tìm thấy: ' + data.notfound.join(', '));
          }
          alert(msg.join('\n') || 'Thao tác hoàn tất');
          location.reload();
        } else {
          alert('Lỗi: ' + (data.msg || 'Không thực hiện được'));
        }
      } catch(e){
        alert('Có lỗi không mong muốn: ' + resp);
      }
    }).fail(function(){
      alert('Network error');
    });
  });

})();
</script>

<!-- END: main -->
