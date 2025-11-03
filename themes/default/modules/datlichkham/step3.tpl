<!-- BEGIN: main -->
<div class="datlichkham-wrap">
  <h2 class="title_datlichkham">3. Chọn doctor</h2>

  <!-- Tóm tắt clinic_branch + dịch vụ -->
  <section class="panel" style="margin-bottom:16px">
    <div class="step" id="picked-context">
      <div class="step-title">Bạn đang đặt tại</div>
      <div class="card" aria-label="Clinic_branch đã chọn">
        <div class="left" style="min-width:0">
          <div class="ic"><i class="fa fa-hospital-o" aria-hidden="true"></i></div>
          <div style="min-width:0">
            <div class="label" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{CLINIC_BRANCH.NAME}</div>
            <div class="sub"  style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{CLINIC_BRANCH.ADDRESS}</div>
          </div>
        </div>

        <a class="ghost" href="{LINK_STEP1}" aria-label="Đổi clinic_branch">
          <i class="fa fa-refresh" aria-hidden="true"></i> Đổi
        </a>
      </div>

      <div class="card" aria-label="Dịch vụ đã chọn" style="margin-top:10px">
        <div class="left">
          <div class="ic"><i class="fa fa-paw" aria-hidden="true"></i></div>
          <div>
            <div class="label">{SERVICE.NAME}</div>
            <div class="sub">~ {SERVICE.DURATION} phút | {SERVICE.PRICE_F} đ</div>
          </div>
        </div>

        <a class="ghost" href="{LINK_STEP2}" aria-label="Đổi dịch vụ">
          <i class="fa fa-refresh" aria-hidden="true"></i> Đổi
        </a>
      </div>
    </div>
  </section>

  <!-- Doctors -->
  <section class="panel">
    <div class="step">
      <div class="step-title">Chọn 1 doctor</div>

      <form action="{FORM_SELF}" method="post" id="choose-doctor-form">
        <!-- BEGIN: doctor_loop -->
        <label class="item-card-link" title="Chọn doctor này" style="display:block;text-decoration:none;color:inherit">
          <input
            type="radio"
            name="doctor_id"
            value="{DOCTOR.id}"
            class="doctor-radio"
            style="position:absolute;opacity:0;width:0;height:0"
            aria-label="Chọn {DOCTOR.name}"
          />
          <div class="card">
            <div class="left">
              <div class="ic"><i class="fa fa-user" aria-hidden="true"></i></div>
              <div>
                <div class="label">{DOCTOR.name}</div>
                <div class="sub">Cấp bậc: {DOCTOR.skill_level} ({DOCTOR.skill_label})</div>
              </div>
            </div>
            <i class="fa fa-caret-right" aria-hidden="true"></i>
          </div>
        </label>
        <!-- END: doctor_loop -->

        <!-- BEGIN: empty -->
        <div class="note">Clinic_branch này hiện chưa có doctor khả dụng.</div>
        <!-- END: empty -->
      </form>
    </div>
  </section>
</div>

<script>
  (function () {
    var form = document.getElementById('choose-doctor-form');
    if (!form) return;
    form.addEventListener('change', function (e) {
      var t = e.target;
      if (t && t.matches('input.doctor-radio')) {
        form.submit(); // chọn xong là lưu session & quay về main
      }
    });
  })();
</script>
<!-- END: main -->
