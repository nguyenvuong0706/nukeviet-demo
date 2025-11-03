<!-- BEGIN: main -->
<!-- BEGIN: notice_success -->
<p class="note" style="color:#16a34a">{NOTICE}</p>
<!-- END: notice_success -->

<!-- BEGIN: notice_error -->
<p class="note" style="color:#dc2626">{NOTICE}</p>
<!-- END: notice_error -->

<div class="smartscheduler-wrap">
    <h2 class="title_smartscheduler">Đặt lịch giữ chỗ</h2>

    <section class="panel" role="region" aria-label="Đặt lịch">
        <div>
            <div class="main-screen">

                <!-- STEP 1 -->
                <!-- BEGIN: step1_no_salon -->
                <div class="step active" id="step1">
                    <a href="{LINK.STEP1}">
                        <div class="step-title">1. Chọn salon</div>
                        <div class="card" aria-label="Xem tất cả salon">
                            <div class="left">
                                <div class="ic"><i class="fa fa-home" aria-hidden="true"></i></div>
                                <div>
                                    <div class="label">Xem tất cả salon</div>
                                </div>
                            </div>
                            <i class="fa fa-caret-right" aria-hidden="true"></i>
                        </div>
                    </a>
                </div>
                <!-- END: step1_no_salon -->

                <!-- BEGIN: step1_has_salon -->
                <div class="step active" id="step1">
                    <div class="step-title">1. Chọn salon</div>
                    <div class="card" aria-label="Salon đã chọn">
                        <div class="left" style="min-width:0">
                            <div class="ic"><i class="fa fa-home" aria-hidden="true"></i></div>
                            <div style="min-width:0">
                                <div class="label" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{SALON.name}</div>
                                <div class="sub"  style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{SALON.address}</div>
                            </div>
                        </div>
                        <a href="{LINK.CLEAR}" class="ghost" aria-label="Bỏ chọn salon">
                            <i class="fa fa-times" aria-hidden="true"></i> Bỏ chọn
                        </a>
                    </div>
                    <a href="{LINK.STEP1}" class="item-card-link" style="margin-top:8px;display:inline-block">
                        <span class="sub"><i class="fa fa-refresh" aria-hidden="true"></i> Đổi salon</span>
                    </a>
                </div>
                <!-- END: step1_has_salon -->

                <!-- STEP 2 -->
                <!-- Khi chưa chọn salon: bị khoá -->
                <!-- BEGIN: step2_locked -->
                <div class="step" id="step2">
                    <div class="step-title">2. Chọn dịch vụ</div>
                    <div class="card muted" aria-disabled="true">
                        <div class="left">
                            <div class="ic"><i class="fa fa-scissors" aria-hidden="true"></i></div>
                            <div><div class="label">Chọn salon trước</div></div>
                        </div>
                        <i class="fa fa-ban" aria-hidden="true"></i>
                    </div>
                </div>
                <!-- END: step2_locked -->

                <!-- Khi đã có salon: cho vào bước 2 (active UI) -->
                <!-- BEGIN: step2_ready -->
                <div class="step active" id="step2">
                    <a href="{LINK.STEP2}">
                        <div class="step-title">2. Chọn dịch vụ</div>
                        <div class="card">
                            <div class="left">
                                <div class="ic"><i class="fa fa-scissors" aria-hidden="true"></i></div>
                                <div><div class="label">Xem tất cả dịch vụ khả dụng</div></div>
                            </div>
                            <i class="fa fa-caret-right" aria-hidden="true"></i>
                        </div>
                    </a>
                </div>
                <!-- END: step2_ready -->

                <!-- Khi đã chọn dịch vụ: hiển thị tóm tắt -->
                <!-- BEGIN: step2_active -->
                <div class="step active" id="step2">
                    <div class="step-title">2. Chọn dịch vụ</div>
                    <div class="card">
                        <div class="left">
                            <div class="ic"><i class="fa fa-scissors" aria-hidden="true"></i></div>
                            <div>
                                <div class="label">{SERVICE.name}</div>
                                <div class="sub">~ {SERVICE.duration} phút • {SERVICE.price_f} đ</div>
                            </div>
                        </div>
                        <a href="{LINK.STEP2}" class="ghost" aria-label="Đổi dịch vụ">
                            <i class="fa fa-refresh" aria-hidden="true"></i> Đổi
                        </a>
                    </div>
                </div>
                <!-- END: step2_active -->

                <!-- STEP 3 -->
                <!-- Chưa có service: khoá -->
                <!-- BEGIN: step3_locked -->
                <div class="step" id="step3">
                    <div class="step-title">3. Chọn ngày, giờ &amp; stylist</div>
                    <div class="card muted" aria-disabled="true">
                        <div class="left">
                            <div class="ic"><i class="fa fa-calendar" aria-hidden="true"></i></div>
                            <div><div class="label">Chọn dịch vụ trước</div></div>
                        </div>
                        <i class="fa fa-ban" aria-hidden="true"></i>
                    </div>
                </div>
                <!-- END: step3_locked -->

                <!-- Có service: cho vào bước 3 (active UI) -->
                <!-- BEGIN: step3_ready -->
                <div class="step active" id="step3">
                    <a href="{LINK.STEP3}">
                        <div class="step-title">3. Chọn ngày, giờ &amp; stylist</div>
                        <div class="card">
                            <div class="left">
                                <div class="ic"><i class="fa fa-calendar" aria-hidden="true"></i></div>
                                <div><div class="label">Chọn lịch & stylist</div></div>
                            </div>
                            <span class="badge">Ngày thường</span>
                            <i class="fa fa-caret-right" aria-hidden="true"></i>
                        </div>
                    </a>
                </div>
                <!-- END: step3_ready -->

                <!-- Đã chọn stylist: tóm tắt -->
                <!-- BEGIN: step3_active -->
                <div class="step active" id="step3">
                    <div class="step-title">3. Chọn ngày, giờ &amp; stylist</div>
                    <div class="card">
                        <div class="left">
                            <div class="ic"><i class="fa fa-user" aria-hidden="true"></i></div>
                            <div>
                                <div class="label">{STYLIST.name}</div>
                                <div class="sub">Stylist đã chọn</div>
                            </div>
                        </div>
                        <a href="{LINK.STEP3}" class="ghost" aria-label="Đổi stylist">
                            <i class="fa fa-refresh" aria-hidden="true"></i> Đổi
                        </a>
                    </div>
                </div>
                <!-- END: step3_active -->

            </div>

            <!-- CTA -->
            <!-- BEGIN: cta_enabled -->
            <div class="button-affix">
                <a href="{LINK.BOOK}" class="btn-book" style="display:block;text-align:center">CHỐT GIỜ CẮT</a>
                <p class="note">Cắt xong trả tiền, huỷ lịch không sao</p>
            </div>
            <!-- END: cta_enabled -->

            <!-- BEGIN: cta_disabled -->
            <div class="button-affix">
                <button class="btn-book" type="button" disabled>CHỐT GIỜ CẮT</button>
                <p class="note">Cắt xong trả tiền, huỷ lịch không sao</p>
            </div>
            <!-- END: cta_disabled -->

        </div>
    </section>
</div>
<!-- END: main -->
