<!-- BEGIN: main -->
<div class="smartscheduler-wrap">
  <h2 class="title_smartscheduler">2. Chọn dịch vụ</h2>

  <!-- Salon đang chọn -->
  <section class="panel" style="margin-bottom:16px">
    <div class="step" id="picked-salon">
      <div class="step-title">Salon đã chọn</div>
      <div class="card" aria-label="Salon đã chọn">
        <div class="left" style="min-width:0">
          <div class="ic"><i class="fa fa-home" aria-hidden="true"></i></div>
          <div style="min-width:0">
            <div class="label" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{SALON.NAME}</div>
            <div class="sub"  style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{SALON.ADDRESS}</div>
          </div>
        </div>

        <a class="ghost" href="{LINK_STEP1}" aria-label="Đổi salon">
          <i class="fa fa-refresh" aria-hidden="true"></i> Đổi salon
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
              <div class="ic"><i class="fa fa-scissors" aria-hidden="true"></i></div>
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
        <div class="note">Salon này chưa cấu hình dịch vụ khả dụng.</div>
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
