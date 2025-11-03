<!-- BEGIN: main -->
<!-- BEGIN: notice_success -->
<p class="note" style="color:#16a34a">{NOTICE}</p>
<!-- END: notice_success -->

<!-- BEGIN: notice_error -->
<p class="note" style="color:#dc2626">{NOTICE}</p>
<!-- END: notice_error -->

<div class="datlichkham-wrap">
    <h2 class="title_datlichkham">Đặt lịch phòng khám</h2>

    <section class="panel" role="region" aria-label="Đặt lịch khám cún cưng">
        <div>
            <div class="main-screen">
                <!-- STEP 1 -->
                <!-- BEGIN: step1_no_clinic_branch -->
                    <div class="step active" id="step1">
                        <a href="{LINK.STEP1}">
                            <div class="step-title">1. Chọn phòng khám</div>
                            <div class="card" aria-label="Xem tất cả phòng khám">
                                <div class="left">
                                    <div class="ic"><i class="fa fa-hospital-o" aria-hidden="true"></i></div>
                                    <div>
                                        <div class="label">Xem tất cả phòng khám</div>
                                    </div>
                                </div>
                                <i class="fa fa-caret-right" aria-hidden="true"></i>
                            </div>
                        </a>
                    </div>
                <!-- END: step1_no_clinic_branch -->

                <!-- BEGIN: step1_has_clinic_branch -->
                <div class="step active" id="step1">
                    <div class="step-title">1. Chọn phòng khám</div>
                    <div class="card" aria-label="Phòng khám đã chọn">
                        <div class="left" style="min-width:0">
                            <div class="ic"><i class="fa fa-hospital-o" aria-hidden="true"></i></div>
                            <div style="min-width:0">
                                <div class="label" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{clinic_branch.name}</div>
                                <div class="sub" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{clinic_branch.address}</div>
                            </div>
                        </div>
                        <a href="{LINK.CLEAR}" class="ghost" aria-label="Bỏ chọn phòng khám">
                            <i class="fa fa-times" aria-hidden="true"></i> Bỏ chọn
                        </a>
                    </div>
                    <a href="{LINK.STEP1}" class="item-card-link" style="margin-top:8px;display:inline-block">
                        <span class="sub"><i class="fa fa-refresh" aria-hidden="true"></i> Đổi phòng khám</span>
                    </a>
                </div>
                <!-- END: step1_has_clinic_branch -->


                <!-- STEP 2 -->
                <!-- Khi chưa chọn phòng khám: bị khoá -->
                <!-- BEGIN: step2_locked -->
                <div class="step" id="step2">
                    <div class="step-title">2. Chọn dịch vụ</div>
                    <div class="card muted" aria-disabled="true">
                        <div class="left">
                            <div class="ic"><i class="fa fa fa-paw" aria-hidden="true"></i></div>
                            <div><div class="label">Chọn phòng khám trước</div></div>
                        </div>
                        <i class="fa fa-ban" aria-hidden="true"></i>
                    </div>
                </div>
                <!-- END: step2_locked -->

                <!-- Khi đã có phòng khám: cho vào bước 2 (active UI) -->
                <!-- BEGIN: step2_ready -->
                <div class="step active" id="step2">
                    <a href="{LINK.STEP2}">
                        <div class="step-title">2. Chọn dịch vụ</div>
                        <div class="card">
                            <div class="left">
                                <div class="ic"><i class="fa fa-paw" aria-hidden="true"></i></div>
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
                            <div class="ic"><i class="fa fa-paw" aria-hidden="true"></i></div>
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
                    <div class="step-title">3. Chọn ngày, giờ &amp; bác sĩ</div>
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
                        <div class="step-title">3. Chọn ngày, giờ &amp; bác sĩ</div>
                        <div class="card">
                            <div class="left">
                                <div class="ic"><i class="fa fa-calendar" aria-hidden="true"></i></div>
                                <div><div class="label">Chọn lịch & doctor</div></div>
                            </div>
                            <span class="badge">Ngày thường</span>
                            <i class="fa fa-caret-right" aria-hidden="true"></i>
                        </div>
                    </a>
                </div>
                <!-- END: step3_ready -->

                <!-- Đã chọn doctor: tóm tắt -->
                <!-- BEGIN: step3_active -->
                <div class="step active" id="step3">
                    <div class="step-title">3. Chọn ngày, giờ &amp; bác sĩ</div>
                    <div class="card">
                        <div class="left">
                            <div class="ic"><i class="fa fa-user" aria-hidden="true"></i></div>
                            <div>
                                <div class="label">{doctor.name}</div>
                                <div class="sub">Bác sĩ đã chọn</div>
                            </div>
                        </div>
                        <a href="{LINK.STEP3}" class="ghost" aria-label="Đổi doctor">
                            <i class="fa fa-refresh" aria-hidden="true"></i> Đổi
                        </a>
                    </div>
                </div>
                <!-- END: step3_active -->

            </div>

            <!-- CTA -->
            <!-- BEGIN: cta_enabled -->
            <div class="button-affix">
                <a href="{LINK.BOOK}" class="btn-book" style="display:block;text-align:center">CHỐT LỊCH KHÁM</a>
                <p class="note">Khám xong trả tiền, huỷ lịch không sao</p>
            </div>
            <!-- END: cta_enabled -->

            <!-- BEGIN: cta_disabled -->
            <div class="button-affix">
                <button class="btn-book" type="button" disabled>CHỐT LỊCH KHÁM</button>
                <p class="note">Khám xong trả tiền, huỷ lịch không sao</p>
            </div>
            <!-- END: cta_disabled -->

        </div>
    </section>
</div>
<!-- END: main -->
