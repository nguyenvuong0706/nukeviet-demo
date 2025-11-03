<!-- BEGIN: main -->
<div class="smartscheduler-wrap ui-30shine">
  <!-- Header -->
  <header class="ss-header">
    <button type="button" class="ss-back" aria-label="Quay lại">
      <i class="fa-solid fa-arrow-left"></i>
    </button>
    <h2 class="ss-title">Chọn salon</h2>
  </header>

  <!-- Search -->
  <div class="ss-search">
    <i class="fa-solid fa-magnifying-glass"></i>
    <input id="province-search" type="text" placeholder="Tìm kiếm salon theo tỉnh, thành phố, quận" autocomplete="off"/>
  </div>

  <!-- Near me -->
  <div class="ss-nearby-wrap">
    <button type="button" class="ss-nearby" id="btn-nearby">
      <i class="fa-solid fa-location-dot"></i>
      <span>Tìm salon gần anh</span>
    </button>
  </div>

  <!-- Provinces -->
  <section class="panel">
    <div class="iten-step active" id="step1">
      <div class="iten-step-title iten-step-title--bold">30Shine có mặt trên các tỉnh thành:</div>

      <div class="ss-chip-grid" id="province-grid">
        <!-- BEGIN: province_loop -->
        <a class="ss-chip" href="{PROVINCE.link}" data-title="{PROVINCE.title}">{PROVINCE.title}</a>
        <!-- END: province_loop -->
      </div>
    </div>
  </section>

  <!-- Locations (hiện khi đã chọn tỉnh) -->
  <!-- BEGIN: location_block -->
  <section class="panel">
    <div class="iten-step" id="step1-locations">
      <div class="iten-step-title">Chi nhánh thuộc tỉnh đã chọn</div>

      <form action="{FORM_CHOOSE}" method="post" id="choose-salon-form">
        <!-- BEGIN: location_loop -->
        <label class="ss-location" title="Chọn chi nhánh này">
          <input
            type="radio"
            name="salon_id"
            value="{LOC.id}"
            class="salon-radio"
            style="position:absolute;opacity:0;width:0;height:0"
            aria-label="Chọn {LOC.name}"
          />
          <div class="ss-location-card">
            <div class="ss-location-left">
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
        <!-- END: location_loop -->

        <!-- BEGIN: empty -->
        <div class="note">Chưa có chi nhánh nào ở tỉnh này.</div>
        <!-- END: empty -->
      </form>
    </div>
  </section>
  <!-- END: location_block -->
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
  /* Location cards */
  .ss-location{display:block}
  .ss-location-card{display:flex;justify-content:space-between;align-items:center;gap:10px;background:#fff;border-radius:12px;padding:14px;margin:10px 0;border:1px solid #e5e7eb}
  .ss-location-left{display:flex;gap:12px;align-items:flex-start}
  .ss-location .ic{width:36px;height:36px;border-radius:8px;background:#f1f5f9;color:#334155;display:flex;align-items:center;justify-content:center}
  .ss-location .label{font-weight:700;color:var(--ss-text)}
  .ss-location .sub{font-size:13px;color:var(--ss-sub)}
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
    var form = document.getElementById('choose-salon-form');
    if (form) {
      form.addEventListener('change', function (e) {
        var t = e.target;
        if (t && t.matches('input.salon-radio')) form.submit();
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

    // 4) “Tìm salon gần anh”: hook tuỳ backend
    var nearby = document.getElementById('btn-nearby');
    if (nearby) nearby.addEventListener('click', function(){
      // Gợi ý: chuyển hướng tới trang lọc gần đây, hoặc gọi API
      // location.href = '/salon/nearby'; 
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(pos){
          // Ví dụ: thêm query lat/lng khi chuyển trang
          var lat = pos.coords.latitude, lng = pos.coords.longitude;
          window.location.href = '/salon/nearby?lat='+lat+'&lng='+lng;
        }, function(){ alert('Không lấy được vị trí. Bạn có thể bật định vị hoặc thử lại.'); });
      } else {
        alert('Trình duyệt không hỗ trợ định vị.');
      }
    });
  })();
</script>
<!-- END: main -->
