Dashmix.helpersOnLoad(["jq-select2"]);

Dashmix.onLoad(() =>
  class {
    static initValidation() {
      Dashmix.helpers("jq-validation"),
        jQuery(".form-taodethi").validate({
          rules: {
            "giang-vien": {
              required: !0,
            },
          },
          messages: {
            "giang-vien": {
              required: "Vui lòng chọn giảng viên",
            },
          },
        });
    }
    static init() {
      this.initValidation();
    }
  }.init()
);

// Store assigned (checked) subjects while modal is opening
let subject = new Set();

function showAssignment(data) {
  if (data.length === 0) {
    $("#listAssignment").html("");
    $('[data-bs-toggle="tooltip"]').tooltip();
    return;
  }
  let html = "";
  let index = 1;
  let offset = (this.valuePage.curPage - 1) * (this.option.limit || 5);
  data.forEach((element) => {
    html += `<tr>
        <td class="text-center fs-sm">
            <a class="fw-semibold" href="#">
                <strong>${offset + index++}</strong>
            </a>
        </td>
        <td>
            ${element["ho_ten"]}
        </td>
        <td class="text-center">
            ${element["ma_hoc_phan"]}
        </td>
        <td>
            <a class="fw-semibold">${element["ten_hoc_phan"]}</a>
        </td>
        <td class="text-center col-action">
            <a data-role="phan_cong" data-action="delete" class="btn btn-sm btn-alt-secondary btn-delete-assignment" data-bs-toggle="tooltip" aria-label="Xóa" data-bs-original-title="Xóa" data-id="${
              element["ma_nguoi_dung"]
            }">
                <i class="fa-solid fa-trash"></i>
            </a>
        </td>
    </tr>`;
  });
  $("#listAssignment").html(html);
  $('[data-bs-toggle="tooltip"]').tooltip();
}

function showSubject(data) {
  if (data.length == 0) {
    $("#list-subject").html("");
    return;
  }
  let html = "";
  data.forEach((element) => {
    html += `<tr>
        <td class="text-center">
            <input class="form-check-input" type="checkbox" name="selectSubject" value="${element["ma_hoc_phan"]}">
        </td>
        <td class="text-center">${element["ma_hoc_phan"]}</td>
        <td>${element["ten_hoc_phan"]}</td>
        <td class="text-center">${element["so_tin_chi"]}</td>
        <td class="text-center">${element["so_tiet_ly_thuyet"]}</td>
        <td class="text-center">${element["so_tiet_thuc_hanh"]}</td>
    </tr>`;
  });
  $("#list-subject").html(html);

  // Thay đổi kiểu con trỏ
  $(".form-check-input").css("cursor", "pointer");

  if ($("#giang-vien").val() !== "") {
    updateCheckmarkSubject(subject);
  }
}

function updateCheckmarkSubject(checkedSubjects) {
  $("input:checkbox[name=selectSubject]:checked").removeAttr("checked");
  checkedSubjects.forEach(function (subject) {
    $(`input:checkbox[value=${subject}]`).attr("checked", "checked");
  });
}

$(document).ready(function () {
  $(".js-select2").select2({
    dropdownParent: $("#modal-add-assignment"),
  });

  $.get(
    "./Assignment/getGiangVien",
    function (data) {
      let html = "<option></option>";
      data.forEach((element) => {
        html += `<option value="${element["id"]}">${element["ho_ten"]}</option>`;
      });
      $("#giang-vien").html(html);
    },
    "json"
  );

  $("#add_assignment").click(function () {
    $("#giang-vien").val("").trigger("change");
    modalAddAssignmentPagination.getPagination(
      modalAddAssignmentPagination.option,
      modalAddAssignmentPagination.valuePage.curPage
    );
  });

  $("#modal-add-assignment").on("hidden.bs.modal", function () {
    subject.clear();
  });

  $("#btn_assignment").click(function () {
    if ($(".form-phan_cong").valid()) {
      let giang_vien = $("#giang-vien").val();
      if (subject.size === 0) {
        deleteAssignmentUser(giang_vien);
        mainPagePagination.getPagination(
          mainPagePagination.option,
          mainPagePagination.valuePage.curPage
        );
        $("#modal-add-assignment").modal("hide");
        Dashmix.helpers("jq-notify", {
          type: "success",
          icon: "fa fa-check me-1",
          message: "Phân công thành công!",
        });
      } else {
        clearAllAndAddAssignmentUser(giang_vien, [...subject]);
      }
    }
  });

  $(document).on("change", "#giang-vien", function (e) {
    let giang_vien = $("#giang-vien").val();
    $.ajax({
      type: "post",
      url: "./Assignment/getAssignmentByUser",
      data: {
        id: giang_vien,
      },
      dataType: "json",
      success: function (response) {
        subject = new Set(response.map((el) => el.ma_hoc_phan));
        modalAddAssignmentPagination.valuePage.curPage = 1;
        modalAddAssignmentPagination.getPagination(
          modalAddAssignmentPagination.option,
          modalAddAssignmentPagination.valuePage.curPage
        );
      },
      error: function (err) {
        console.error(err.responseText);
      },
    });
  });

  $("#list-subject").click(function (e) {
    if (!e.target.closest('input[type=checkbox][name="selectSubject"]')) {
      return;
    }
    const el = e.target;
    const ma_hoc_phan = el.value;
    if (el.checked) {
      subject.add(ma_hoc_phan);
      el.setAttribute("checked", "checked");
    } else {
      subject.delete(ma_hoc_phan);
      el.removeAttribute("checked");
    }
  });

  function addAssignment(giang_vien, listSubject) {
    $.ajax({
      type: "post",
      url: "./Assignment/addAssignment",
      data: {
        ma_giang_vien: giang_vien,
        listSubject: listSubject,
      },
      dataType: "json",
      success: function (response) {
        if (response) {
          $("#modal-add-assignment").modal("hide");
          Dashmix.helpers("jq-notify", {
            type: "success",
            icon: "fa fa-check me-1",
            message: "Phân công thành công!",
          });
        } else {
          $("#modal-add-assignment").modal("hide");
          setTimeout(function () {
            Dashmix.helpers("jq-notify", {
              type: "danger",
              icon: "fa fa-times me-1",
              message: "Phân công thất bại!",
            });
          }, 10);
        }
        mainPagePagination.getPagination(
          mainPagePagination.option,
          mainPagePagination.valuePage.curPage
        );
      },
      error: function (err) {
        console.error(err.responseText);
      },
    });
  }

  function deleteAssignmentUser(giang_vien) {
    $.ajax({
      type: "post",
      url: "./Assignment/deleteAll",
      data: {
        id: giang_vien,
      },
      success: function (response) {},
    });
  }

  function clearAllAndAddAssignmentUser(giang_vien, listSubject) {
    $.ajax({
      type: "post",
      url: "./Assignment/deleteAll",
      data: {
        id: giang_vien,
      },
      success: function (response) {
        addAssignment(giang_vien, listSubject);
      },
    });
  }

  $(document).on("click", ".btn-delete-assignment", function () {
    let id = $(this).data("id");
    let ma_hoc_phan = $(this)
      .closest("td")
      .closest("tr")
      .children()
      .eq(2)
      .text();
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
      text: "Bạn có chắc chắn muốn xoá phân công này?",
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
          url: "./Assignment/delete",
          data: {
            id: id,
            ma_hoc_phan: ma_hoc_phan,
          },
          success: function (response) {
            if (response) {
              e.fire("Đã xóa!", "Xóa phân công thành công!", "success");
              mainPagePagination.getPagination(
                mainPagePagination.option,
                mainPagePagination.valuePage.curPage
              );
            } else {
              e.fire("Lỗi !", "Xoá phân công thất bại !)", "error");
            }
          },
        });
      }
    });
  });
});

// Pagination
const paginationContainer = document.querySelectorAll(".pagination-container");
paginationContainer[0].classList.add(paginationClassName[0]);
paginationContainer[1].classList.add(paginationClassName[1]);

const mainPageNav = document.querySelector(`.${paginationClassName[0]}`);
const mainPageSearchForm = document.getElementById("main-page-search-form");
const modalAssignmentNav = document.querySelector(`.${paginationClassName[1]}`);
const modalAssignmentSearchForm = document.getElementById(
  "modal-add-assignment-search-form"
);

const mainPagePagination = new Pagination(
  mainPageNav,
  mainPageSearchForm,
  showAssignment
);
mainPagePagination.option.controller = "Assignment";
mainPagePagination.option.model = "AssignmentModel";
mainPagePagination.option.limit = 10;
mainPagePagination.getPagination(
  mainPagePagination.option,
  mainPagePagination.valuePage.curPage
);

const modalAddAssignmentPagination = new Pagination(
  modalAssignmentNav,
  modalAssignmentSearchForm,
  showSubject
);
modalAddAssignmentPagination.option.controller = "Assignment";
modalAddAssignmentPagination.option.model = "AssignmentModel";
modalAddAssignmentPagination.option.custom.function = "hoc_phan";
