Dashmix.helpersOnLoad(["js-flatpickr", "jq-datepicker", "jq-select2"]);

let groups = [];

function getToTalQuestionOfChapter(chuong, hoc_phan, do_kho) {
  var result = 0;
  $.ajax({
    url: "./Question/getsoluongcauhoi",
    type: "post",
    data: {
      chuong: chuong,
      hoc_phan: hoc_phan,
      do_kho: do_kho,
    },
    async: false,
    success: function (response) {
      result = response;
    },
  });
  return result;
}

function getMinutesBetweenDates(start, end) {
  // Chuyển đổi đối số thành đối tượng Date
  const startDate = new Date(start);
  const endDate = new Date(end);

  // Tính số phút giữa hai cau_khoảng thời gian
  const diffMs = endDate.getTime() - startDate.getTime();
  const diffMins = Math.round(diffMs / 60000);

  // Trả về số phút tính được
  return diffMins;
}

Dashmix.onLoad(() =>
  class {
    static initValidation() {
      Dashmix.helpers("jq-validation"),
        $.validator.addMethod(
          "validTimeEnd",
          function (value, element) {
            var startTime = new Date($("#time-start").val());
            var currentTime = new Date();
            var endTime = new Date(value);
            return endTime > startTime && endTime > currentTime;
          },
          "Thời gian kết thúc phải lớn hơn thời gian bắt đầu và không bé hơn thời gian hiện tại"
        );

      $.validator.addMethod(
        "validTimeStart",
        function (value, element) {
          var startTime = new Date(value);
          var currentTime = new Date();
          return startTime > currentTime;
        },
        "Thời gian bắt đầu không được bé hơn thời gian hiện tại"
      );

      $.validator.addMethod(
        "validSoLuong",
        function (value, element, param) {
          let c = $("#chuong").val() === undefined ? "" : $("#chuong").val();
          let m =
            $("#nhom-hp").val() == ""
              ? 0
              : groups[$("#nhom-hp").val()].ma_hoc_phan;
          let result =
            parseInt(getToTalQuestionOfChapter(c, m, param)) >= parseInt(value);
          return result;
        },
        "Số lượng câu hỏi không đủ"
      );

      $.validator.addMethod(
        "validThoigianthi",
        function (value, element, param) {
          let startTime = new Date($("#time-start").val());
          let endTime = new Date($("#time-end").val());
          return (
            startTime < endTime &&
            parseInt(getMinutesBetweenDates(startTime, endTime)) >=
              parseInt(value)
          );
        },
        "Thời gian làm bài không hợp lệ"
      );

      jQuery(".form-tao-de-thi").validate({
        rules: {
          "name-exam": {
            required: true,
          },
          "time-start": {
            required: !0,
            validTimeStart: true,
          },
          "time-end": {
            required: !0,
            validTimeEnd: true,
          },
          "exam-time": {
            required: !0,
            digits: true,
            validThoigianthi: true,
          },
          "nhom-hp": {
            required: !0,
          },
          user_nhom_quyen: {
            required: !0,
          },
          chuong: {
            required: !0,
          },
          cau_de: {
            required: !0,
            digits: true,
            validSoLuong: 1,
          },
          cau_tb: {
            required: !0,
            digits: true,
            validSoLuong: 2,
          },
          cau_kho: {
            required: !0,
            digits: true,
            validSoLuong: 3,
          },
        },
        messages: {
          "name-exam": {
            required: "Vui lòng nhập tên đề kiểm tra",
          },
          "time-start": {
            required: "Vui lòng chọn thời điểm bắt đầu của bài kiểm tra",
            validTimeStart:
              "Thời gian bắt đầu không được bé hơn thời gian hiện tại",
          },
          "time-end": {
            required: "Vui lòng chọn thời điểm kết thúc của bài kiểm tra",
            validTimeEnd: "Thời gian kết thúc không hợp lệ",
          },
          "exam-time": {
            required: "Vui lòng chọn thời gian làm bài kiểm tra",
          },
          "nhom-hp": {
            required: "Vui lòng chọn nhóm học phần giảng dạy",
          },
          chuong: {
            required: "Vui lòng chọn số chương cho đề kiểm tra",
          },
          cau_de: {
            required: "Vui lòng cho biết số câu dễ",
            digits: "Vui lòng nhập số",
          },
          cau_tb: {
            required: "Vui lòng cho biết số câu trung bình",
            digits: "Vui lòng nhập số",
          },
          cau_kho: {
            required: "Vui lòng cho biết số câu khó",
            digits: "Vui lòng nhập số",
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
  // Xử lý cắt url để lấy mã đề thi
  let url = location.href.split("/");
  let param = 0;
  if (url[url.length - 2] == "update") {
    param = url[url.length - 1];
    getDetail(param);
  }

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

  // Khi chọn nhóm học phần thì chương sẽ tự động đổi để phù hợp với môn học
  $("#nhom-hp").on("change", function () {
    let index = $(this).val();
    let ma_hoc_phan = groups[index].ma_hoc_phan;
    showListGroup(index);
    showChapter(ma_hoc_phan);
  });

  // Hiển thị chương
  function showChapter(ma_hoc_phan) {
    let html = "<option value=''></option>";
    $("#chuong").val("").trigger("change");
    $.ajax({
      type: "post",
      url: "./Subject/getAllChapter",
      async: false,
      data: {
        ma_hoc_phan: ma_hoc_phan,
      },
      dataType: "json",
      success: function (data) {
        data.forEach((item) => {
          html += `<option value="${item.ma_chuong}">${item.ten_chuong}</option>`;
        });
        $("#chuong").html(html);
      },
    });
  }

  // Hiển thị danh sách nhóm học phần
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

  // Chọn || Huỷ chọn tất cả nhóm
  $(document).on("click", "#select-all-group", function () {
    let check = $(this).prop("checked");
    $(".select-group-item").prop("checked", check);
  });

  // Lấy các nhóm được chọn
  function getGroupSelected() {
    let result = [];
    $(".select-group-item").each(function () {
      if ($(this).prop("checked") == true) {
        result.push($(this).val());
      }
    });
    return result;
  }

  $("#tu_dong_soan_de").on("click", function () {
    $(".show-chap").toggle();
    $("#chuong").val("").trigger("change");
  });

  showGroup();

  // Xừ lý sự kiện nhấn nút tạo đề
  $("#btn-add-test").click(function (e) {
    e.preventDefault();
    if ($(".form-tao-de-thi").valid()) {
      if (getGroupSelected().length != 0) {
        $.ajax({
          type: "post",
          url: "./Test/addTest",
          data: {
            ma_hoc_phan: groups[$("#nhom-hp").val()].ma_hoc_phan,
            ten_de_thi: $("#name-exam").val(),
            thoi_gian_thi: $("#exam-time").val(),
            thoi_gian_bat_dau: $("#time-start").val(),
            thoi_gian_ket_thuc: $("#time-end").val(),
            so_cau_de: $("#cau_de").val(),
            so_cau_tb: $("#cau_tb").val(),
            so_cau_kho: $("#cau_kho").val(),
            chuong: $("#chuong").val(),
            loai_de: $("#tu_dong_soan_de").prop("checked") ? 1 : 0,
            xem_diem_thi: $("#xem_diem_thi").prop("checked") ? 1 : 0,
            xem_dap_an: $("#xem_dap_an").prop("checked") ? 1 : 0,
            hien_thi_bai_lam: $("#hien_thi_bai_lam").prop("checked") ? 1 : 0,
            dao_cau_hoi: $("#dao_cau_hoi").prop("checked") ? 1 : 0,
            dao_dap_an: $("#dao_dap_an").prop("checked") ? 1 : 0,
            nop_bai_chuyen_tab: $("#nop_bai_chuyen_tab").prop("checked")
              ? 1
              : 0,
            ma_nhom_hp: getGroupSelected(),
          },
          success: function (response) {
            if (response) {
              if ($("#tu_dong_soan_de").prop("checked")) {
                Dashmix.helpers("jq-notify", {
                  type: "success",
                  icon: "fa fa-check me-1",
                  message: "Thêm mới đề thi thành công!",
                });
                setTimeout(function () {
                  location.href = "./Test";
                }, 1500);
              } else location.href = `./Test/select/${response}`;
            } else {
              Dashmix.helpers("jq-notify", {
                type: "danger",
                icon: "fa fa-times me-1",
                message: "Tạo đề thi không thành công!",
              });
            }
          },
        });
      } else {
        Dashmix.helpers("jq-notify", {
          type: "danger",
          icon: "fa fa-times me-1",
          message: "Bạn phải chọn ít nhất một nhóm học phần!",
        });
      }
    }
  });

  /*Chỉnh sửa đề thi*/
  $("#btn-update-quesoftest").hide();
  // Khởi tạo biến đề thi để chứa thông tin đề
  let infode_thi;
  function getDetail(ma_de_thi) {
    return $.ajax({
      type: "post",
      url: "./Test/getDetail",
      data: {
        ma_de_thi: ma_de_thi,
      },
      dataType: "json",
      success: function (response) {
        if (response.loai_de == 0) {
          $("#btn-update-quesoftest").show();
          $("#btn-update-quesoftest").attr(
            "href",
            `./Test/select/${response.ma_de_thi}`
          );
        }
        infode_thi = response;
        showInfo(response);
      },
    });
  }

  function checkDate(time) {
    let valid = true;
    let dateToCompare = new Date(time);
    let currentTime = new Date(); // Thời gian hiện tại
    if (dateToCompare.getTime() >= currentTime.getTime()) valid = false;
    return valid;
  }

  // Hiển thị thông tin đề thi
  function showInfo(de_thi) {
    let checkD = checkDate(de_thi.thoi_gian_bat_dau);
    $("#name-exam").val(de_thi.ten_de_thi),
      $("#exam-time").val(de_thi.thoi_gian_thi),
      $("#exam-time").prop("disabled", checkD);
    $("#time-start").flatpickr({
      enableTime: true,
      altInput: true,
      allowInput: checkD,
      defaultDate: de_thi.thoi_gian_bat_dau,
      onReady: function (selectedDates, dateStr, instance) {
        if (checkD) {
          $(instance.input).prop("disabled", true);
          instance._input.disabled = true;
        }
      },
    });
    $("#time-end").flatpickr({
      enableTime: true,
      altInput: true,
      allowInput: true,
      defaultDate: de_thi.thoi_gian_ket_thuc,
    });
    $("#cau_de").val(de_thi.so_cau_de), $("#cau_de").prop("disabled", checkD);
    $("#cau_tb").val(de_thi.so_cau_tb), $("#cau_tb").prop("disabled", checkD);
    $("#cau_kho").val(de_thi.so_cau_kho),
      $("#cau_kho").prop("disabled", checkD);
    $("#tu_dong_soan_de").prop("checked", de_thi.loai_de == "1");
    $("#tu_dong_soan_de").prop("disabled", checkD);
    $("#xem_diem_thi").prop("checked", de_thi.xem_diem_thi == "1");
    $("#xem_dap_an").prop("checked", de_thi.xem_dap_an == "1");
    $("#hien_thi_bai_lam").prop("checked", de_thi.hien_thi_bai_lam == "1");
    $("#dao_cau_hoi").prop("checked", de_thi.dao_cau_hoi == "1");
    $("#dao_dap_an").prop("checked", de_thi.dao_dap_an == "1");
    $("#nop_bai_chuyen_tab").prop("checked", de_thi.nop_bai_chuyen_tab == "1");
    $("#btn-update-test").data("id", de_thi.ma_de_thi);
    $.when(showGroup(), showChapter(de_thi.hoc_phan_thi)).done(function () {
      $("#nhom-hp")
        .val(findIndexGroup(de_thi.nhom_hoc_phan[0]))
        .trigger("change");
      setGroup(de_thi.nhom_hoc_phan, de_thi.thoi_gian_bat_dau);
      if (de_thi.loai_de == "1") {
        $("#chuong").prop("disabled", checkD);
        $("#chuong").val(de_thi.chuong).trigger("change");
      } else $(".show-chap").hide();
    });
  }

  function findIndexGroup(ma_nhom_hp) {
    let i = 0;
    let index = -1;
    while (i <= groups.length && index == -1) {
      index = groups[i].nhom_hoc_phan.findIndex(
        (item) => item.ma_nhom_hp == ma_nhom_hp
      );
      if (index == -1) i++;
    }
    return i;
  }

  function setGroup(list, date) {
    let v = checkDate(date);
    $("#select-all-group").prop("disabled", v);
    list.forEach((item) => {
      $(`.select-group-item[value='${item}']`).prop("checked", true);
      $(`.select-group-item[value='${item}']`).prop("disabled", v);
    });
  }

  function validUpdate() {
    let check = true;
    if ($("#name-exam").val() == "") {
      Dashmix.helpers("jq-notify", {
        type: "danger",
        icon: "fa fa-times me-1",
        message: "Tên đề không được để trống",
      });
      check = false;
    }
    var startTime = new Date($("#time-start").val());
    var endTime = new Date($("#time-end").val());

    if (endTime <= startTime) {
      Dashmix.helpers("jq-notify", {
        type: "danger",
        icon: "fa fa-times me-1",
        message: "Thời gian kết thúc không được bé hơn thời gian bắt đầu",
      });
      check = false;
    }

    if (endTime < new Date(infode_thi.thoi_gian_ket_thuc)) {
      Dashmix.helpers("jq-notify", {
        type: "danger",
        icon: "fa fa-times me-1",
        message: "Thời gian kết thúc không được bé hơn thời gian kết thúc cũ",
      });
      check = false;
    }

    console.log(getMinutesBetweenDates(startTime, endTime));
    if (
      endTime > startTime &&
      getMinutesBetweenDates(startTime, endTime) < infode_thi.thoi_gian_thi
    ) {
      Dashmix.helpers("jq-notify", {
        type: "danger",
        icon: "fa fa-times me-1",
        message: "Thời gian làm bài không hợp lệ",
      });
      check = false;
    }

    return check;
  }

  // Xử lý nút cập nhật đề thi
  $("#btn-update-test").click(function (e) {
    e.preventDefault();
    if (
      (!checkDate(infode_thi.thoi_gian_bat_dau) &&
        $(".form-tao-de-thi").valid()) ||
      validUpdate()
    ) {
      let loai_de = $("#tu_dong_soan_de").prop("checked") ? 1 : 0;
      let ma_de_thi = $(this).data("id");
      let so_cau_de = $("#cau_de").val();
      let so_cau_tb = $("#cau_tb").val();
      let so_cau_kho = $("#cau_kho").val();
      $.ajax({
        type: "post",
        url: "./Test/updateTest",
        data: {
          ma_de_thi: ma_de_thi,
          ma_hoc_phan: groups[$("#nhom-hp").val()].ma_hoc_phan,
          ten_de_thi: $("#name-exam").val(),
          thoi_gian_thi: $("#exam-time").val(),
          thoi_gian_bat_dau: $("#time-start").val(),
          thoi_gian_ket_thuc: $("#time-end").val(),
          so_cau_de: so_cau_de,
          so_cau_tb: so_cau_tb,
          so_cau_kho: so_cau_kho,
          chuong: $("#chuong").val(),
          loai_de: loai_de,
          xem_diem_thi: $("#xem_diem_thi").prop("checked") ? 1 : 0,
          xem_dap_an: $("#xem_dap_an").prop("checked") ? 1 : 0,
          hien_thi_bai_lam: $("#hien_thi_bai_lam").prop("checked") ? 1 : 0,
          dao_cau_hoi: $("#dao_cau_hoi").prop("checked") ? 1 : 0,
          dao_dap_an: $("#dao_dap_an").prop("checked") ? 1 : 0,
          nop_bai_chuyen_tab: $("#nop_bai_chuyen_tab").prop("checked") ? 1 : 0,
          ma_nhom_hp: getGroupSelected(),
        },
        success: function (response) {
          if (response) {
            if (
              (infode_thi.loai_de == 1 && loai_de == 0) ||
              (loai_de == 0 &&
                (infode_thi.so_cau_de != so_cau_de ||
                  infode_thi.so_cau_tb != so_cau_tb ||
                  infode_thi.so_cau_kho != so_cau_kho))
            ) {
              location.href = `./Test/select/${ma_de_thi}`;
            } else {
              Dashmix.helpers("jq-notify", {
                type: "success",
                icon: "fa fa-check me-1",
                message: "Cập nhật đề thi thành công!",
              });
              setTimeout(function () {
                location.href = "./Test";
              }, 1500);
            }
          } else {
            Dashmix.helpers("jq-notify", {
              type: "danger",
              icon: "fa fa-times me-1",
              message: "Cập nhật đề thi không thành công!",
            });
          }
        },
      });
    }
  });
});
