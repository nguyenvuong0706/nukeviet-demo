<!-- BEGIN: main -->
<div id="stylistlist" class="form-inline well">
  <div class="form-group"><strong>{LANG.keywords}</strong></div>
  <div class="form-group"><input class="form-control" type="text" value="{Q}" name="q" maxlength="255" /></div>
  <select class="form-control" name="loc">
    <option value="0">{LANG.all} {LANG.branch_lower}</option>
    <!-- BEGIN: floc --><option value="{FLOC.id}"{FLOC.selected}>{FLOC.name}</option><!-- END: floc -->
  </select>
  <select class="form-control" name="active">
    <option value="">{LANG.status}</option>
    <option value="1"{ACTIVE==1?' selected="selected"':''}>{LANG.status_active}</option>
    <option value="0"{ACTIVE==0?' selected="selected"':''}>{LANG.status_inactive}</option>
  </select>
  <input class="btn btn-primary" name="ok2" type="button" value="{LANG.search}" />
</div>

<!-- Hành động hàng loạt -->
<div class="form-inline" style="margin-bottom:8px;">
  <button type="button" class="btn btn-default btn-sm" id="btn-select-all"><i class="fa fa-check-square-o"></i> {LANG.ui_select_all}</button>
  <button type="button" class="btn btn-default btn-sm" id="btn-unselect-all"><i class="fa fa-square-o"></i> {LANG.ui_unselect_all}</button>
  <button type="button" class="btn btn-danger btn-sm" id="btn-delete-selected" data-check="{BULK_CHECKSS}">
    <i class="fa fa-trash"></i> {LANG.ui_delete_selected}
  </button>
</div>

<div id="pageContent">
  <table class="table table-striped table-bordered table-hover">
    <thead>
      <tr>
        <th class="w40 text-center"><input type="checkbox" id="chk-all"></th>
        <th class="w60">ID</th>
        <th>{LANG.name}</th>
        <th>{LANG.branch}</th>
        <th class="w100 text-center">Level</th>
        <th class="w120 text-center">{LANG.status}</th>
        <th class="w100 text-center text-nowrap" >{LANG.function}</th>
      </tr>
    </thead>
    <tbody>
      <!-- BEGIN: loop -->
      <tr>
        <td class="text-center"><input type="checkbox" class="sty-select" value="{DATA.id}"></td>
        <td>{DATA.id}</td>
        <td>{DATA.name}</td>
        <td>{DATA.location_name}</td>
        <td class="text-center">{DATA.skill_level}</td>
        <td class="text-center">
          <a href="javascript:void(0);" onclick="nv_toggle_stylist('{DATA.id}', '{NV_CHECK_SESSION}');" title="{LANG.status}">
            {DATA.icon} {DATA.active_text}
          </a>
        </td>
        <td class="text-center text-nowrap">
          <a class="btn btn-sm btn-default" href="{MODULE_URL}&action=edit&id={DATA.id}"><i class="fa fa-edit"></i> {LANG.edit}</a>
          <a class="btn btn-sm btn-danger" href="javascript:void(0);" onclick="nv_delete_stylist('{DATA.id}', '{NV_CHECK_SESSION}');">
            <i class="fa fa-trash"></i> {LANG.delete}
          </a>
        </td>
      </tr>
      <!-- END: loop -->
    </tbody>
  </table>
  <div id="nv_generate_page" class="text-center">{NV_GENERATE_PAGE}</div>
</div>

<script>
$(function(){
  // Điều hướng filter
  $("input[name=ok2]").on('click', function(){
    var p=[], q=$("input[name=q]").val(), l=$("select[name=loc]").val(), ac=$("select[name=active]").val();
    if(q) p.push('q='+encodeURIComponent(q));
    if(l>0) p.push('loc='+l);
    if(ac!=='') p.push('active='+ac);
    window.location.href = "{MODULE_URL}" + (p.length?'&'+p.join('&'):''); return false;
  });

  // Bulk select
  var $chkAll = $('#chk-all');
  $('#btn-select-all').on('click', function(){ $('.sty-select').prop('checked', true); $chkAll.prop('checked', true); });
  $('#btn-unselect-all').on('click', function(){ $('.sty-select').prop('checked', false); $chkAll.prop('checked', false); });
  $chkAll.on('change', function(){ $('.sty-select').prop('checked', this.checked); });
  $(document).on('change', '.sty-select', function(){ if(!this.checked) $chkAll.prop('checked', false); });

  // Bulk delete (giữ)
  $('#btn-delete-selected').on('click', function(){
    var ids = $('.sty-select:checked').map(function(){ return $(this).val(); }).get();
    if(ids.length===0){ alert('{LANG.ui_none_selected}'); return; }
    var msg = '{LANG.ui_confirm_delete_bulk}'.replace('%d', ids.length);
    if(!confirm(msg)) return;

    $.post("{MODULE_URL}", { bulk: 1, checkss: $(this).data('check'), ids: ids.join(',') }, function(resp){
      try{
        var data = (typeof resp==='string') ? JSON.parse(resp) : resp;
        if(data.ok){
          var msg=[];
          if(data.deleted && data.deleted.length) msg.push('{LANG.delete}: ' + data.deleted.length);
          if(data.blocked && data.blocked.length) msg.push('{LANG.stylist_has_appointments} (IDs: ' + data.blocked.join(', ') + ')');
          if(data.notfound && data.notfound.length) msg.push('{LANG.notfound}: ' + data.notfound.join(', '));
          alert(msg.join('\n') || '{LANG.done}');
          location.reload();
        } else {
          alert('Error: ' + (data.msg || 'Unknown'));
        }
      }catch(e){ alert('Unexpected: ' + resp); }
    }).fail(function(){ alert('Network error'); });
  });
});

// Kiểu locations: toggle + delete với NV_CHECK_SESSION
(function(){
  var ADMIN_ACTION = "{MODULE_URL}";
  window.nv_toggle_stylist = function(id, checksess){
    $.post(ADMIN_ACTION, { toggle: checksess, id: id }, function(res){
      if(typeof res === 'string' && res.indexOf('|') > -1){
        var parts = res.split('|');
        var html = parts.slice(1).join('|');
        var $a = $('a[onclick^="nv_toggle_stylist(\\''+id+'\\'"]').first();
        if($a.length) $a.html(html);
      } else { alert(res); }
    }).fail(function(){ alert('Network error'); });
  };

  window.nv_delete_stylist = function(id, checksess){
    if(!confirm('{LANG.ui_confirm_delete_one}')) return;
    $.post(ADMIN_ACTION, { delete: checksess, id: id }, function(res){
      if(res === 'OK'){
        location.reload();
      } else if(res.indexOf('HAS_APPOINTMENT_') === 0){
        alert('{LANG.stylist_has_appointments}');
      } else {
        alert(res);
      }
    }).fail(function(){ alert('Network error'); });
  };
})();
</script>
<!-- END: main -->

<!-- BEGIN: add -->
<h3 class="myh3">{INFO_TITLE}</h3>
<!-- BEGIN: error --><div class="alert alert-danger">{ERROR_INFO}</div><!-- END: error -->
<form class="form-inline" id="addStylist" method="post" action="{FORM_ACTION}">
  <table class="table table-striped table-bordered table-hover">
    <tbody>
      <tr>
        <td style="width:220px">{LANG.branch} <span style="color:red">*</span></td>
        <td>
          <select class="form-control" name="location_id">
            <!-- BEGIN: loc --><option value="{LOC.id}"{LOC.selected}>{LOC.name}</option><!-- END: loc -->
          </select>
        </td>
      </tr>
      <tr>
        <td>{LANG.name} <span style="color:red">*</span></td>
        <td><input class="form-control" type="text" name="name" value="{POST.name}" style="width:400px" maxlength="120" required /></td>
      </tr>
      <tr>
        <td>Level</td>
        <td>
          <select class="form-control" name="skill_level">
            <!-- BEGIN: level --><option value="{LV.key}"{LV.selected}>{LV.text}</option><!-- END: level -->
          </select>
        </td>
      </tr>
      <tr>
        <td>{LANG.status}</td>
        <td>
          <label><input type="checkbox" name="is_active" value="1" {POST_IS_ACTIVE}/> {LANG.status_active}</label>
        </td>
      </tr>
      <tr>
        <td colspan="2" class="text-center">
          <input type="hidden" name="id" value="{POST.id}" />
          <input type="hidden" name="submit" value="1" />
          <input class="btn btn-primary" type="submit" value="{LANG.save}" />
        </td>
      </tr>
    </tbody>
  </table>
</form>
<!-- END: add -->
