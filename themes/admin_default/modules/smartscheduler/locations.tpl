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
          <!-- Hiển thị danh sách dịch vụ -->
          <div><small class="text-muted">{LANG.services}: {ROW.services_text}</small></div>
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
  .nv-sort-icon .fa-sort-asc { position: absolute; top: 0; left: 0; }
  .nv-sort-icon .fa-sort-desc { position: absolute; bottom: 0; left: 0; }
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
    <form class="form-horizontal" method="post" action="{FORM_ACTION}" enctype="multipart/form-data">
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
      <div class="form-group">
        <label class="col-sm-6 control-label">{LANG.services}</label>
        <div class="col-sm-18 col-lg-10">
          <!-- BEGIN: services -->
          <label class="checkbox-inline">
            <input type="checkbox" name="service_ids[]" value="{SERVICE.id}" {SERVICE.checked}> {SERVICE.name}
          </label> <br/>
          <!-- END: services -->
          <span class="help-block">Chọn một hoặc nhiều dịch vụ cho chi nhánh này.</span>
        </div>
      </div>

      <!-- Hình ảnh chi nhánh -->
      <!-- Hình hiện tại -->
      <div class="form-group">
        <label class="col-sm-6 control-label">Hình hiện tại:</label>
        <div class="col-sm-18">
          <!-- BEGIN: old_images -->
          <div class="image-item" id="imgrow_{IMG.id}" style="display:inline-block; margin:6px; position:relative;">
            <img id="img_{IMG.id}" src="{IMG.image}" class="img-thumbnail" style="width:120px; height:120px; object-fit:cover;">
            <!-- Nút edit (pencil) -->
            <button type="button" class="btn btn-xs btn-default edit-image-btn" data-id="{IMG.id}" 
                    style="position:absolute; top:6px; left:6px;">
              <i class="fa fa-pencil"></i>
            </button>
            <!-- Nút delete -->
            <button type="button" class="btn btn-xs btn-danger" onclick="deleteImage({IMG.id})"
                    style="position:absolute; top:6px; right:6px;">
              <i class="fa fa-trash"></i>
            </button>
            <!-- Input file ẩn cho từng ảnh -->
            <input type="file" id="file_{IMG.id}" data-id="{IMG.id}" class="hidden edit-image-input" accept="image/*" style="display:none;">
          </div>
          <!-- END: old_images -->
        </div>
      </div>

      <div class="form-group">
        <label class="col-sm-6 control-label">Thêm hình mới:</label>
        <div class="col-sm-18">
          <input type="file" name="images[]" multiple accept="image/*">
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

<!-- JS chung cho AJAX đổi weight/xoá + bulk delete -->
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
function deleteImage(id) {
  if (!confirm('Xóa ảnh này?')) return;
  $.post('{FORM_ACTION}'.replace(/&amp;/g,'&'), {
    delimg: '{NV_CHECK_SESSION}',
    imgid: id
  }, function(res){
    if (res === 'OK') location.reload();
    else alert(res);
  });
}

// Replace image (pencil)
(function(){
  $(document).on('click', '.edit-image-btn', function(){
    var id = $(this).data('id');
    $('#file_'+id).trigger('click');
  });

  $(document).on('change', '.edit-image-input', function(){
    var id   = $(this).data('id');
    var file = this.files[0];
    if(!file) return;

    var okExt = ['jpg','jpeg','png','gif','webp'];
    var ext   = (file.name.split('.').pop() || '').toLowerCase();
    if(okExt.indexOf(ext) === -1){
      alert('Định dạng không hỗ trợ');
      this.value = '';
      return;
    }

    var fd = new FormData();
    fd.append('replaceimage', '{NV_CHECK_SESSION}');
    fd.append('imgid', id);
    fd.append('file', file);

    var url = '{FORM_ACTION}'.replace(/&amp;/g, '&');

    var $btn  = $('.edit-image-btn[data-id="'+id+'"]');
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

    $.ajax({
      url: url,
      type: 'POST',
      data: fd,
      processData: false,
      contentType: false,
      success: function(res){
        try {
          var data = (typeof res === 'string') ? JSON.parse(res) : res;
          if(data.ok){
            $('#img_'+id).attr('src', data.url + '?t=' + Date.now());
          } else {
            alert(data.msg || 'Không thể thay ảnh');
          }
        } catch(e){
          alert('Lỗi không mong muốn: ' + res);
        }
      },
      error: function(){
        alert('Network error');
      },
      complete: function(){
        $btn.prop('disabled', false).html('<i class="fa fa-pencil"></i>');
      }
    });
  });
})();
</script>

<!-- END: main -->
