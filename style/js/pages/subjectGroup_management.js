Dashmix.helpersOnLoad(["jq-select2"]);

Dashmix.onLoad(() =>
  class {
    static initValidation() {
      Dashmix.helpers("jq-validation"),
        jQuery(".form-add-group").validate({
          rules: {
            "ten-nhom": {
              required: !0,
            },
            "ghi-chu": {
              required: !0,
            },
            "hoc-phan": {
              required: !0,
            },
            "nam-hoc": {
              required: !0,
            },
            "hoc-ky": {
              required: !0,
            },
          },
          messages: {
            "ten-nhom": {
              required: "Vui lòng nhập vào tên nhóm",
            },
            "ghi-chu": {
              required: "Vui lòng nhập vào ghi chú",
            },
            "hoc-phan": {
              required: "Vui lòng chọn học phần",
            },
            "nam-hoc": {
              required: "Vui lòng chọn năm học",
            },
            "hoc-ky": {
              required: "Vui lòng chọn học kỳ",
            },
          },
        });
    }

    static init() {
      this.initValidation();
    }
  }.init()
);

$(document).ready(function () {
  const swalWithBootstrapButtons = Swal.mixin({
    customClass: {
      confirmButton: "btn btn-success me-2",
      cancelButton: "btn btn-danger",
    },
    buttonsStyling: false,
  });

  let groups = [];
  let mode = 1;

  function loadDataGroup(hien_thi) {
    $.ajax({
      type: "post",
      url: "./SubjectGroup/loadData",
      data: {
        hien_thi: hien_thi,
      },
      dataType: "json",
      success: function (response) {
        showGroup(response);
        groups = response;
      },
    });
  }

  loadDataGroup(mode);

  function showGroup(list) {
    console.log(list);
    let html = "";
    let d = 0;
    if (list.length == 0) {
      html += `
      <div class="text-center"> 
      <p class="fs-sm mt-5">Chưa có nhóm nào</p>
      <img src="./style/media/photos/no-data.png"  alt="">
</div>`;
    } else {
      list.forEach((item, index) => {
        let htmlbtnhide =
          mode == 1
            ? `<button data-index="${index}" type="button" class="btn btn-alt-secondary btn-sm btn-hide-all ms-2" data-bs-toggle="tooltip" data-bs-placement="top" title="Ẩn tất cả"><i
                class="far fa-eye-slash"></i></button>`
            : `<button data-index="${index}" type="button" class="btn btn-alt-secondary btn-sm btn-unhide-all ms-2" data-bs-toggle="tooltip" data-bs-placement="top" title="Hiển thị tất cả"><i class="fa-solid fa-eye"></i></i></button>`;
        html += `<div>
                    <div class="heading-group d-flex align-items-center">
                        <h2 class="content-heading pb-0" id="${d++}">${
          "<span class='ma_hoc_phan'>" +
          item.ma_hoc_phan +
          "</span>" +
          " - " +
          "<span class='ten_hoc_phan'>" +
          item.ten_hoc_phan +
          "</span>" +
          " - NH" +
          "<span class='nam_hoc'>" +
          item.nam_hoc +
          "</span>" +
          " - HK" +
          "<span class='hoc_ky'>" +
          item.hoc_ky +
          "</span>"
        }</h2>
                        ${htmlbtnhide}
                    </div>
                    <div class="row">`;
        item.nhom_hoc_phan.forEach((nhom_item) => {
          let btn_hide = "";
          if (nhom_item.hien_thi == 1) {
            btn_hide = `<a class="nav-main-link dropdown-item btn-hide-group" href="javascript:void(0)" data-id="${nhom_item.ma_nhom_hp}">
                            <i class="nav-main-link-icon far fa-eye-slash me-2 text-dark"></i>
                            <span class="nav-main-link-name fw-normal">Ẩn nhóm</span>
                        </a>`;
          } else {
            btn_hide = `<a class="nav-main-link dropdown-item btn-unhide-group" href="javascript:void(0)" data-id="${nhom_item.ma_nhom_hp}">
                            <i class="nav-main-link-icon si si-eye me-2 text-dark"></i>
                            <span class="nav-main-link-name fw-normal">Hiển thị nhóm</span>
                        </a>`;
          }
          html += `
                        <div class="col-sm-6 col-lg-6 col-xl-3">
                        <div class="block block-rounded">
                            <div class="block-header block-header-default">
                                <h3 class="block-title block-class-name">${nhom_item.ten_nhom_hp}</h3>
                                <div class="block-options">
                                <div class="dropdown">
                                    <button type="button" class="btn btn-alt-secondary dropdown-toggle module__dropdown" id="dropdown-default-light" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-id="${nhom_item.ma_nhom_hp}">
                                    <i class="si si-settings"></i>
                                    </button>
                                    <div class="dropdown-menu  fs-sm" aria-labelledby="dropdown-default-light" style="">
                                    <a class="nav-main-link dropdown-item ma_nhom_hp" href="SubjectGroup/detail/${nhom_item.ma_nhom_hp}">
                                        <i class="nav-main-link-icon si si-info me-2 text-dark"></i>
                                        <span class="nav-main-link-name fw-normal">Chi tiết nhóm</span>
                                    </a>
                                    <a class="nav-main-link dropdown-item btn-update-group" href="javascript:void(0)" data-id="${nhom_item.ma_nhom_hp}" data-role="nhom_hoc_phan" data-action="update">
                                        <i class="nav-main-link-icon si si-pencil me-2 text-dark"></i>
                                        <span class="nav-main-link-name fw-normal">Chỉnh sửa</span>
                                    </a>
                                    ${btn_hide}
                                    <a class="nav-main-link dropdown-item btn-delete-group" href="javascript:void(0)" data-id="${nhom_item.ma_nhom_hp}" data-role="nhom_hoc_phan" data-action="delete">
                                        <i class="nav-main-link-icon si si-trash me-2 text-danger"></i>
                                        <span class="nav-main-link-name fw-normal text-danger">Xoá nhóm</span>
                                    </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="block-content">
                            <p class="block-class-note">${nhom_item.ghi_chu}</p>
                            <p class="Si-So">Sĩ số: <span>${nhom_item.si_so}</span></p>
                        </div>
                        </div>
                    </div>`;
        });
        html += `</div></div>`;
      });
    }
    $("#class-group").html(html);
    $('[data-bs-toggle="tooltip"]').tooltip();
  }

  $.get(
    "./Subject/getSubjectAssignment",
    function (data) {
      let html = "<option></option>";
      data.forEach((item) => {
        html += `<option value="${item.ma_hoc_phan}">${
          item.ma_hoc_phan + " - " + item.ten_hoc_phan
        }</option>`;
      });
      $("#hoc-phan").html(html);
    },
    "json"
  );

  function renderListYear() {
    let html = "<option></option>";
    let currentYear = new Date().getFullYear();
    let start = currentYear - 5;
    let end = currentYear + 5;
    for (let i = start; i <= end; i++) {
      // Sử dụng giá trị là chuỗi năm học, ví dụ: "2025-2026"
      html += `<option value="${i}-${i + 1}">${i} - ${i + 1}</option>`;
    }
    $("#nam-hoc").html(html);
    $("#nam-hoc")
      .val(`${currentYear}-${currentYear + 1}`)
      .trigger("change");
  }

  renderListYear();

  $("#add-group").click(function (e) {
    e.preventDefault();
    if ($(".form-add-group").valid()) {
      $.ajax({
        type: "post",
        url: "./SubjectGroup/add",
        data: {
          ten_nhom_hp: $("#ten-nhom").val(),
          ghi_chu: $("#ghi-chu").val(),
          hoc_phan: $("#hoc-phan").val(),
          nam_hoc: $("#nam-hoc").val(),
          hoc_ky: $("#hoc-ky").val(),
        },
        success: function (response) {
          if (response) {
            $("#modal-add-group").modal("hide");
            loadDataGroup(mode);
            Dashmix.helpers("jq-notify", {
              type: "success",
              icon: "fa fa-check me-1",
              message: "Thêm nhóm thành công!",
            });
          } else {
            Dashmix.helpers("jq-notify", {
              type: "danger",
              icon: "fa fa-times me-1",
              message: "Thêm nhóm thất bại!",
            });
          }
        },
      });
    }
  });

  $(document).on("click", ".btn-hide-all", function () {
    let index = $(this).data("index");
    swalWithBootstrapButtons
      .fire({
        title: "Ẩn các nhóm",
        text: "Bạn chắc chắn đã hoàn thành các nhóm học phần này này?",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Vâng, tôi chắc chắn",
        cancelButtonText: "Hủy",
      })
      .then((result) => {
        if (result.isConfirmed) {
          groups[index].nhom_hoc_phan.forEach((item) => {
            updateHide(item.ma_nhom_hp, 0);
          });
          groups.splice(index, 1);
          Dashmix.helpers("jq-notify", {
            type: "success",
            icon: "fa fa-check me-1",
            message: "Ẩn nhóm thành công!",
          });
          showGroup(groups);
        }
      });
  });

  $(document).on("click", ".btn-unhide-all", function () {
    let index = $(this).data("index");
    swalWithBootstrapButtons
      .fire({
        title: "Hiển thị các nhóm ?",
        text: "Bạn chắc chắn muốn hiển thị lại các học phần này?",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Vâng, tôi chắc chắn",
        cancelButtonText: "Hủy",
      })
      .then((result) => {
        if (result.isConfirmed) {
          groups[index].nhom_hoc_phan.forEach((item) => {
            updateHide(item.ma_nhom_hp, 1);
          });
          groups.splice(index, 1);
          Dashmix.helpers("jq-notify", {
            type: "success",
            icon: "fa fa-check me-1",
            message: "Hiển thị các nhóm thành công!",
          });
          showGroup(groups);
        }
      });
  });

  $(document).on("click", ".btn-delete-group", function () {
    swalWithBootstrapButtons
      .fire({
        title: "Cảnh báo !",
        text: "Bạn chắc chắn muốn xóa nhóm học phần này!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Vâng, tôi chắc chắn",
        cancelButtonText: "Hủy",
      })
      .then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            type: "post",
            url: "./SubjectGroup/delete",
            data: {
              ma_nhom_hp: $(this).data("id"),
            },
            success: function (response) {
              if (response) {
                swalWithBootstrapButtons.fire(
                  "Đã xóa!",
                  "Nhóm đã được xoá thành công",
                  "success"
                );
                loadDataGroup(mode);
              }
            },
          });
        }
      });
  });

  $(document).on("click", ".btn-hide-group", function () {
    let ma_nhom_hp = $(this).data("id");
    updateHide(ma_nhom_hp, 0)
      .then((response) => {
        removeItem(ma_nhom_hp);
        showGroup(groups);
        Dashmix.helpers("jq-notify", {
          type: "success",
          icon: "fa fa-check me-1",
          message: "Ẩn nhóm thành công!",
        });
      })
      .catch((error) => {
        Dashmix.helpers("jq-notify", {
          type: "danger",
          icon: "fa fa-times me-1",
          message: "Ẩn nhóm thất bại!",
        });
      });
  });

  function removeItem(ma_nhom_hp) {
    for (let i = 0; i < groups.length; i++) {
      let index = groups[i].nhom_hoc_phan.findIndex(
        (item) => item.ma_nhom_hp == ma_nhom_hp
      );
      if (index != -1) {
        groups[i].nhom_hoc_phan.splice(index, 1);
        if (groups[i].nhom_hoc_phan.length == 0) groups.splice(i, 1);
        break;
      }
    }
  }

  $(document).on("click", ".btn-unhide-group", function () {
    let ma_nhom_hp = $(this).data("id");
    updateHide(ma_nhom_hp, 1)
      .then((response) => {
        removeItem(ma_nhom_hp);
        showGroup(groups);
        Dashmix.helpers("jq-notify", {
          type: "success",
          icon: "fa fa-check me-1",
          message: "Hiển thị nhóm thành công!",
        });
      })
      .catch((error) => {
        Dashmix.helpers("jq-notify", {
          type: "danger",
          icon: "fa fa-times me-1",
          message: "Hiển thị nhóm thất bại!",
        });
      });
  });

  function updateHide(ma_nhom_hp, gia_tri) {
    return new Promise((resolve, reject) => {
      $.ajax({
        type: "post",
        url: "./SubjectGroup/hide",
        data: {
          ma_nhom_hp: ma_nhom_hp,
          gia_tri: gia_tri,
        },
        success: function (response) {
          resolve(response);
        },
        error: function (error) {
          reject(error);
        },
      });
    });
  }

  $(document).on("click", ".btn-update-group", function () {
    $(".add-group-element").hide();
    $(".update-group-element").show();
    $("#modal-add-group").modal("show");
    let id = $(this).data("id");
    $("#update-group").data("id", id);
    $.ajax({
      type: "post",
      url: "./SubjectGroup/getDetail",
      data: {
        ma_nhom_hp: id,
      },
      dataType: "json",
      success: function (response) {
        $("#ten-nhom").val(response.ten_nhom_hp),
          $("#ghi-chu").val(response.ghi_chu),
          $("#hoc-phan").val(response.ma_hoc_phan).trigger("change"),
          $("#nam-hoc").val(response.nam_hoc).trigger("change"),
          $("#hoc-ky").val(response.hoc_ky).trigger("change");
      },
    });
  });

  $("#update-group").click(function (e) {
    e.preventDefault();
    if ($(".form-add-group").valid()) {
      $.ajax({
        type: "post",
        url: "./SubjectGroup/update",
        data: {
          ma_nhom_hp: $(this).data("id"),
          ten_nhom_hp: $("#ten-nhom").val(),
          ghi_chu: $("#ghi-chu").val(),
          hoc_phan: $("#hoc-phan").val(),
          nam_hoc: $("#nam-hoc").val(),
          hoc_ky: $("#hoc-ky").val(),
        },
        success: function (response) {
          console.log(response);
          if (response == "true") {
            $("#modal-add-group").modal("hide");
            loadDataGroup(mode);
            Dashmix.helpers("jq-notify", {
              type: "success",
              icon: "fa fa-check me-1",
              message: "Cập nhật nhóm thành công!",
            });
          } else {
            Dashmix.helpers("jq-notify", {
              type: "danger",
              icon: "fa fa-times me-1",
              message: "Cập nhật nhóm thất bại!",
            });
          }
        },
      });
    }
  });

  $("[data-bs-target='#modal-add-group']").click(function (e) {
    e.preventDefault();
    $(".add-group-element").show();
    $(".update-group-element").hide();
  });

  // Reset form khi đóng modal
  $("#modal-add-group").on("hidden.bs.modal", function () {
    $("#ten-nhom").val(""),
      $("#ghi-chu").val(""),
      $("#hoc-phan").val("").trigger("change"),
      $("#nam-hoc").val("").trigger("change"),
      $("#hoc-ky").val("").trigger("change");
  });

  // Thay đổi text khi nhấn vào dropdown
  $(".filter-search").click(function (e) {
    e.preventDefault();
    $(".btn-filter").text($(this).text());
    mode = $(this).data("value");
    loadDataGroup(mode);
  });

  $("#form-search-group").on("input", function () {
    let result = [];
    let content = $(this).val().toLowerCase();

    console.log(groups);

    for (let i = 0; i < groups.length; i++) {
      // Kiểm tra từng nhóm trong nhom_hoc_phan
      let nhomHocs = groups[i].nhom_hoc_phan;

      for (let j = 0; j < nhomHocs.length; j++) {
        if (
          groups[i].ma_hoc_phan.includes(content) ||
          groups[i].ten_hoc_phan.toLowerCase().includes(content) ||
          groups[i].nam_hoc.includes(content) ||
          nhomHocs[j].ten_nhom_hp.toLowerCase().includes(content)
        ) {
          result.push(groups[i]);
          // Dừng vòng lặp nếu đã tìm thấy
          break;
        }
      }
    }

    showGroup(result);
  });
});
