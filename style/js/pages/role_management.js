Dashmix.onLoad(() =>
  class {
    static initValidation() {
      Dashmix.helpers("jq-validation"),
        jQuery(".form_role").validate({
          rules: {
            "ten-nhom-quyen": {
              required: !0,
            },
          },
          messages: {
            "ten-nhom-quyen": {
              required: "Vui lòng nhập tên nhóm quyền",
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
  function getDataForm() {
    let roles = [];
    let arr = $("[type='checkbox']");
    $.each(arr, function (i, item) {
      let name = $(item).attr("name");
      let action = $(item).val();
      let check = $(item).prop("checked");
      if (check) {
        let role = {
          name: name,
          action: action,
        };
        roles.push(role);
      }
    });
    return roles;
  }

  $("#save-role").click(function (e) {
    e.preventDefault();
    let roles = getDataForm();
    if ($(".form_role").valid()) {
      if (roles.length != 0) {
        $.ajax({
          type: "post",
          url: "./Role/add",
          data: {
            name: $("#ten-nhom-quyen").val(),
            roles: roles,
          },
          success: function (response) {
            console.log(response);
            if (response) {
              loadDataTable();
              $("#modal-add-role").modal("hide");
              Dashmix.helpers("jq-notify", {
                type: "success",
                icon: "fa fa-check me-1",
                message: "Tạo nhóm quyền thành công !",
              });
            } else {
              Dashmix.helpers("jq-notify", {
                type: "danger",
                icon: "fa fa-times me-1",
                message: "Tạo nhóm quyền thất bại !",
              });
            }
          },
        });
      } else {
        Dashmix.helpers("jq-notify", {
          type: "danger",
          icon: "fa fa-times me-1",
          message: "Vui lòng chọn quyền !",
        });
      }
    }
  });

  function loadDataTable() {
    let html = ``;
    $.getJSON("./Role/getAllSl", function (data) {
      data.forEach((item) => {
        html += `<tr>
                  <td class="text-center fs-sm"><strong>${item.ma_nhom_quyen}</strong></td>
                  <td>${item.ten_nhom_quyen}</td>
                  <td class="text-center fs-sm">${item.so_luong}</td>
                  <td class="text-center col-action">
                      <button data-role="nhom_quyen" data-action="update" class="btn btn-sm btn-alt-secondary btn-show-update" data-id="${item.ma_nhom_quyen}" data-bs-toggle="tooltip" aria-label="Edit" data-bs-original-title="Chỉnh sửa">
                          <i class="fa fa-fw fa-pencil"></i>
                      </button>
                      <button data-role="nhom_quyen" data-action="delete" class="btn btn-sm btn-alt-secondary delete_roles" data-id="${item.ma_nhom_quyen}" data-bs-toggle="tooltip" aria-label="Delete"
                          data-bs-original-title="Xóa">
                          <i class="fa fa-fw fa-times"></i>
                      </button>
                  </td>
              </tr>`;
      });
      $("#list-roles").html(html);
      $('[data-bs-toggle="tooltip"]').tooltip();
    });
  }

  $("[data-bs-target='#modal-add-role']").click(function (e) {
    e.preventDefault();
    $(".add-role-element").show();
    $(".update-role-element").hide();
  });

  let e = Swal.mixin({
    buttonsStyling: !1,
    target: "#page-container",
    customClass: {
      confirmButton: "btn btn-success m-1",
      cancelButton: "btn btn-danger m-1",
      input: "form-control",
    },
  });

  $(document).on("click", ".delete_roles", function () {
    let id = $(this).data("id");
    let index = $(this).data("index");
    e.fire({
      title: "Cảnh báo !!",
      text: "Bạn có chắc chắn muốn xoá nhóm quyền này",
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
          url: "./Role/delete",
          data: {
            id: id,
          },
          success: function (response) {
            if (response) {
              e.fire("Đã xóa !!", "Xóa nhóm quyền thành công!", "success");
              loadDataTable();
            } else {
              e.fire("Lỗi !", "Xoá nhóm quyền thất bại !)", "error");
            }
          },
        });
      }
    });
  });

  $("#modal-add-role").on("hidden.bs.modal", function () {
    $("#ten-nhom-quyen").val("");
    $("[type='checkbox']").prop("checked", false);
  });

  $(document).on("click", ".btn-show-update", function () {
    $(".add-role-element").hide();
    $(".update-role-element").show();
    let ma_nhom_quyen = $(this).data("id");
    $("[name='ma_nhom_quyen']").val(ma_nhom_quyen);
    $.ajax({
      type: "post",
      url: "./Role/getDetail",
      data: {
        ma_nhom_quyen: ma_nhom_quyen,
      },
      dataType: "json",
      success: function (response) {
        console.log(response);
        $("#ten-nhom-quyen").val(response.name);
        $.each(response.detail, function (index, item) {
          $(`[name="${item.chuc_nang}"][value="${item.hanh_dong}"]`).prop(
            "checked",
            true
          );
        });
        $("#modal-add-role").modal("show");
      },
    });
  });

  $("#update-role-btn").click(function (e) {
    e.preventDefault();
    let roles = getDataForm();
    if ($(".form_role").valid()) {
      if (roles.length != 0) {
        $.ajax({
          type: "post",
          url: "./Role/edit",
          data: {
            id: $("[name='ma_nhom_quyen']").val(),
            name: $("#ten-nhom-quyen").val(),
            roles: roles,
          },
          success: function (response) {
            if (response) {
              loadDataTable();
              $("#modal-add-role").modal("hide");
              Dashmix.helpers("jq-notify", {
                type: "success",
                icon: "fa fa-check me-1",
                message: "Cập nhật nhóm quyền thành công!",
              });
            } else {
              Dashmix.helpers("jq-notify", {
                type: "danger",
                icon: "fa fa-times me-1",
                message: "Cập nhật nhóm quyền thất bại!",
              });
            }
          },
        });
      } else {
        Dashmix.helpers("jq-notify", {
          type: "danger",
          icon: "fa fa-times me-1",
          message: "Vui lòng chọn ít nhất 1 chọn quyền!",
        });
      }
    }
  });

  loadDataTable();
});
