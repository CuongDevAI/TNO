Dashmix.helpersOnLoad(["js-flatpickr", "jq-datepicker"]);

Dashmix.onLoad(() =>
  class {
    static initValidation() {
      Dashmix.helpers("jq-validation"),
        jQuery(".form-add-user").validate({
          rules: {
            ma_sinh_vien: {
              required: !0,
              digits: true,
            },
            user_email: {
              required: !0,
              emailWithDot: !0,
            },
            user_name: {
              required: !0,
            },
            user_gender: {
              required: !0,
            },
            user_ngay_sinh: {
              required: !0,
            },
            user_nhom_quyen: {
              required: !0,
            },
            user_password: {
              required: !0,
              minlength: 5,
            },
          },
          messages: {
            ma_sinh_vien: {
              required: "Vui lòng nhập mã sinh viên của bạn",
              digits: "Mã sinh viên phải là các ký tự số",
            },
            user_email: {
              required: "Vui lòng cung cấp email của bạn",
              emailWithDot: "Phải nhập đúng định dạng email",
            },
            user_name: {
              required: "Cung cấp đầy đủ họ tên",
            },
            user_gender: {
              required: "Tích chọn 1 trong 2",
            },
            user_ngay_sinh: {
              required: "Vui lòng cho biết ngày sinh của bạn",
            },
            user_nhom_quyen: {
              required: "Vui lòng chọn nhóm quyền",
            },
            user_password: {
              required: "Nhập mật khẩu",
              minlength: "Mật khẩu phải có ít nhất 5 ký tự!",
            },
          },
        });
    }

    static init() {
      this.initValidation();
    }
  }.init()
);

const showData = function (users) {
  let html = "";
  users.forEach((user) => {
    html += `<tr>
                          <td class="text-center">
                              <strong>${user.id}</strong>
                          </td>
                          <td class="fs-sm d-flex align-items-center">
        <img class="img-avatar img-avatar48 me-3" src="./style/media/avatars/${
          user.avatar == null ? `student.jpg` : user.avatar
        }" alt="">
                              <div class="d-flex flex-column">
                                  <strong class="text-primary">${
                                    user.ho_ten
                                  }</strong>
                                  <span class="fw-normal fs-sm text-muted">${
                                    user.email
                                  }</span>
                              </div>
                          </td>
                          <td class="text-center">${
                            user.gioi_tinh == 1 ? "Nam" : "Nữ"
                          }</td>
                          <td class="text-center">${user.ten_nhom_quyen}</td>
                          <td class="text-center">${user.ngay_tham_gia}</td>
                          <td class="text-center">
                              <span class="fs-xs fw-semibold d-inline-block py-1 px-3 rounded-pill ${
                                user.trang_thai == 1
                                  ? "bg-success-light text-success"
                                  : "bg-danger-light text-danger"
                              } bg-success-light text-success">${
      user.trang_thai == 1 ? "Hoạt động" : "Khoá"
    }</span>
                          </td> 
                          <td class="text-center col-action">
                              <a data-role="nguoi_dung" data-action="update" class="btn btn-sm btn-alt-secondary user-edit" href="javascript:void(0)"
                              data-bs-toggle="tooltip" aria-label="Chỉnh sửa" data-bs-original-title="Chỉnh sửa" data-id="${
                                user.id
                              }">
                                  <i class="fa fa-fw fa-pencil"></i>
                              </a>
                              <a data-role="nguoi_dung" data-action="delete" class="btn btn-sm btn-alt-secondary user-delete" href="javascript:void(0)" data-bs-toggle="tooltip"
                                  aria-label="Xoá" data-bs-original-title="Xoá" data-id="${
                                    user.id
                                  }">
                                  <i class="fa-solid fa-trash"></i>
                              </a>
                          </td>
                      </tr>
      `;
  });

  $("#list-user").html(html);
  $('[data-bs-toggle="tooltip"]').tooltip();
};

$(document).ready(function () {
  $("#user_nhom_quyen").select2({
    dropdownParent: $("#modal-add-user"),
  });

  $.get(
    "./Role/getAll",
    function (data) {
      let html = `<option></option>`;
      data.forEach((item) => {
        html += `<option value="${item.ma_nhom_quyen}">${item.ten_nhom_quyen}</option>`;
      });
      $("#user_nhom_quyen").html(html);
    },
    "json"
  );

  $("[data-bs-target='#modal-add-user']").click(function (e) {
    e.preventDefault();
    clearInputFields();
    $(".add-user-element").show();
    $(".update-user-element").hide();
  });

  function checkUser(id, email) {
    let result = true;
    $.ajax({
      type: "post",
      url: "./User/checkUser",
      data: {
        ma_sinh_vien: id,
        email: email,
      },
      async: false,
      dataType: "json",
      success: function (response) {
        if (response.length !== 0) {
          Dashmix.helpers("jq-notify", {
            type: "danger",
            icon: "fa fa-times me-1",
            message: `Người dùng đã tồn tại!`,
          });
          result = false;
        }
      },
    });
    return result;
  }

  function checkUserUpdate(id, email) {
    let result = true;
    $.ajax({
      type: "post",
      url: "./User/checkUser",
      data: {
        ma_sinh_vien: id,
        email: email,
      },
      async: false,
      dataType: "json",
      success: function (response) {
        if (response.length != 1) {
          Dashmix.helpers("jq-notify", {
            type: "danger",
            icon: "fa fa-times me-1",
            message: `Người dùng đã tồn tại!`,
          });
          result = false;
        }
      },
    });
    return result;
  }

  $("#btn-add-user").on("click", function (e) {
    e.preventDefault();
    let ma_sinh_vien = $("#ma_sinh_vien").val();
    let email = $("#user_email").val();
    // Validate user
    if ($(".form-add-user").valid() && checkUser(ma_sinh_vien, email)) {
      $.ajax({
        type: "post",
        url: "./User/add",
        data: {
          ma_sinh_vien: $("#ma_sinh_vien").val(),
          ho_ten: $("#user_name").val(),
          gioi_tinh: $('input[name="user_gender"]:checked').val(),
          ngay_sinh: $("#user_ngay_sinh").val(),
          email: $("#user_email").val(),
          role: $("#user_nhom_quyen").val(),
          password: $("#user_password").val(),
          status: $("#user_status").prop("checked") ? 1 : 0,
        },
        success: function (response) {
          console.log(response.valid);
          Dashmix.helpers("jq-notify", {
            type: "success",
            icon: "fa fa-check me-1",
            message: `Thêm người dùng thành công!`,
          });
          $("#modal-add-user").modal("hide");
          mainPagePagination.getPagination(
            mainPagePagination.option,
            mainPagePagination.valuePage.curPage
          );
        },
      });
    } else {
      Dashmix.helpers("jq-notify", {
        type: "danger",
        icon: "fa fa-times me-1",
        message: `Thêm người dùng thất bại!`,
      });
    }
  });

  $(document).on("click", ".user-edit", function () {
    let id = $(this).data("id");
    $(".add-user-element").hide();
    $(".update-user-element").show();
    $("#btn-update-user").data("id", id);
    $.ajax({
      type: "post",
      url: "./User/getDetail",
      data: {
        id: id,
      },
      dataType: "json",
      success: function (response) {
        $("#ma_sinh_vien").val(response.id);
        $("#ma_sinh_vien").prop("disabled", true);
        $("#user_name").val(response.ho_ten),
          $(`input[name="user_gender"][value="${response.gioi_tinh}"]`).prop(
            "checked",
            true
          ),
          $("#user_ngay_sinh").val(response.ngay_sinh);
        $("#user_email").val(response.email);
        $("#user_nhom_quyen").val(response.ma_nhom_quyen).trigger("change");
        $("#user_status").prop("checked", response.trang_thai == 1);
        $("#modal-add-user").modal("show");
      },
    });
  });

  // cập nhật người dùng
  $("#btn-update-user").click(function (e) {
    e.preventDefault();
    let ma_sinh_vien = $("#ma_sinh_vien").val();
    let email = $("#user_email").val();

    if (checkUserUpdate(ma_sinh_vien, email)) {
      $.ajax({
        type: "post",
        url: "./User/update",
        data: {
          id: $(this).data("id"),
          ho_ten: $("#user_name").val(),
          gioi_tinh: $('input[name="user_gender"]:checked').val(),
          ngay_sinh: $("#user_ngay_sinh").val(),
          email: email,
          role: $("#user_nhom_quyen").val(),
          password: $("#user_password").val(),
          status: $("#user_status").prop("checked") ? 1 : 0,
        },
        success: function (response) {
          console.log(response); // Kiểm tra phản hồi
          if (response == 1) {
            // Nếu phản hồi là 1
            Dashmix.helpers("jq-notify", {
              type: "success",
              icon: "fa fa-check me-1",
              message: `Chỉnh sửa người dùng thành công!`,
            });
          } else {
            Dashmix.helpers("jq-notify", {
              type: "danger",
              icon: "fa fa-times me-1",
              message: `Chỉnh sửa người dùng thất bại!`,
            });
          }
          mainPagePagination.getPagination(
            mainPagePagination.option,
            mainPagePagination.valuePage.curPage
          );
          $("#modal-add-user").modal("hide");
        },
        error: function () {
          Dashmix.helpers("jq-notify", {
            type: "danger",
            icon: "fa fa-times me-1",
            message: `Có lỗi xảy ra! Vui lòng thử lại.`,
          });
        },
      });
    }
  });

  $(document).on("click", ".user-delete", function () {
    var trid = $(this).data("id");
    let e = Swal.mixin({
      buttonsStyling: !1,
      target: "#page-container",
      customClass: {
        confirmButton: "btn btn-success m-1",
        cancelButton: "btn btn-danger m-1",
        input: "form-control",
      },
    });
    e.fire({
      title: "Cảnh báo !!",
      text: "Bạn có chắc chắn muốn xoá người dùng này?",
      icon: "warning",
      showCancelButton: !0,
      customClass: {
        confirmButton: "btn btn-danger m-1",
        cancelButton: "btn btn-secondary m-1",
      },
      confirmButtonText: "Vâng, tôi chắc chắn!",
      html: !1,
      preConfirm: (e) =>
        new Promise((e) => {
          setTimeout(() => {
            e();
          }, 50);
        }),
    }).then((t) => {
      if (t.value == true) {
        $.ajax({
          type: "post",
          url: "./User/deleteData",
          data: {
            id: trid,
          },
          success: function (response) {
            e.fire("Đã xóa !!", "Xóa người dùng thành công!", "success");
            mainPagePagination.getPagination(
              mainPagePagination.option,
              mainPagePagination.valuePage.curPage
            );
          },
        });
      } else {
        e.fire("Cancel", "Hủy xóa người dùng này", "success");
      }
    });
  });

  $("#nhap-file").click(function (e) {
    e.preventDefault();
    let password = $("#ps_user_group").val();
    let file_tai_len = $("#file_tai_len").val();
    if (password == "" || file_tai_len == "") {
      Dashmix.helpers("jq-notify", {
        type: "danger",
        icon: "fa fa-times me-1",
        message: `Vui lòng điền đầy đủ thông tin!`,
      });
    } else {
      var file = $("#file_tai_len")[0].files[0];
      var formData = new FormData();
      formData.append("fileToUpload", file);
      $.ajax({
        type: "post",
        url: "./User/addExcel",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json",
        beforeSend: function () {
          Dashmix.layout("header_loader_on");
        },
        success: function (response) {
          console.log(response);
          addExcel(response, password);
        },
        complete: function () {
          Dashmix.layout("header_loader_off");
        },
      });
    }
  });

  function addExcel(data, password) {
    $.ajax({
      type: "post",
      url: "./User/addFileExcel",
      data: {
        listuser: JSON.stringify(data), // Chuyển đổi sang JSON
        password: password,
      },
      success: function (response) {
        const res = JSON.parse(response);
        mainPagePagination.getPagination(
          mainPagePagination.option,
          mainPagePagination.valuePage.curPage
        );
        $("#ps_user_group").val("");
        $("#file_tai_len").val("");
        $("#modal-add-user").modal("hide");

        // Hiển thị thông báo dựa trên phản hồi
        Dashmix.helpers("jq-notify", {
          type: res.valid ? "success" : "danger",
          icon: res.valid ? "fa fa-check me-1" : "fa fa-times me-1",
          message: res.message,
        });
      },
      error: function () {
        Dashmix.helpers("jq-notify", {
          type: "danger",
          icon: "fa fa-times me-1",
          message: `Có lỗi xảy ra khi thêm người dùng!`,
        });
      },
    });
  }

  $("#btn-and").click(function () {
    $("#btabs-static-home-tab").tab("show");
  });

  function clearInputFields() {
    $("#ma_sinh_vien").val("");
    $("#ma_sinh_vien").prop("disabled", false);
    $("#user_email").val("");
    $("#user_name").val("");
    $(`input[name="user_gender"]`).prop("checked", false);
    $("#user_ngay_sinh").val("");
    $("#user_nhom_quyen").val(1).trigger("change");
    $("#user_password").val("");
    $("#user_status").prop("checked", 1);
    $("#ps_user_group").val("");
  }

  $(".filtered-by-role").click(function (e) {
    e.preventDefault();
    $(".btn-filtered-by-role").text($(this).text());
    let roleID = +$(this).data("id");
    if (roleID === 0) {
      delete mainPagePagination.option.filter.role;
    } else {
      mainPagePagination.option.filter.role = roleID;
    }
    mainPagePagination.getPagination(
      mainPagePagination.option,
      mainPagePagination.valuePage.curPage
    );
  });
});

// Pagination
const mainPagePagination = new Pagination();
mainPagePagination.option.controller = "User";
mainPagePagination.option.model = "UserModel";
mainPagePagination.option.limit = 10;
mainPagePagination.option.filter = {};
mainPagePagination.getPagination(
  mainPagePagination.option,
  mainPagePagination.valuePage.curPage
);
