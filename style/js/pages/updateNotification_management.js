Dashmix.onLoad(() =>
  class {
    static initValidation() {
      Dashmix.helpers("jq-validation"),
        jQuery(".form-tao-thong-bao").validate({
          rules: {
            "name-exam": {
              required: !0,
            },
            "nhom-hp": {
              required: !0,
            },
          },
          messages: {
            "name-exam": {
              required: "Nhập nội dung thông báo cần gửi",
            },
            "nhom-hp": {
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

$(document).ready(function () {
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

  // Xử lý cắt url để lấy mã thông báo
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
  // Hiển thị thông tin thông báo
  function showAnnounce(announce) {
    $("#name-exam").val(announce.noi_dung_tb),
      $("#btn-update-announce").data("id", announce.ma_tb);
    $.when(showGroup()).done(function () {
      $("#nhom-hp")
        .val(findIndexGroup(announce.nhom_hoc_phan[0]))
        .trigger("change");
      setGroup(announce.nhom_hoc_phan);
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

  function setGroup(list) {
    list.forEach((item) => {
      $(`.select-group-item[value='${item}']`).prop("checked", true);
    });
  }

  function getGroupSelected() {
    let result = [];
    $(".select-group-item").each(function () {
      if ($(this).prop("checked") == true) {
        result.push($(this).val());
      }
    });
    return result;
  }

  $(document).on("click", "#select-all-group", function () {
    let check = $(this).prop("checked");
    $(".select-group-item").prop("checked", check);
  });

  function getDetail(ma_tb) {
    $.ajax({
      type: "post",
      url: "./Notification/getDetail",
      data: {
        ma_tb: ma_tb,
      },
      dataType: "json",
      success: function (response) {
        showAnnounce(response);
      },
    });
  }

  // Xử lý nút cập nhật thông báo
  $("#btn-update-announce").click(function (e) {
    e.preventDefault();
    let ma_tb = $(this).data("id");
    if ($(".form-tao-thong-bao").valid()) {
      if (getGroupSelected().length != 0) {
        $.ajax({
          type: "post",
          url: "./Notification/updateAnnounce",
          data: {
            ma_tb: ma_tb,
            noi_dung_tb: $("#name-exam").val(),
            ma_nhom_hp: getGroupSelected(),
          },
          success: function (response) {
            if (response) {
              Dashmix.helpers("jq-notify", {
                type: "success",
                icon: "fa fa-check me-1",
                message: "Cập nhật thông báo thành công!",
              });
              setTimeout(function () {
                location.href = "./Notification";
              }, 1500);
            } else {
              Dashmix.helpers("jq-notify", {
                type: "danger",
                icon: "fa fa-times me-1",
                message: "Cập nhật thông báo thất bại !",
              });
            }
          },
        });
      } else {
        Dashmix.helpers("jq-notify", {
          type: "danger",
          icon: "fa fa-times me-1",
          message: "Bạn cần phải chọn nhóm !",
        });
      }
    }
  });
});
