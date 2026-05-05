<!-- Page Content -->
<div class="bg-image" style="background-image: url('./style/media/photos/bg-recover.png');">
    <div class="row g-0 justify-content-center bg-black-75">
        <div class="hero-static col-sm-8 col-md-6 col-xl-4 d-flex align-items-center p-2 px-sm-0">
            <!-- Reminder Block -->
            <div class="block block-transparent block-rounded w-100 mb-0 overflow-hidden">
                <div class="block-content block-content-full px-lg-5 px-xl-6 py-4 py-md-5 py-lg-6 bg-body-extra-light">
                    <!-- Header -->
                    <div class="mb-2 text-center">
                        <a class="link-fx fw-bold fs-1" href="#">
                            <span class="text-dark">TN </span><span class="text-primary">Online</span>
                        </a>
                        <p class="text-uppercase fw-bold fs-sm text-muted">Quên mật khẩu</p>
                    </div>
                    <!-- END Header -->

                    <!-- Reminder Form -->
                    <form class="js-validation-reminder">
                        <div class="mb-4">
                            <div class="input-group input-group-lg">
                                <input type="text" class="form-control" id="reminder-credential"
                                    name="reminder-credential" placeholder="Email của tài khoản ">
                                <span class="input-group-text">
                                    <i class="fa fa-user-circle"></i>
                                </span>
                            </div>
                        </div>
                        <div class="text-center mb-4 add-btn-otp">
                            <button id="btnRecover" class="btn btn-hero btn-primary">
                                <i class="fa fa-paper-plane opacity-50 me-1"></i>
                                Lấy lại mật khẩu
                            </button>
                        </div>
                    </form>
                    <input type="hidden" value="" id="email_recover">
                    <!-- END Reminder Form -->
                </div>
            </div>
            <!-- END Reminder Block -->
        </div>
    </div>
</div>
<!-- END Page Content -->

<!-- loading -->
<div id="loading-overlay">
    <img src="./style/media/photos/TNO_loading.gif" alt="Loading">
</div>

<script>
    window.addEventListener("load", function() {
        const loadingOverlay = document.getElementById("loading-overlay");
        // Hiển thị loading overlay
        loadingOverlay.style.display = "flex";

        // Sau ...s, bắt đầu mờ loading overlay
        setTimeout(function() {
            loadingOverlay.classList.add("hidden");

            // Sau khi mờ hoàn tất (0.8s), ẩn overlay và hiện giao diện chính
            setTimeout(function() {
                loadingOverlay.style.display = "none";
            }, 800);
        }, 1000);
    });
</script>