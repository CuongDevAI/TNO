Dashmix.helpersOnLoad(["js-flatpickr", "jq-datepicker", "jq-select2"]);

Dashmix.onLoad(() =>
  class {
    static initValidation() {
      Dashmix.helpers("jq-validation"),
        jQuery(".form-tao-thong-bao").validate({
          rules: {
            "name-exam": {
              required: !0,
            },
            "nhom_hoc_phan-hp": {
              required: !0,
            },
          },
          messages: {
            "name-exam": {
              required: "Nhập nội dung thông báo cần gửi",
            },
            "nhom_hoc_phan-hp": {
              required: "Vui lòng chọn nhóm học phần",
            },
          },
        });
    }

    static init() {
      this.initValidation();
    }
  }.init()
);

let groups = [];

function showListAnnounce(announces) {
  let html = "";
  if (announces.length != 0) {
    announces.forEach((announce) => {
      html += `
            <div class="block block-rounded block-fx-pop mb-2">
        <div class="block-content block-content-full border-start border-3 border-success">
        <div class="d-md-flex justify-content-md-between align-items-md-center">
                <div class="p-1 p-md-3">
                    <div class="flex-grow-1 fs-sm pe-2 mb-2">
                        <h4 class="fw-bold mb-2 truncate truncate--1">${
                          announce.noi_dung_tb
                        }</h4>
                    </div>
                    <p class="fs-sm text-muted mb-2">
                        <i class="fa-solid fa-book me-1"></i> Gửi cho học phần <strong data-bs-toggle="tooltip" data-bs-animation="true" data-bs-placement="top" style="cursor:pointer" data-bs-original-title="${
                          announce.nhom_hoc_phan
                        }">${announce.ten_hoc_phan} - NH${
        announce.nam_hoc
      } - HK${announce.hoc_ky}</strong>
                    </p>
                </div>
                <div class="p-1 p-md-3">
                    <a class="btn btn-sm btn-alt-success rounded-pill px-3 me-1 my-1" href="javascript:void(0)">
                        <i class="fa fa-clock opacity-50 me-1"></i> ${formatDate(
                          announce.thoi_gian_tao
                        )}
                    </a>
                    <a data-role="thong_bao" và data-action="update" class="btn btn-sm btn-alt-primary rounded-pill px-3 me-1 my-1" href="./Notification/update/${
                      announce.ma_tb
                    }">
                        <i class="fa fa-wrench opacity-50 me-1"></i> Chỉnh sửa
                    </a>
                    <a data-role="thong_bao" và data-action="delete" class="btn btn-sm btn-alt-danger rounded-pill px-3 my-1 btn-delete" href="javascript:void(0)" data-id="${
                      announce.ma_tb
                    }">
                       <i class="fa-solid fa-trash"></i> Xoá thông báo
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>`;
    });
  } else {
    html += `
      <div class="text-center"> 
      <p class="fs-sm mt-5">Chưa có thông báo nào</p>
      <img src="./style/media/photos/no-data.png"  alt="">
</div>`;
    $(".pagination").hide();
  }
  $(".list-announces").html(html);
  $('[data-bs-toggle="tooltip"]').tooltip();
}

$(document).ready(function () {
  function showGroup() {
    let html = "<option></option>";
    $.ajax({
      type: "post",
      url: "./SubjectGroup/loadData",
      async: false,
      data: {
        hien_thi: 1,
      },
      dataType: "json",
      success: function (response) {
        groups = response;
        response.forEach((item, index) => {
          html += `<option value="${index}">${
            item.ma_hoc_phan +
            " - " +
            item.ten_hoc_phan +
            " - NH" +
            item.nam_hoc +
            " - HK" +
            item.hoc_ky
          }</option>`;
        });
        $("#nhom-hp").html(html);
      },
    });
  }

  showGroup();

  function showListGroup(index) {
    let html = ``;
    if (groups[index].nhom_hoc_phan.length > 0) {
      html += `<div class="col-12 mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="select-all-group">
                <label class="form-check-label" for="select-all-group">Chọn tất cả</label>
            </div></div>`;
      groups[index].nhom_hoc_phan.forEach((item) => {
        html += `<div class="col-4">
                    <div class="form-check">
                        <input class="form-check-input select-group-item" type="checkbox" value="${item.ma_nhom_hp}"
                            id="nhom-${item.ma_nhom_hp}" name="nhom-${item.ma_nhom_hp}">
                        <label class="form-check-label" for="nhom-${item.ma_nhom_hp}">${item.ten_nhom_hp}</label>
                    </div>
                </div>`;
      });
    } else {
      html += `<div class="text-center fs-sm"><img style="width:100px" src="./style/media/photos/empty_data.png" alt=""></div>`;
    }
    $("#list-group").html(html);
  }

  $("#nhom-hp").on("change", function () {
    let index = $(this).val();
    showListGroup(index);
  });

  $(document).on("click", "#select-all-group", function () {
    let check = $(this).prop("checked");
    $(".select-group-item").prop("checked", check);
  });

  function getGroupSelected() {
    let result = [];
    $(".select-group-item").each(function () {
      if ($(this).prop("checked") == true) {
        result.push($(this).val());
      }
    });
    return result;
  }

  $("#btn-send-announcement").click(function (e) {
    e.preventDefault();
    let nowDate = new Date();
    let nowYear = nowDate.getFullYear();
    let nowMonth = nowDate.getMonth() + 1;
    let nowDay = nowDate.getDate();
    let nowHours = nowDate.getHours();
    let nowMintues = nowDate.getMinutes();
    let nowSeconds = nowDate.getSeconds();
    let format =
      nowYear +
      "/" +
      nowMonth +
      "/" +
      nowDay +
      " " +
      nowHours +
      ":" +
      nowMintues +
      ":" +
      nowSeconds;
    if ($(".form-tao-thong-bao").valid()) {
      if (getGroupSelected().length != 0) {
        $.ajax({
          type: "post",
          url: "./Notification/sendAnnouncement",
          data: {
            noticeText: $("#name-exam").val(),
            ma_hoc_phan: groups[$("#nhom-hp").val()].ma_hoc_phan,
            ma_nhom_hp: getGroupSelected(),
            thoi_gian_tao: format,
          },
          dataType: "json",
          success: function (response) {
            if (response) {
              Dashmix.helpers("jq-notify", {
                type: "success",
                icon: "fa fa-check me-1",
                message: "Gửi thông báo thành công!",
              });
              setTimeout(function () {
                location.href = "./Notification";
              }, 1500);
            } else {
              Dashmix.helpers("jq-notify", {
                type: "danger",
                icon: "fa fa-times me-1",
                message: "Gửi thông báo thất bại !",
              });
            }
          },
        });
      } else {
        Dashmix.helpers("jq-notify", {
          type: "danger",
          icon: "fa fa-times me-1",
          message: "Bạn phải chọn nhóm thông báo !",
        });
      }
    }
  });

  function loadListAnnounces() {
    return $.ajax({
      type: "post",
      url: "./Notification/getListAnnounce",
      dataType: "json",
      success: function (data) {
        showListAnnounce(data);
      },
    });
  }

  $(document).ready(function () {
    let e = Swal.mixin({
      buttonsStyling: !1,
      target: "#page-container",
      customClass: {
        confirmButton: "btn btn-success m-1",
        cancelButton: "btn btn-danger m-1",
        input: "form-control",
      },
    });

    $(document).on("click", ".btn-delete", function () {
      let index = $(this).data("index");
      e.fire({
        title: "Cảnh báo !!",
        text: "Bạn chắc chắn muốn xoá thông báo này?",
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
            url: "./Notification/deleteAnnounce",
            data: {
              ma_tb: $(this).data("id"),
            },
            dataType: "json",
            success: function (response) {
              if (response) {
                e.fire("Đã xóa!", "Xóa thông báo thành công!", "success");
                mainPagePagination.getPagination(
                  mainPagePagination.option,
                  mainPagePagination.valuePage.curPage
                );
              } else {
                e.fire("Lỗi !", "Xoá thông báo thất bại !)", "error");
              }
            },
          });
        }
      });
    });
  });
});

// Get current user ID
const container = document.querySelector(".content");
const currentUser = container.dataset.id;
delete container.dataset.id;

// Pagination
const mainPagePagination = new Pagination(null, null, showListAnnounce);
mainPagePagination.option.controller = "Notification";
mainPagePagination.option.model = "NotificationModel";
mainPagePagination.option.id = currentUser;
mainPagePagination.getPagination(
  mainPagePagination.option,
  mainPagePagination.valuePage.curPage
);
