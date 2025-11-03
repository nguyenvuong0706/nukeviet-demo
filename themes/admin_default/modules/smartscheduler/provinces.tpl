<!-- BEGIN: main -->
<!-- BEGIN: add_btn -->
<div class="form-group">
  <a href="#" data-toggle="add" class="btn btn-success btn-sm">
    <i class="fa fa-plus"></i> {LANG.province_add}
  </a>
</div>
<script>
$(function(){
  $('[data-toggle="add"]').on('click', function(e){
    e.preventDefault();
    $('html, body').animate({ scrollTop: $('#form-holder').offset().top }, 200, function(){
      $('[name="title"]').focus();
    });
  });
});
</script>
<!-- END: add_btn -->

<div class="table-responsive">
  <table class="table table-striped table-bordered table-hover">
    <thead>
      <tr>
        <th style="width:10%" class="text-nowrap">{LANG.order}</th>
        <th style="width:65%" class="text-nowrap">{LANG.title}</th>
        <th style="width:15%" class="text-center text-nowrap">{LANG.status}</th>
        <th style="width:10%" class="text-center text-nowrap">{LANG.function}</th>
      </tr>
    </thead>
    <tbody>
      <!-- BEGIN: loop -->
      <tr>
        <td class="text-center">
          <select id="change_weight_{ROW.id}" onchange="nv_change_province_weight('{ROW.id}', '{NV_CHECK_SESSION}');" class="form-control input-sm">
            <!-- BEGIN: weight -->
            <option value="{WEIGHT.w}"{WEIGHT.selected}>{WEIGHT.w}</option>
            <!-- END: weight -->
          </select>
        </td>
        <td><strong><a href="{ROW.url_locations}">{ROW.title}</a></strong> (<span class="text-info">{ROW.num_locations}</span>)</td>

        <td class="text-center">
          <input name="status" id="change_status{ROW.id}" value="1" type="checkbox"{ROW.status_render}
                 onclick="nv_change_province_status('{ROW.id}', '{NV_CHECK_SESSION}');">
        </td>
        <td class="text-center text-nowrap">
          <a class="btn btn-sm btn-default" href="{ROW.url_edit}"><i class="fa fa-edit"></i> {GLANG.edit}</a>
          <a class="btn btn-sm btn-danger" href="javascript:void(0);" onclick="nv_delete_province('{ROW.id}', '{NV_CHECK_SESSION}');">
            <i class="fa fa-trash"></i> {GLANG.delete}
          </a>
        </td>
      </tr>
      <!-- END: loop -->
    </tbody>
  </table>
</div>

<div id="form-holder"></div>

<!-- BEGIN: error -->
<div class="alert alert-danger">{ERROR}</div>
<!-- END: error -->

<h2><i class="fa fa-map" aria-hidden="true"></i> {CAPTION}</h2>
<p class="text-info"><span class="fa-required text-danger">(<em class="fa fa-asterisk"></em>)</span> {LANG.is_required}</p>

<div class="panel panel-default">
  <div class="panel-body">
    <form method="post" action="{FORM_ACTION}" class="form-horizontal">
      <div class="form-group">
        <label class="col-sm-6 control-label" for="element_title">{LANG.title}
          <span class="fa-required text-danger">(<em class="fa fa-asterisk"></em>)</span>:</label>
        <div class="col-sm-18 col-lg-10">
          <input type="text" id="element_title" name="title" value="{DATA.title}" class="form-control">
        </div>
      </div>
      <div class="form-group">
        <label class="col-sm-6 control-label" for="element_alias">{LANG.alias}</label>
        <div class="col-sm-18 col-lg-10">
          <div class="input-group">
            <input type="text" id="element_alias" name="alias" value="{DATA.alias}" class="form-control">
            <span class="input-group-btn">
              <button class="btn btn-default" type="button" onclick="get_province_alias('{DATA.id}', '{NV_CHECK_SESSION}')">
                <i class="fa fa-retweet"></i>
              </button>
            </span>
          </div>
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

<!-- BEGIN: scroll -->
<script>
$(window).on('load', function(){
  $('html, body').animate({ scrollTop: $('#form-holder').offset().top }, 200, function(){
    $('[name="title"]').focus();
  });
});
</script>
<!-- END: scroll -->

<!-- BEGIN: getalias -->
<script>
$(function(){
  var autoAlias = true;
  $('#element_title').on('change', function(){
    if (autoAlias) {
      get_province_alias('{DATA.id}', '{NV_CHECK_SESSION}');
    }
  });
  $('#element_alias').on('keyup', function(){
    autoAlias = ($.trim($(this).val()) == '');
  });
});
</script>
<!-- END: getalias -->
 <script>
(function(){
  var ADMIN_ACTION = '{FORM_ACTION}'.replace(/&amp;/g, '&').replace(/(\?|&)id=\d+/, '');

  window.get_province_alias = function(id, checksess){
    var title = $('#element_title').val();
    $.post(ADMIN_ACTION, {
      changealias: checksess,
      id: id,
      title: title
    }, function(alias){
      $('#element_alias').val(alias);
    }).fail(function(){ alert('Network error'); });
  };

  window.nv_change_province_weight = function(id, checksess){
    var newWeight = $('#change_weight_' + id).val();
    $.post(ADMIN_ACTION, {
      changeweight: checksess,
      id: id,
      new_weight: newWeight
    }, function(res){
      if(res === 'OK_' + id){
        location.reload();
      } else {
        alert(res);
      }
    }).fail(function(){ alert('Network error'); });
  };

  window.nv_change_province_status = function(id, checksess){
    $.post(ADMIN_ACTION, {
      changestatus: checksess,
      id: id
    }, function(res){
      if(res === 'OK'){
        // giữ nguyên trang, có thể toggle ngay nhưng reload an toàn
        location.reload();
      } else {
        alert(res);
      }
    }).fail(function(){ alert('Network error'); });
  };

  window.nv_delete_province = function(id, checksess){
    if(!confirm('Xoá tỉnh/thành phố này?')) return;
    $.post(ADMIN_ACTION, {
      delete: checksess,
      id: id
    }, function(res){
      if(res === 'OK'){
        location.reload();
      } else if(res.indexOf('HAS_CHILD_') === 0){
        alert('Không thể xoá: còn chi nhánh thuộc tỉnh/thành này.');
      } else {
        alert(res);
      }
    }).fail(function(){ alert('Network error'); });
  };
})();
</script>

<!-- END: main -->
