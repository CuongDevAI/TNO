Dashmix.onLoad(() =>
  class {
    static initValidation() {
      Dashmix.helpers("jq-validation"),
        jQuery(".js-validation-signin").validate({
          rules: {
            "login-username": {
              required: !0,
              digits: true,
            },
            "login-password": {
              required: !0,
              minlength: 5,
            },
          },
          messages: {
            "login-username": {
              required: "Vui lòng nhập mã người dùng",
              digits: "Mã người dùng phải là số",
            },
            "login-password": {
              required: "Vui lòng nhập mã mật khẩu",
              minlength: "Mật khẩu phải lớn hơn 5 ký tự",
            },
          },
        });
    }
    static init() {
      this.initValidation();
    }
  }.init()
);

$(".js-validation-signin").submit(function (e) {
  e.preventDefault();
  if ($(".js-validation-signin").valid()) {
    $.ajax({
      type: "POST",
      url: "./auth/checkLogin",
      data: {
        ma_sinh_vien: $("#login-username").val(),
        password: $("#login-password").val(),
      },
      dataType: "json",
      success: function (response) {
        console.log(response); // Kiểm tra response trong console
        if (response.valid == "true") {
          // Thêm hiệu ứng welcomeOverlay
          setTimeout(function () {
            const overlay = document.getElementById("welcomeOverlay");
            if (overlay) {
              overlay.style.display = "flex";
              overlay.style.opacity = "1";

              setTimeout(function () {
                overlay.style.opacity = "0";
                setTimeout(function () {
                  window.location.href = "./dashboard";
                });
              }, 1900);
            } else {
              // Fallback nếu không có overlay
              window.location.href = "./dashboard";
            }
          }, 300);
        } else {
          // Giữ nguyên cách hiển thị lỗi như ban đầu
          Dashmix.helpers("jq-notify", {
            type: "danger",
            icon: "fa fa-times me-1",
            message: response.message || "Đăng nhập thất bại",
          });
        }
      },
      error: function (xhr, status, error) {
        // Xử lý lỗi kết nối
        Dashmix.helpers("jq-notify", {
          type: "danger",
          icon: "fa fa-times me-1",
          message: "Lỗi kết nối với máy chủ",
        });
      },
    });
  }
});
