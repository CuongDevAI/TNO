Dashmix.helpersOnLoad(["js-flatpickr", "jq-datepicker"]);

Dashmix.onLoad(() =>
  class {
    static initValidation() {
      Dashmix.helpers("jq-validation"),
        jQuery("#addSvThuCong").validate({
          rules: {
            ma_sinh_vien: {
              required: !0,
              digits: true,
              minlength: 10,
            },
            ho_ten: {
              required: !0,
            },
            mat_khau: {
              required: !0,
              minlength: 6,
            },
          },
          messages: {
            ma_sinh_vien: {
              required: "Vui lòng nhập mã sinh viên của bạn",
              digits: "Mã sinh viên phải là các ký tự số",
              minlength: "Mã số sinh viên ít nhất 10 ký tự",
            },
            ho_ten: {
              required: "Vui lòng cung cấp đầy đủ họ tên",
            },
            mat_khau: {
              required: "Vui lòng nhập mật khẩu",
              minlength: "Mật khẩu phải có ít nhất 6 ký tự!",
            },
          },
        });
    }

    static init() {
      this.initValidation();
    }
  }.init()
);

$(".btn-copy-code").click(function (e) {
  e.preventDefault();
  var text = $("#show-ma-moi").text();
  navigator.clipboard.writeText(text).then(
    function () {
      Dashmix.helpers("jq-notify", {
        type: "success",
        icon: "fa fa-check me-1",
        message: `Đã sao chép mã mời !`,
      });
    },
    function () {
      Dashmix.helpers("jq-notify", {
        type: "danger",
        icon: "fa-solid fa-check me-1",
        message: `Sao chép mã thất bại ! !`,
      });
    }
  );
});

const ma_nhom_hp = $(".content").data("id");
const showData = function (students) {
  let html = "";
  let index = 1;
  let offset = (this.valuePage.curPage - 1) * this.option.limit;
  if (students.length == 0) {
    html += `
    <tr><td class="text-center fs-sm" colspan="7">
                    <img style="width:180px" src="./style/media/photos/empty_data.png" alt=""/>
                    <p class="text-center mt-3">Chưa có sinh viên nào</p>
                    </td>
                    </tr>
    `;
  } else {
    students.forEach((student) => {
      html += `
          <tr>
              <td class="text-center">${offset + index++}</td>
              <td class="fs-sm d-flex align-items-center">
                      <img class="img-avatar img-avatar48 me-3" src="./style/media/avatars/${
                        student.avatar == null ? `student.jpg` : student.avatar
                      }"
                          alt="">
                      <div class="d-flex flex-column">
                          <a class="fw-semibold" href="javascript:void(0)">${
                            student.ho_ten
                          }</a>
                          <span class="fw-normal fs-sm text-muted">${
                            student.email
                          }</span>
                      </div>
                  </td>
              <td class="text-center">${student.id}</td>
                  <td class="text-center fs-sm">${
                    student.gioi_tinh == 1 ? "Nam" : "Nữ"
                  }</td>
                  <td class="text-center fs-sm">${student.ngay_sinh}</td>
                  <td class="text-center">
                      <div class="btn-group">
                          <button type="button" class="btn btn-sm btn-alt-secondary kick-user"
                              data-bs-toggle="Delete" title="Xóa" data-id="${
                                student.id
                              }">
                              <i class="fa-solid fa-trash"></i>
                          </button>
                      </div>
                  </td>
              </tr>
          `;
    });
  }
  $("#list-student").html(html);
  $('[data-bs-toggle="tooltip"]').tooltip();
};

$(document).ready(function () {
  $(document).on("click", ".kick-user", function () {
    var ma_sinh_vien = $(this).data("id");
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
      title: "Cảnh báo !",
      text: "Bạn chắc chắn muốn xóa sinh viên này ra khỏi nhóm?",
      icon: "warning",
      showCancelButton: !0,
      customClass: {
        confirmButton: "btn btn-danger m-1",
        cancelButton: "btn btn-secondary m-1",
      },
      confirmButtonText: "Có, tôi chắc chắn!",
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
          url: "./SubjectGroup/kickUser",
          data: {
            ma_nhom_hp: ma_nhom_hp,
            ma_nguoi_dung: ma_sinh_vien,
          },
          success: function (response) {
            getGroupSize(ma_nhom_hp);
            mainPagePagination.getPagination(
              mainPagePagination.option,
              mainPagePagination.valuePage.curPage
            );
            e.fire("Đã xóa!", "Xóa sinh viên thành công!", "success");
          },
        });
      }
    });
  });

  function loadList() {
    $.ajax({
      type: "post",
      url: "./SubjectGroup/getSvList",
      data: {
        ma_nhom_hp: ma_nhom_hp,
      },
      dataType: "json",
      success: function (response) {
        showData(response);
      },
    });
  }

  function showDataTest(tests) {
    let html = ``;
    if (tests.length != 0) {
      tests.forEach((test) => {
        html += `<div class="block block-rounded block-fx-pop mb-2">
                <div class="block-content block-content-full border-start border-3 border-primary">
                    <div class="d-md-flex justify-content-md-between align-items-md-center">
                        <div class="p-1 p-md-2">
                            <h3 class="h4 fw-bold mb-3">
                                <a href="./Test/detail/${test.ma_de_thi}" class="text-dark link-fx">${test.ten_de_thi}</a>
                            </h3>
                            <p class="fs-sm text-muted mb-0">
                                <i class="fa fa-clock me-1"></i> Diễn ra từ <span>${test.thoi_gian_bat_dau}</span> đến <span>${test.thoi_gian_ket_thuc}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>`;
      });
    } else {
      html += `<p class="text-center">Chưa có kì thi nào</p>`;
    }
    $(".list-test").html(html);
  }

  function loadDataAnnounce(ma_nhom_hp) {
    $.ajax({
      type: "post",
      url: "./Notification/getAnnounce",
      data: {
        ma_nhom_hp: ma_nhom_hp,
      },
      dataType: "json",
      success: function (response) {
        showAnnouncement(response);
      },
    });
  }

  function showAnnouncement(announces) {
    let html = "";
    if (announces.length != 0) {
      announces.forEach((announce) => {
        html += `
            <li>
            <a class="d-flex text-dark py-2" href="./Notification/update/${
              announce.ma_tb
            }">
                <div class="flex-shrink-0 mx-3">
                    <img class="img-avatar img-avatar48" src="./style/media/avatars/${
                      announce.avatar == null ? "student.jpg" : announce.avatar
                    }" alt="">
                </div>
                <div class="flex-grow-1 fs-sm pe-2">
                    <div class="fw-6 text text-primary fw-semibold">${
                      announce.ho_ten
                    } (${formatDate(announce.thoi_gian_tao)})</div>
                    <div class="fw-semibold mt-1">${announce.noi_dung_tb}</div>
                </div>
            </a>
        </li>
            `;
      });
    } else {
      html += `<p class="text-center">Chưa có thông báo nào</p>`;
    }
    $(".list-announce").html(html);
  }

  function loadDataTest(ma_nhom_hp) {
    $.ajax({
      type: "post",
      url: "./Test/getTestGroup",
      data: {
        ma_nhom_hp: ma_nhom_hp,
      },
      dataType: "json",
      success: function (response) {
        showDataTest(response);
      },
    });
  }

  $("[data-bs-target='#offcanvasSetting']").click(function (e) {
    e.preventDefault();
    loadDataTest(ma_nhom_hp);
    loadDataAnnounce(ma_nhom_hp);
  });

  showInvitedCode();

  function showInvitedCode() {
    $.ajax({
      type: "post",
      url: "./SubjectGroup/getInvitedCode",
      data: {
        ma_nhom_hp: ma_nhom_hp,
      },
      success: function (response) {
        $("#show-ma-moi").text(response);
      },
    });
  }

  $(".btn-reset-invited-code").click(function (e) {
    e.preventDefault();
    $.ajax({
      type: "post",
      url: "./SubjectGroup/updateInvitedCode",
      data: {
        ma_nhom_hp: ma_nhom_hp,
      },
      success: function (response) {
        showInvitedCode();
      },
    });
  });

  $("#ma_sinh_vien").on("change", function () {
    checkAcc($("#ma_sinh_vien").val());
  });

  $(".btn-add-sv-group").hide();
  function checkAcc(ma_sinh_vien) {
    $.ajax({
      type: "post",
      url: "./SubjectGroup/checkAcc",
      data: {
        ma_sinh_vien: ma_sinh_vien,
        ma_nhom_hp: ma_nhom_hp,
      },
      success: function (response) {
        let check = response;
        if (check == 0) {
          Dashmix.helpers("jq-notify", {
            type: "danger",
            icon: "fa-solid fa-info me-1",
            message: `Sinh viên đã có trong nhóm!`,
          });
          $(".btn-add-sv-group").hide();
          $(".btn-add-sv").hide();
          $("#collapseAddSv").collapse("hide");
        } else if (check == -1) {
          $(".btn-add-sv-group").show();
          $(".btn-add-sv").hide();
          $("#collapseAddSv").collapse("hide");
        } else if (check == 1) {
          $(".btn-add-sv").show();
          $(".btn-add-sv-group").hide();
          $("#collapseAddSv").collapse("show");
        }
      },
    });
  }

  $(".btn-add-sv-group").click(function (e) {
    e.preventDefault();
    $.ajax({
      type: "post",
      url: "./SubjectGroup/addSvGroup",
      data: {
        ma_nhom_hp: ma_nhom_hp,
        ma_sinh_vien: $("#ma_sinh_vien").val(),
      },
      success: function (response) {
        if (response) {
          getGroupSize(ma_nhom_hp);
          mainPagePagination.getPagination(
            mainPagePagination.option,
            mainPagePagination.valuePage.curPage
          );
          $("#modal-add-user").modal("hide");
          Dashmix.helpers("jq-notify", {
            type: "success",
            icon: "fa-solid fa-check me-1",
            message: `Thêm mới sinh viên thành công!`,
          });
        }
      },
    });
  });

  $(".btn-add-sv").click(function (e) {
    e.preventDefault();
    if ($("#addSvThuCong").valid()) {
      $.ajax({
        type: "post",
        url: "./SubjectGroup/addSV",
        data: {
          ma_nhom_hp: ma_nhom_hp,
          ma_sinh_vien: $("#ma_sinh_vien").val(),
          ho_ten: $("#ho_ten").val(),
          password: $("#mat_khau").val(),
        },
        success: function (response) {
          if (response) {
            $("#modal-add-user").modal("hide");
            Dashmix.helpers("jq-notify", {
              type: "success",
              icon: "fa-solid fa-check me-1",
              message: `Thêm mới sinh viên thành công!`,
            });
            getGroupSize(ma_nhom_hp);
            mainPagePagination.getPagination(
              mainPagePagination.option,
              mainPagePagination.valuePage.curPage
            );
          }
        },
      });
    }
  });

  $("#exportStudents").click(function () {
    $.ajax({
      type: "post",
      url: "./SubjectGroup/exportExcelStudentS",
      data: {
        ma_nhom_hp: ma_nhom_hp,
      },
      dataType: "json",
      success: function (response) {
        var $a = $("<a>");
        $a.attr("href", response.file);
        $("body").append($a);
        $a.attr("download", "Danh sách sinh viên");
        $a[0].click();
        $a.remove();
      },
    });
  });

  $("#exportScores").click(function () {
    $.ajax({
      type: "post",
      url: "./Test/getMarkOfAllTest",
      data: {
        ma_nhom_hp: ma_nhom_hp,
      },
      dataType: "json",
      success: function (response) {
        var $a = $("<a>");
        $a.attr("href", response.file);
        $("body").append($a);
        $a.attr("download", "Danh sách điểm của sinh viên.xls");
        $a[0].click();
        $a.remove();
      },
    });
  });

  // add excell
  $(document).ready(function () {
    // Xử lý sự kiện click nút "Thêm vào hệ thống"
    $("#nhap-file").on("click", function (e) {
      e.preventDefault();

      // Kiểm tra form hợp lệ
      if ($("#form-upload").valid()) {
        let formData = new FormData($("#form-upload")[0]);
        // Thêm ma_nhom_hp vào FormData
        formData.append("ma_nhom_hp", ma_nhom_hp);

        $.ajax({
          url: "./SubjectGroup/addExcel",
          type: "POST",
          data: formData,
          contentType: false,
          processData: false,
          dataType: "json",
          beforeSend: function () {
            // Hiển thị loading indicator
            Swal.fire({
              title: "Đang xử lý...",
              didOpen: false,
              showConfirmButton: false,
              allowOutsideClick: false,
            });
          },
          success: function (response) {
            Swal.close();
            if (response.success) {
              Dashmix.helpers("jq-notify", {
                type: "success",
                icon: "fa fa-check me-1",
                message: response.message,
              });
              // Cập nhật danh sách sinh viên và sĩ số
              getGroupSize(ma_nhom_hp);
              mainPagePagination.getPagination(
                mainPagePagination.option,
                mainPagePagination.valuePage.curPage
              );
            } else {
              Dashmix.helpers("jq-notify", {
                type: "danger",
                icon: "fa fa-times me-1",
                message: response.error || "Thêm sinh viên thất bại!",
              });
              if (response.errors && response.errors.length) {
                console.error("Lỗi chi tiết:", response.errors);
              }
            }
          },
          error: function (xhr) {
            Swal.close();
            Dashmix.helpers("jq-notify", {
              type: "danger",
              icon: "fa fa-times me-1",
              message: "Lỗi server: " + xhr.statusText,
            });
            console.error("AJAX Error:", xhr.responseText);
          },
        });
      }
    });

    // Thêm validation cho form
    $("#form-upload").validate({
      rules: {
        user_password: {
          required: true,
          minlength: 6,
        },
      },
      messages: {
        user_password: {
          required: "Vui lòng nhập mật khẩu",
          minlength: "Mật khẩu phải có ít nhất 6 ký tự",
        },
        fileToUpload: {
          required: "Vui lòng chọn file Excel",
          extension: "File phải có định dạng .xlsx, .xls hoặc .csv",
        },
      },
    });
  });

  function getGroupSize(id) {
    $.ajax({
      type: "post",
      url: "./SubjectGroup/getGroupSize",
      data: {
        ma_nhom_hp: id,
      },
      success: function (response) {
        $(".number-participants").html(+response);
      },
      error: function (err) {
        console.error(err.responseText);
      },
    });
  }

  getGroupSize(ma_nhom_hp);

  function resetSortIcons() {
    document.querySelectorAll(".col-sort").forEach((column) => {
      column.dataset.sortOrder = "default";
    });
  }

  $(".table-col-title").click(function (e) {
    if (!e.target.classList.contains("col-sort")) {
      return;
    }
    const column = e.target.dataset.sortColumn;
    const prevSortOrder = e.target.dataset.sortOrder;
    let currentSortOrder = "";
    switch (prevSortOrder) {
      case "default":
        currentSortOrder = "asc";
        break;
      case "asc":
        currentSortOrder = "desc";
        break;
      case "desc":
        currentSortOrder = "default";
        break;
    }

    if (currentSortOrder === "default") {
      mainPagePagination.option.custom = {};
    } else {
      mainPagePagination.option.custom.function = "sort";
      mainPagePagination.option.custom.column = column;
      mainPagePagination.option.custom.order = currentSortOrder;
    }

    getGroupSize(ma_nhom_hp);

    // AJAX call (with pagination)
    mainPagePagination.valuePage.curPage = 1;
    mainPagePagination.getPagination(
      mainPagePagination.option,
      mainPagePagination.valuePage.curPage
    );

    // Display icon
    resetSortIcons();
    e.target.dataset.sortOrder = currentSortOrder;
  });

  function clearInputFields() {
    $("#ma_sinh_vien").val("");
    $("#ho_ten").val("");
    $("#mat_khau").val("");
  }

  $("[data-bs-target='#modal-add-user']").click(function (e) {
    e.preventDefault();
    $("#collapseAddSv").collapse("hide");
    clearInputFields();
  });
});

// Pagination
const mainPagePagination = new Pagination();
mainPagePagination.option.controller = "SubjectGroup";
mainPagePagination.option.model = "SubjectGroupModel";
mainPagePagination.option.limit = 10;
mainPagePagination.option.ma_nhom_hp = ma_nhom_hp;
mainPagePagination.option.filter = {};
mainPagePagination.getPagination(
  mainPagePagination.option,
  mainPagePagination.valuePage.curPage
);
