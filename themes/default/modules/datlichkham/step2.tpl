<!-- BEGIN: main -->
<div class="datlichkham-wrap">
  <h2 class="title_datlichkham">2. Chọn dịch vụ</h2>

  <!-- Phòng khám đang chọn -->
  <section class="panel" style="margin-bottom:16px">
    <div class="step" id="picked-clinic_branch">
      <div class="step-title">Phòng khám đã chọn</div>
      <div class="card" aria-label="Phòng khám đã chọn">
        <div class="left" style="min-width:0">
          <div class="ic"><i class="fa fa-hospital-o" aria-hidden="true"></i></div>
          <div style="min-width:0">
            <div class="label" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{CLINIC_BRANCH.NAME}</div>
            <div class="sub"  style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{CLINIC_BRANCH.ADDRESS}</div>
          </div>
        </div>

        <a class="ghost" href="{LINK_STEP1}" aria-label="Đổi phòng khám">
          <i class="fa fa-refresh" aria-hidden="true"></i> Đổi phòng khám
        </a>
      </div>
    </div>
  </section>

  <!-- Danh sách dịch vụ -->
  <section class="panel">
    <div class="step">
      <div class="step-title">Chọn 1 dịch vụ</div>

      <form action="{FORM_ACTION}" method="post" id="choose-service-form">
        <!-- BEGIN: service_loop -->
        <label class="item-card-link" title="Chọn dịch vụ này" style="display:block;text-decoration:none;color:inherit">
          <input
            type="radio"
            name="service_id"
            value="{SERVICE.id}"
            class="service-radio"
            style="position:absolute;opacity:0;width:0;height:0"
            aria-label="Chọn {SERVICE.name}"
          />
          <div class="card">
            <div class="left">
              <div class="ic"><i class="fa fa-paw" aria-hidden="true"></i></div>
              <div>
                <div class="label">{SERVICE.name}</div>
                <div class="sub">Thời lượng ~ {SERVICE.duration_min} phút</div>
              </div>
            </div>
            <div class="sub"><strong>{SERVICE.price_f}</strong> đ</div>
            <i class="fa fa-caret-right" aria-hidden="true"></i>
          </div>
        </label>
        <!-- END: service_loop -->

        <!-- BEGIN: empty -->
        <div class="note">Phòng khám này chưa cấu hình dịch vụ khả dụng.</div>
        <!-- END: empty -->
      </form>
    </div>
  </section>
</div>

<script>
  (function () {
    var form = document.getElementById('choose-service-form');
    if (!form) return;
    form.addEventListener('change', function (e) {
      var t = e.target;
      if (t && t.matches('input.service-radio')) {
        form.submit(); // chọn xong là submit ngay
      }
    });
  })();
</script>
<!-- END: main -->
