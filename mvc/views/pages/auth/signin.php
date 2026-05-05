<div id="signin-content" class="d-none">
    <div style="background-image: url('./style/media/photos/tno_sigin.png');">
        <div class="row g-0 bg-secondary bg-opacity-25">
            <div class="hero-static col-md-6 d-flex align-items-center bg-body-extra-light">
                <div class="p-3 w-100">
                    <div class="mb-3 text-center">
                        <a class="link-fx fw-bold fs-1" href="#">
                            <span class="text-dark">TN </span><span class="text-primary">Online</span>
                        </a>
                        <p class="text-uppercase fw-bold fs-sm text-muted">Đăng nhập</p>
                    </div>
                    <div class="row g-0 justify-content-center">
                        <div class="col-sm-8 col-xl-6">
                            <form class="js-validation-signin">
                                <div class="py-3">
                                    <div class="mb-4">
                                        <input type="text" class="form-control form-control-lg form-control-alt"
                                            id="login-username" name="login-username" placeholder="Mã sinh viên">
                                    </div>
                                    <div class="mb-4">
                                        <input type="password" class="form-control form-control-lg form-control-alt"
                                            id="login-password" name="login-password" placeholder="Mật khẩu">
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <button type="submit" class="btn w-100 btn-lg btn-hero btn-primary">
                                        <i class="fa fa-fw fa-sign-in-alt opacity-50 me-1"></i> Đăng nhập
                                    </button>
                                    <a class="btn btn-alt-secondary me-1 my-3 w-100" href="<?php echo $data["authUrl"] ?>">
                                        <img alt="Logo" src="./style/media/photos/logo_google.webp"
                                            style="height:15px;margin-right:20px">Đăng nhập với Google</a>
                                    <a class="btn btn-alt-secondary me-1 my-1 w-100"
                                        href="./auth/recover">
                                        <i class="fa-solid fa-user-lock opacity-50 me-1"></i> Quên mật khẩu
                                    </a>
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hero-static col-md-6 d-none d-md-flex align-items-md-center justify-content-md-center text-md-center">
                <div class="p-3">
                    <p class="display-4 fw-bold text-white mb-3 mt-5">
                        Welcome to TN Online
                    </p>
                    <p class="fs-lg fw-semibold text-white-75 mb-0">
                        Copyright &copy; <span data-toggle="year-copy"></span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- loading -->
<div id="loading-overlay">
    <img src="./style/media/photos/TNO_loading.gif" alt="Loading">
</div>

<!-- welcome -->
<div id="welcomeOverlay" class="hidden">
    <img src="./style/media/photos/TNO_welcome.gif" alt="Welcome">
</div>

<script>
    window.addEventListener("load", function() {
        const loadingOverlay = document.getElementById("loading-overlay");
        const signinContent = document.getElementById("signin-content");

        // Hiển thị loading overlay
        loadingOverlay.style.display = "flex";

        // Sau ...s, bắt đầu mờ loading overlay
        setTimeout(function() {
            loadingOverlay.classList.add("hidden");

            // Sau khi mờ hoàn tất (0.8s), ẩn overlay và hiện giao diện chính
            setTimeout(function() {
                loadingOverlay.style.display = "none";
                signinContent.classList.remove("d-none"); // Hiện giao diện chính
            }, 800);
        }, 1900);
    });
</script>