Dashmix.helpersOnLoad(["js-flatpickr", "jq-datepicker", "jq-select2"]);

Dashmix.onLoad(() =>
  class {
    static initValidation() {
      Dashmix.helpers("jq-validation"),
        jQuery(".form-add-subject").validate({
          rules: {
            ma_hoc_phan: {
              required: !0,
              digits: true,
            },
            ten_hoc_phan: {
              required: !0,
            },
            so_tin_chi: {
              required: !0,
            },
            so_tiet_lt: {
              required: !0,
            },
            so_tiet_th: {
              required: !0,
            },
          },
          messages: {
            ma_hoc_phan: {
              required: "Vui lòng nhập vào mã học phần",
              digits: "Mã học phần phải là các ký tự số",
            },
            ten_hoc_phan: {
              required: "Vui lòng nhập vào tên học phần",
            },
            so_tin_chi: {
              required: "Vui lòng nhập vào số tín chỉ",
            },
            so_tiet_lt: {
              required: "Vui lòng nhập vào số tiết lý thuyết",
            },
            so_tiet_th: {
              required: "Vui lòng nhập vào số tiết thực hành",
            },
          },
        });
    }

    static init() {
      this.initValidation();
    }
  }.init()
);

function showData(subjects) {
  let html = "";
  subjects.forEach((subject) => {
    html += `<tr tid="${subject.ma_hoc_phan}">
              <td class="text-center fs-sm"><strong>${subject.ma_hoc_phan}</strong></td>
              <td>${subject.ten_hoc_phan}</td>
              <td class="d-none d-sm-table-cell text-center fs-sm">${subject.so_tin_chi}</td>
              <td class="d-none d-sm-table-cell text-center fs-sm">${subject.so_tiet_ly_thuyet}</td>
              <td class="d-none d-sm-table-cell text-center fs-sm">${subject.so_tiet_thuc_hanh}</td>
              <td class="text-center col-action">
                  <a data-role="chuong" data-action="view" class="btn btn-sm btn-alt-secondary subject-info" data-bs-toggle="modal" data-bs-target="#modal-chapter" href="javascript:void(0)"
                      data-bs-toggle="tooltip" aria-label="Chương" data-bs-original-title="Chương" data-id="${subject.ma_hoc_phan}">
                      <i class="fa-solid fa-receipt"></i>
                  </a>
                  <a data-role="hoc_phan" data-action="update" class="btn btn-sm btn-alt-secondary btn-edit-subject" href="javascript:void(0)"
                      data-bs-toggle="tooltip" aria-label="Chỉnh sửa" data-bs-original-title="Chỉnh sửa" data-id="${subject.ma_hoc_phan}">
                      <i class="fa fa-fw fa-pencil"></i>
                  </a>
                  <a data-role="hoc_phan" data-action="delete" class="btn btn-sm btn-alt-secondary btn-delete-subject" href="javascript:void(0)"
                      data-bs-toggle="tooltip" aria-label="Xoá" data-bs-original-title="Xoá" data-id="${subject.ma_hoc_phan}">
                      <i class="fa-solid fa-trash"></i>
                  </a>
              </td>
          </tr>`;
  });
  $("#list-subject").html(html);
  $('[data-bs-toggle="tooltip"]').tooltip();
  $('[data-role="chuong"]').tooltip("dispose").tooltip();
}

$(document).ready(function () {
  $("[data-bs-target='#modal-add-subject']").click(function (e) {
    e.preventDefault();
    $(".update-subject-element").hide();
    $(".add-subject-element").show();
  });

  function checkTonTai(ma_hoc_phan) {
    let check = true;
    $.ajax({
      type: "post",
      url: "./Subject/checkSubject",
      data: {
        ma_hoc_phan: ma_hoc_phan,
      },
      async: false,
      dataType: "json",
      success: function (response) {
        if (response.length !== 0) {
          Dashmix.helpers("jq-notify", {
            type: "danger",
            icon: "fa fa-times me-1",
            message: `Học phần đã tồn tại!`,
          });
          check = false;
        }
      },
    });
    return check;
  }

  $("#add_subject").on("click", function () {
    let ma_hoc_phan = $("#ma_hoc_phan").val();
    if ($(".form-add-subject").valid() && checkTonTai(ma_hoc_phan)) {
      $.ajax({
        type: "post",
        url: "./Subject/add",
        data: {
          ma_hoc_phan: ma_hoc_phan,
          ten_hoc_phan: $("#ten_hoc_phan").val(),
          so_tin_chi: $("#so_tin_chi").val(),
          so_tiet_ly_thuyet: $("#so_tiet_lt").val(),
          so_tiet_thuc_hanh: $("#so_tiet_th").val(),
        },
        success: function (response) {
          if (response) {
            Dashmix.helpers("jq-notify", {
              type: "success",
              icon: "fa fa-check me-1",
              message: "Thêm học phần thành công!",
            });
            $("#modal-add-subject").modal("hide");
            mainPagePagination.getPagination(
              mainPagePagination.option,
              mainPagePagination.valuePage.curPage
            );
          } else {
            Dashmix.helpers("jq-notify", {
              type: "danger",
              icon: "fa fa-times me-1",
              message: "Thêm học phần thất bại!",
            });
          }
        },
      });
    }
  });

  $(document).on("click", ".btn-edit-subject", function () {
    $(".update-subject-element").show();
    $(".add-subject-element").hide();
    let ma_hoc_phan = $(this).data("id");
    $.ajax({
      type: "post",
      url: "./Subject/getDetail",
      data: {
        ma_hoc_phan: ma_hoc_phan,
      },
      dataType: "json",
      success: function (response) {
        if (response) {
          $("#ma_hoc_phan").val(response.ma_hoc_phan),
            $("#ten_hoc_phan").val(response.ten_hoc_phan),
            $("#so_tin_chi").val(response.so_tin_chi),
            $("#so_tiet_lt").val(response.so_tiet_ly_thuyet),
            $("#so_tiet_th").val(response.so_tiet_thuc_hanh),
            $("#modal-add-subject").modal("show"),
            $("#update_subject").data("id", response.ma_hoc_phan);
        }
      },
    });
  });

  // Đóng modal thì reset form
  $("#modal-add-subject").on("hidden.bs.modal", function () {
    $("#ma_hoc_phan").val(""),
      $("#ten_hoc_phan").val(""),
      $("#so_tin_chi").val(""),
      $("#so_tiet_lt").val(""),
      $("#so_tiet_th").val(""),
      $("#update_subject").data("id", "");
  });

  $("#update_subject").click(function (e) {
    e.preventDefault();
    let ma_hoc_phan = $(this).data("id");
    if ($(".form-add-subject").valid()) {
      $.ajax({
        type: "post",
        url: "./Subject/update",
        data: {
          id: ma_hoc_phan,
          ma_hoc_phan: $("#ma_hoc_phan").val(),
          ten_hoc_phan: $("#ten_hoc_phan").val(),
          so_tin_chi: $("#so_tin_chi").val(),
          so_tiet_ly_thuyet: $("#so_tiet_lt").val(),
          so_tiet_thuc_hanh: $("#so_tiet_th").val(),
        },
        success: function (response) {
          if (response) {
            $("#modal-add-subject").modal("hide");
            Dashmix.helpers("jq-notify", {
              type: "success",
              icon: "fa fa-check me-1",
              message: "Cập nhật học phần thành công!",
            });
            mainPagePagination.getPagination(
              mainPagePagination.option,
              mainPagePagination.valuePage.curPage
            );
          } else {
            Dashmix.helpers("jq-notify", {
              type: "danger",
              icon: "fa fa-times me-1",
              message: "Cập nhật học phần thất bại!",
            });
          }
        },
      });
    }
  });

  $(document).on("click", ".btn-delete-subject", function () {
    let trid = $(this).data("id");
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
      text: "Bạn có chắc chắn muốn xoá nhóm học phần này?",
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
          url: "./Subject/delete",
          data: {
            ma_hoc_phan: trid,
          },
          success: function (response) {
            if (response) {
              e.fire("Đã xóa!", "Xóa học phần thành công!", "success");
              mainPagePagination.getPagination(
                mainPagePagination.option,
                mainPagePagination.valuePage.curPage
              );
            } else {
              e.fire("Lỗi !", "Xoá học phần thất bại !)", "error");
            }
          },
        });
      }
    });
  });

  // thêm từ file
  // Xử lý nút thêm học phần từ file Excel
  $("#nhap-file").click(function (e) {
    e.preventDefault();
    let file_tai_len = $("#file_tai_len").val();

    if (file_tai_len == "") {
      Dashmix.helpers("jq-notify", {
        type: "danger",
        icon: "fa fa-times me-1",
        message: `Vui lòng chọn file để tải lên!`,
      });
      return;
    }

    var file = $("#file_tai_len")[0].files[0];
    var formData = new FormData();
    formData.append("fileToUpload", file);

    $.ajax({
      type: "POST",
      url: "./Subject/addExcel",
      data: formData,
      contentType: false,
      processData: false,
      // Bỏ dataType: "json" để jQuery tự detect response type
      beforeSend: function () {
        Dashmix.layout("header_loader_on");
      },
      success: function (response) {
        try {
          // Cố gắng parse JSON nếu response là string
          let data =
            typeof response === "string" ? JSON.parse(response) : response;

          if (data.error) {
            Dashmix.helpers("jq-notify", {
              type: "danger",
              icon: "fa fa-times me-1",
              message: data.error,
            });
            return;
          }

          if (data.success) {
            Dashmix.helpers("jq-notify", {
              type: "success",
              icon: "fa fa-check me-1",
              message: data.message,
            });

            mainPagePagination.getPagination(
              mainPagePagination.option,
              mainPagePagination.valuePage.curPage
            );

            $("#file_tai_len").val("");
          }
        } catch (e) {
          // Nếu không parse được JSON, hiển thị response nguyên bản
          console.error("Response không phải JSON:", response);
          Dashmix.helpers("jq-notify", {
            type: "danger",
            icon: "fa fa-times me-1",
            message: "Lỗi không xác định từ server",
          });
        }
      },
      error: function (xhr, status, error) {
        // Xử lý lỗi HTTP (404, 500, etc.)
        let errorMessage = "Lỗi khi tải file lên: ";
        if (xhr.responseText) {
          try {
            const response = JSON.parse(xhr.responseText);
            errorMessage += response.error || xhr.statusText;
          } catch {
            errorMessage += xhr.statusText;
          }
        } else {
          errorMessage += error;
        }

        Dashmix.helpers("jq-notify", {
          type: "danger",
          icon: "fa fa-times me-1",
          message: errorMessage,
        });
      },
      complete: function () {
        Dashmix.layout("header_loader_off");
      },
    });
  });

  // Xử lý khi chuyển tab
  $('button[data-bs-toggle="tab"]').on("shown.bs.tab", function (e) {
    var targetTab = $(e.target).attr("aria-controls");

    // Nếu là tab "Thêm từ file" (btabs-static-profile)
    if (targetTab === "btabs-static-profile") {
      $("#add_subject").hide();
    }
    // Nếu là tab "Thêm thủ công" (btabs-static-home)
    else if (targetTab === "btabs-static-home") {
      $("#add_subject").show();
    }
  });

  //chapter
  $(document).on("click", ".subject-info", function () {
    var id = $(this).data("id");
    $("#ma_hoc_phan_chuong").val(id);
    showChapter(id);
  });

  function resetFormChapter() {
    $("#collapseChapter").collapse("hide");
    $("#name_chapter").val("");
  }

  $("#modal-chapter").on("hidden.bs.modal", function () {
    resetFormChapter();
  });

  function showChapter(ma_hoc_phan) {
    $.ajax({
      type: "post",
      url: "./Subject/getAllChapter",
      data: {
        ma_hoc_phan: ma_hoc_phan,
      },
      dataType: "json",
      success: function (response) {
        let html = "";
        if (response.length > 0) {
          response.forEach((chapter, index) => {
            html += `<tr>
                        <td class="text-center fs-sm"><strong>${
                          index + 1
                        }</strong></td>
                        <td>${chapter["ten_chuong"]}</td>
                        <td class="text-center col-action">
                            <a data-role="chuong" data-action="update" class="btn btn-sm btn-alt-secondary chapter-edit"
                                data-bs-toggle="tooltip" aria-label="Đổi tên" data-bs-original-title="Đổi tên" data-id="${
                                  chapter["ma_chuong"]
                                }">
                                <i class="fa fa-fw fa-pencil"></i>
                            </a>
                            <a data-role="chuong" data-action="delete" class="btn btn-sm btn-alt-secondary chapter-delete" href="javascript:void(0)"
                                data-bs-toggle="tooltip" aria-label="Xóa"
                                data-bs-original-title="Xóa" data-id="${
                                  chapter["ma_chuong"]
                                }">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </td>
                    </tr>`;
          });
        } else {
          html += `<tr><td class="text-center fs-sm" colspan="3">
                    <img style="width:180px" src="./style/media/photos/empty_data.png" alt=""/>
                    <p class="text-center mt-3">Không có dữ liệu</p>
                    </td>
                    </tr>`;
        }
        $("#showChapper").html(html);
        $('[data-bs-toggle="tooltip"]').tooltip();
      },
    });
  }

  $("#btn-add-chapter").click(function () {
    $("#add-chapter").show();
    $("#edit-chapter").hide();
    $("#title-edit-chapter").hide();
    $("#name_chapter").val("");
  });

  $("#add-chapter").on("click", function (e) {
    e.preventDefault();
    let ma_hoc_phan = $("#ma_hoc_phan_chuong").val();
    if ($("#name_chapter").val() == "") {
      Dashmix.helpers("jq-notify", {
        type: "danger",
        icon: "fa fa-times me-1",
        message: "Vui lòng nhập vào tên chương!",
      });
    } else {
      $.ajax({
        type: "post",
        url: "./Subject/addChapter",
        data: {
          ma_hoc_phan: ma_hoc_phan,
          ten_chuong: $("#name_chapter").val(),
        },
        success: function (response) {
          if (response) {
            Dashmix.helpers("jq-notify", {
              type: "success",
              icon: "fa fa-check me-1",
              message: "Thêm chương thành công!",
            });
            resetFormChapter();
            showChapter(ma_hoc_phan);
          }
        },
      });
    }
  });

  $(".close-chapter").click(function (e) {
    e.preventDefault();
    $("#collapseChapter").collapse("hide");
    $("#btn-add-chapter").show();
  });

  $(document).on("click", ".chapter-delete", function () {
    let ma_chuong = $(this).data("id");
    $.ajax({
      type: "post",
      url: "./Subject/chapterDelete",
      data: {
        ma_chuong: ma_chuong,
      },
      success: function (response) {
        if (response) {
          Dashmix.helpers("jq-notify", {
            type: "success",
            icon: "fa fa-check me-1",
            message: "Xoá chương thành công!",
          });
          showChapter($("#ma_hoc_phan_chuong").val());
        } else {
          Dashmix.helpers("jq-notify", {
            type: "danger",
            icon: "fa fa-times me-1",
            message: "Xoá chương thất bại!",
          });
        }
      },
    });
  });

  $(document).on("click", ".chapter-edit", function () {
    $("#add-chapter").hide();
    $("#title-edit-chapter").show();
    $("#edit-chapter").show();
    let id = $(this).data("id");
    $("#ma_chuong").val(id);
    $("#collapseChapter").collapse("show");
    let name = $(this).closest("tr").find("td:nth-child(2)").text(); // lấy tên từ bảng dòng 2 cột 2
    $("#name_chapter").val(name);
  });

  $("#edit-chapter").on("click", function (e) {
    e.preventDefault();
    $.ajax({
      type: "post",
      url: "./Subject/updateChapter",
      data: {
        ma_chuong: $("#ma_chuong").val(),
        ten_chuong: $("#name_chapter").val(),
      },
      success: function (response) {
        if (response) {
          showChapter($("#ma_hoc_phan_chuong").val());
          resetFormChapter();
          Dashmix.helpers("jq-notify", {
            type: "success",
            icon: "fa fa-check me-1",
            message: "Đổi tên chương thành công!",
          });
        } else {
          Dashmix.helpers("jq-notify", {
            type: "danger",
            icon: "fa fa-times me-1",
            message: "Đổi tên chương thất bại!",
          });
        }
      },
    });
  });
});

// Pagination
const mainPagePagination = new Pagination();
mainPagePagination.option.controller = "Subject";
mainPagePagination.option.model = "SubjectModel";
mainPagePagination.option.limit = 10;
mainPagePagination.getPagination(
  mainPagePagination.option,
  mainPagePagination.valuePage.curPage
);
