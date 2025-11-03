<!-- BEGIN: main -->
<div class="smartscheduler-wrap">
  <h2 class="title_smartscheduler">3. Chọn stylist</h2>

  <!-- Tóm tắt salon + dịch vụ -->
  <section class="panel" style="margin-bottom:16px">
    <div class="step" id="picked-context">
      <div class="step-title">Bạn đang đặt tại</div>
      <div class="card" aria-label="Salon đã chọn">
        <div class="left" style="min-width:0">
          <div class="ic"><i class="fa fa-home" aria-hidden="true"></i></div>
          <div style="min-width:0">
            <div class="label" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{SALON.NAME}</div>
            <div class="sub"  style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{SALON.ADDRESS}</div>
          </div>
        </div>

        <a class="ghost" href="{LINK_STEP1}" aria-label="Đổi salon">
          <i class="fa fa-refresh" aria-hidden="true"></i> Đổi
        </a>
      </div>

      <div class="card" aria-label="Dịch vụ đã chọn" style="margin-top:10px">
        <div class="left">
          <div class="ic"><i class="fa fa-scissors" aria-hidden="true"></i></div>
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

  <!-- Stylists -->
  <section class="panel">
    <div class="step">
      <div class="step-title">Chọn 1 stylist</div>

      <form action="{FORM_SELF}" method="post" id="choose-stylist-form">
        <!-- BEGIN: stylist_loop -->
        <label class="item-card-link" title="Chọn stylist này" style="display:block;text-decoration:none;color:inherit">
          <input
            type="radio"
            name="stylist_id"
            value="{STYLIST.id}"
            class="stylist-radio"
            style="position:absolute;opacity:0;width:0;height:0"
            aria-label="Chọn {STYLIST.name}"
          />
          <div class="card">
            <div class="left">
              <div class="ic"><i class="fa fa-user" aria-hidden="true"></i></div>
              <div>
                <div class="label">{STYLIST.name}</div>
                <div class="sub">Cấp bậc: {STYLIST.skill_level} ({STYLIST.skill_label})</div>
              </div>
            </div>
            <i class="fa fa-caret-right" aria-hidden="true"></i>
          </div>
        </label>
        <!-- END: stylist_loop -->

        <!-- BEGIN: empty -->
        <div class="note">Salon này hiện chưa có stylist khả dụng.</div>
        <!-- END: empty -->
      </form>
    </div>
  </section>
</div>

<script>
  (function () {
    var form = document.getElementById('choose-stylist-form');
    if (!form) return;
    form.addEventListener('change', function (e) {
      var t = e.target;
      if (t && t.matches('input.stylist-radio')) {
        form.submit(); // chọn xong là lưu session & quay về main
      }
    });
  })();
</script>
<!-- END: main -->
