<!-- BEGIN: main -->
<div class="datlichkham-wrap ui-30shine">
  <!-- Header -->
  <header class="ss-header">
    <button type="button" class="ss-back" aria-label="Quay lại">
      <i class="fa-solid fa-arrow-left"></i>
    </button>
    <h2 class="ss-title">Chọn phòng khám</h2>
  </header>

  <!-- Search -->
  <div class="ss-search">
    <i class="fa-solid fa-magnifying-glass"></i>
    <input id="province-search" type="text" placeholder="Tìm kiếm phòng khám theo tỉnh, thành phố, quận" autocomplete="off"/>
  </div>

  <!-- Near me -->
  <div class="ss-nearby-wrap">
    <button type="button" class="ss-nearby" id="btn-nearby">
      <i class="fa-solid fa-clinic-dot"></i>
      <span>Tìm phòng khám gần anh</span>
    </button>
  </div>

  <!-- Provinces -->
  <section class="panel">
    <div class="iten-step active" id="step1">
      <div class="iten-step-title iten-step-title--bold">Các phòng khám có mặt trên các tỉnh thành:</div>

      <div class="ss-chip-grid" id="province-grid">
        <!-- BEGIN: province_loop -->
        <a class="ss-chip" href="{PROVINCE.link}" data-title="{PROVINCE.title}">{PROVINCE.title}</a>
        <!-- END: province_loop -->
      </div>
    </div>
  </section>

  <!-- clinics (hiện khi đã chọn tỉnh) -->
  <!-- BEGIN: clinic_block -->
  <section class="panel">
    <div class="iten-step" id="step1-clinics">
      <div class="iten-step-title">Phòng khám thuộc tỉnh đã chọn</div>

      <form action="{FORM_CHOOSE}" method="post" id="choose-clinic_branch-form">
        <!-- BEGIN: clinic_loop -->
        <label class="ss-clinic" title="Chọn chi nhánh này">
          <input
            type="radio"
            name="clinic_branch_id"
            value="{LOC.id}"
            class="clinic_branch-radio"
            style="position:absolute;opacity:0;width:0;height:0"
            aria-label="Chọn {LOC.name}"
          />
          <div class="ss-clinic-card">
            <div class="ss-clinic-left">
              <div class="ic"><i class="fa-solid fa-house"></i></div>
              <div>
                <div class="label">{LOC.name}</div>
                <div class="sub">{LOC.address}</div>
              </div>
            </div>
            <div class="sub">Giờ mở: {LOC.open_hour}h — {LOC.close_hour}h</div>
            <i class="fa-solid fa-caret-right"></i>
          </div>
        </label>
        <!-- END: clinic_loop -->

        <!-- BEGIN: empty -->
        <div class="note">Chưa có phòng khám nào ở tỉnh này.</div>
        <!-- END: empty -->
      </form>
    </div>
  </section>
  <!-- END: clinic_block -->
</div>

<style>
  :root{
    --ss-bg:#f3f4f6;
    --ss-card:#ffffff;
    --ss-text:#0f172a;
    --ss-sub:#475569;
    --ss-primary:#3b82f6;
    --ss-chip:#90a4c2; /* xanh xám như ảnh */
    --ss-chip-text:#ffffff;
    --ss-shadow:0 6px 20px rgba(0,0,0,.08);
    --ss-radius:14px;
  }
  .ui-30shine{max-width:840px;margin:0 auto;padding:16px 16px 32px;background:var(--ss-bg);min-height:100dvh;}
  .ss-header{display:flex;align-items:center;gap:8px;margin:4px 0 16px;}
  .ss-back{border:0;background:transparent;font-size:18px;line-height:1;cursor:pointer;padding:6px 8px;color:var(--ss-text);}
  .ss-title{flex:1;text-align:center;margin:0;font-weight:700;color:#214372;letter-spacing:.2px;}
  .ss-search{display:flex;align-items:center;gap:10px;background:#fff;border-radius:28px;padding:14px 16px;box-shadow:var(--ss-shadow);}
  .ss-search i{font-size:18px;color:#64748b}
  .ss-search input{border:0;outline:0;flex:1;font-size:16px;color:var(--ss-text);}
  .ss-nearby-wrap{display:flex;justify-content:center;margin:14px 0 18px;}
  .ss-nearby{display:flex;align-items:center;gap:8px;background:#fff;border:0;border-radius:22px;padding:10px 14px;box-shadow:var(--ss-shadow);cursor:pointer}
  .panel{background:var(--ss-card);border-radius:var(--ss-radius);padding:18px 16px;box-shadow:var(--ss-shadow);}
  .iten-step-title{color:var(--ss-sub);margin-bottom:14px}
  .iten-step-title--bold{font-weight:700;color:var(--ss-text)}
  .ss-chip-grid{display:flex;flex-wrap:wrap;gap:12px;}
  .ss-chip{background:var(--ss-chip);color:var(--ss-chip-text);padding:10px 14px;border-radius:10px;text-decoration:none;font-weight:600;display:inline-block;box-shadow:0 2px 0 rgba(0,0,0,.06);}
  .ss-chip:focus-visible{outline:3px solid rgba(59,130,246,.4)}
  /* clinic cards */
  .ss-clinic{display:block}
  .ss-clinic-card{display:flex;justify-content:space-between;align-items:center;gap:10px;background:#fff;border-radius:12px;padding:14px;margin:10px 0;border:1px solid #e5e7eb}
  .ss-clinic-left{display:flex;gap:12px;align-items:flex-start}
  .ss-clinic .ic{width:36px;height:36px;border-radius:8px;background:#f1f5f9;color:#334155;display:flex;align-items:center;justify-content:center}
  .ss-clinic .label{font-weight:700;color:var(--ss-text)}
  .ss-clinic .sub{font-size:13px;color:var(--ss-sub)}
  .note{margin-top:8px;color:var(--ss-sub)}
  /* Responsive */
  @media (min-width:768px){
    .ss-search{padding:16px 18px}
    .ss-chip{border-radius:12px}
  }
</style>

<script>
  (function () {
    // 1) Tự submit khi chọn chi nhánh
    var form = document.getElementById('choose-clinic_branch-form');
    if (form) {
      form.addEventListener('change', function (e) {
        var t = e.target;
        if (t && t.matches('input.clinic_branch-radio')) form.submit();
      });
    }

    // 2) Lọc tỉnh/thành theo ô tìm kiếm
    var search = document.getElementById('province-search');
    var grid = document.getElementById('province-grid');
    if (search && grid) {
      search.addEventListener('input', function () {
        var q = search.value.trim().toLowerCase();
        grid.querySelectorAll('.ss-chip').forEach(function (chip) {
          var txt = (chip.dataset.title || chip.textContent).toLowerCase();
          chip.style.display = txt.indexOf(q) > -1 ? '' : 'none';
        });
      });
    }

    // 3) Nút quay lại (tùy ý nối với router của bạn)
    var back = document.querySelector('.ss-back');
    if (back) back.addEventListener('click', function(){ history.back(); });

    // 4) “Tìm clinic_branch gần anh”: hook tuỳ backend
    var nearby = document.getElementById('btn-nearby');
    if (nearby) nearby.addEventListener('click', function(){
      // Gợi ý: chuyển hướng tới trang lọc gần đây, hoặc gọi API
      // clinic.href = '/clinic_branch/nearby'; 
      if (navigator.geoclinic) {
        navigator.geoclinic.getCurrentPosition(function(pos){
          // Ví dụ: thêm query lat/lng khi chuyển trang
          var lat = pos.coords.latitude, lng = pos.coords.longitude;
          window.clinic.href = '/clinic_branch/nearby?lat='+lat+'&lng='+lng;
        }, function(){ alert('Không lấy được vị trí. Bạn có thể bật định vị hoặc thử lại.'); });
      } else {
        alert('Trình duyệt không hỗ trợ định vị.');
      }
    });
  })();
</script>
<!-- END: main -->
