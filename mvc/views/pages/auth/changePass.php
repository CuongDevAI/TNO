<!-- changePass.php -->
<div class="bg-image" style="background-image: url('./style/media/photos/bg-recover.png');">
    <div class="row g-0 justify-content-center bg-black-75">
        <div class="hero-static col-sm-8 col-md-6 col-xl-4 d-flex align-items-center p-2 px-sm-0">
            <!-- Reminder Block -->
            <div class="block block-transparent block-rounded w-100 mb-0 overflow-hidden">
                <div class="block-content block-content-full px-lg-5 px-xl-6 py-4 py-md-5 py-lg-6 bg-body-extra-light">
                    <!-- Header -->
                    <div class="mb-2 text-center">
                        <div class="link-fx fw-bold fs-1">
                            <span class="text-dark">TN </span><span class="text-primary">Online</span>
                        </div>
                        <p class="text-uppercase fw-bold fs-sm text-dark">Cập nhật mật khẩu</p>
                        <p class="fw-bold fs-sm text-muted">Mật khẩu mới của bạn sẽ được lưu lại trên hệ thống</p>
                    </div>
                    <!-- END Header -->
                    <form id="changepass" action="" method="post">
                        <input type="hidden" name="email" value="<?php echo htmlspecialchars($_SESSION['checkMail']); ?>">
                        <div class="mb-4">
                            <label class="form-label" for="password">Mật khẩu mới</label>
                            <div class="input-group input-group-lg">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Nhập vào mật khẩu mới" autocomplete="new-password">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label" for="comfirm">Xác nhận mật khẩu mới</label>
                            <div class="input-group input-group-lg">
                                <input type="password" class="form-control" id="comfirm" name="comfirm" placeholder="Nhập vào mật khẩu mới" autocomplete="new-password">
                            </div>
                        </div>
                        <div class="text-center mb-4 add-btn-otp">
                            <button id="btnChange" class="btn btn-hero btn-primary">
                                <i class="fa-solid fa-right-to-bracket me-1"></i>
                                Cập nhật
                            </button>
                        </div>
                    </form>
                    <!-- END Reminder Form -->
                </div>
            </div>
            <!-- END Reminder Block -->
        </div>
    </div>
</div>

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