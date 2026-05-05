Dashmix.helpersOnLoad(["jq-select2"]);

$(document).ready(function () {
  let groups = [];
  let mode = 1;
  $(".btn-join-group").on("click", function () {
    $.ajax({
      type: "post",
      url: "./Student/joinGroup",
      data: {
        ma_moi: $("#ma_moi").val(),
      },
      dataType: "json",
      success: function (response) {
        if (response == 0) {
          Dashmix.helpers("jq-notify", {
            type: "danger",
            icon: "fa fa-times me-1",
            message: "Mã mời không hợp lệ !",
          });
        } else if (response == 1) {
          Dashmix.helpers("jq-notify", {
            type: "danger",
            icon: "fa fa-times me-1",
            message: "Bạn đã tham gia nhóm này !",
          });
        } else {
          $("#modal-join-group").modal("hide");
          groups.push(response);
          showListGroup(groups);
          Dashmix.helpers("jq-notify", {
            type: "success",
            icon: "fa fa-check me-1",
            message: "Tham gia nhóm thành công !",
          });
        }
      },
    });
  });

  function loadDataGroups(hien_thi) {
    $.ajax({
      type: "post",
      url: "./Student/loadDataGroups",
      data: {
        hien_thi: hien_thi,
      },
      dataType: "json",
      success: function (data) {
        groups = data;
        showListGroup(data);
      },
    });
  }

  loadDataGroups(mode);

  function showListGroup(groups) {
    let html = ``;
    if (groups.length == 0) {
      html += `
      <div class="text-center"> 
      <p class="fs-sm mt-5">Chưa có nhóm học phần nào</p>
      <img src="./style/media/photos/no-data.png"  alt="">
</div>`;
    } else {
      groups.forEach((group, index) => {
        let btn_hide =
          group.hien_thi == 1
            ? `<a class="dropdown-item btn-hide-group" data-id="${group.ma_nhom_hp}" href="javascript:void(0)"><i class="nav-main-link-icon fa-regular fa-eye-slash me-2 text-dark"></i> Ẩn nhóm</a>`
            : `<a class="dropdown-item btn-unhide-group" data-id="${group.ma_nhom_hp}" href="javascript:void(0)"><i class="nav-main-link-icon fa-regular fa-eye me-2 text-dark"></i> Hiển thị nhóm</a>`;
        html += `<div class="col-md-6 col-xl-4">
                    <div class="block block-rounded h-100 mb-0">
                        <div class="block-header">
                            <div class="flex-grow-1 text-muted fs-sm fw-semibold">
                                <img class="img-avatar img-avatar32 img-avatar-thumb me-2" src="./style/media/avatars/${
                                  group.avatar ? group.avatar : "student.jpg"
                                }">
                                <span>${group.ho_ten}</span>
                            </div>
                            <div class="block-options">
                                <div class="dropdown">
                                    <button type="button" class="btn btn-alt-secondary dropdown-toggle module__dropdown"
                                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="si si-settings"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        ${btn_hide}
                                        <a class="dropdown-item btn-delete-group" data-id="${
                                          group.ma_nhom_hp
                                        }" href="javascript:void(0)">
                                            <i class="si si-logout me-2 fa-fw icon-dropdown-item"></i> 
                                            Thoát nhóm
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="block-content bg-body-light text-center">
                            <h3 class="fs-4 mb-3">
                                <a href="javascript:void(0)" class="link-fx">${
                                  group.ten_hoc_phan
                                }</a>
                            </h3>
                            <h5 class="text-muted mb-3" style="font-size:13px">NĂM HỌC ${
                              group.nam_hoc
                            } - HỌC KỲ ${group.hoc_ky}</h5>
                            <div class="push">
                                <span class="badge bg-info text-uppercase fw-bold py-2 px-3">${
                                  group.ten_nhom_hp
                                }</span>
                            </div>
                        </div>
                        <div class="block-content block-content-full">
                            <div class="row g-sm">
                                <div class="col-12">
                                    <button class="btn w-100 btn-alt-secondary btn-view-group" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample"
                                    aria-controls="offcanvasExample" data-id="${
                                      group.ma_nhom_hp
                                    }" data-index="${index}">
                                        <i class="fa fa-eye me-1 opacity-50"></i> Xem nhóm
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;
      });
    }
    $("#list-groups").html(html);
  }

  $(document).on("click", ".btn-view-group", function () {
    let ma_nhom_hp = $(this).data("id");
    let index = $(this).data("index");
    $(".offcanvas-title").text(
      `${groups[index].ten_hoc_phan} - NH${groups[index].nam_hoc} - HK${groups[index].hoc_ky} - ${groups[index].ten_nhom_hp}`
    );
    loadDataTest(ma_nhom_hp);
    loadDataFriend(ma_nhom_hp);
    loadDataAnnounce(ma_nhom_hp);
  });

  function showListTest(tests) {
    let html = ``;
    if (tests.length != 0) {
      const format = new Intl.DateTimeFormat(navigator.language, {
        year: "numeric",
        month: "2-digit",
        day: "2-digit",
        hour: "2-digit",
        minute: "2-digit",
      });
      tests.forEach((test) => {
        const open = new Date(test.thoi_gian_bat_dau);
        const close = new Date(test.thoi_gian_ket_thuc);
        let color = "";
        if (test.diem_thi) {
          color = "primary";
        } else {
          const now = Date.now();
          if (now < +open) {
            color = "secondary";
          } else if (now >= +open && now <= +close) {
            color = "success";
          } else {
            color = "danger";
          }
        }
        html += `<div class="block block-rounded block-fx-pop mb-2">
                    <div class="block-content block-content-full border-start border-3 border-${color}">
                        <div class="d-md-flex justify-content-md-between align-items-md-center">
                            <div class="p-1 p-md-2">
                                <h3 class="h4 fw-bold mb-3">
                                    <a href="./Test/start/${
                                      test.ma_de_thi
                                    }" class="text-dark link-fx">${
          test.ten_de_thi
        }</a>
                                </h3>
                                <p class="fs-sm text-muted mb-0">
                                    <i class="fa fa-clock me-1"></i> Diễn ra từ <span>${format.format(
                                      open
                                    )}</span> đến <span>${format.format(
          close
        )}</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>`;
      });
    } else {
      html += `<p class="text-center">Chưa có đề thi...</p>`;
    }
    $(".list-test").html(html);
  }

  function showAnnouncement(announces) {
    let html = "";
    if (announces.length != 0) {
      announces.forEach((announce) => {
        html += `
                <li>
                <a class="d-flex text-dark py-2" href="javascript:void(0)">
                    <div class="flex-shrink-0 mx-3">
                        <img class="img-avatar img-avatar48" src="./style/media/avatars/${
                          announce.avatar == null
                            ? "student.jpg"
                            : announce.avatar
                        }" alt="">
                    </div>
                    <div class="flex-grow-1 fs-sm pe-2">
                    <div class="fw-semibold text-primary">${
                      announce.ho_ten
                    } (${formatDate(announce.thoi_gian_tao)})</div>
                        <div class="fw-semibold">${announce.noi_dung_tb}</div>
                    </div>
                </a>
            </li>
                `;
      });
    } else {
      html += `<p class="text-center">Không có thông báo</p>`;
    }
    $(".list-announce").html(html);
  }

  function loadDataTest(ma_nhom_hp) {
    $.ajax({
      type: "post",
      url: "./Test/getTestsGroupWithUserResult",
      data: {
        ma_nhom_hp: ma_nhom_hp,
      },
      dataType: "json",
      success: function (response) {
        showListTest(response);
      },
    });
  }

  function loadDataFriend(ma_nhom_hp) {
    $.ajax({
      type: "post",
      url: "./Student/getFriendList",
      data: {
        ma_nhom_hp: ma_nhom_hp,
      },
      dataType: "json",
      success: function (response) {
        showListFriend(response);
      },
    });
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
        console.log(response);
        showAnnouncement(response);
      },
    });
  }

  function showListFriend(friends) {
    let html = ``;
    if (friends.length != 0) {
      friends.forEach((friend) => {
        html += `<li>
                    <div class="d-flex py-2 align-items-center">
                        <div class="flex-shrink-0 mx-3 overlay-container">
                            <img class="img-avatar img-avatar48" src="./style/media/avatars/${
                              friend.avatar == null
                                ? "student.jpg"
                                : friend.avatar
                            }" alt="">
                        </div>
                        <div class="fw-semibold">${friend.ho_ten}</div>
                    </div>
                </li>`;
      });
    } else {
      html += `<p class="text-center">Chưa có bạn học nào.</p>`;
    }
    $(".list-friends").html(html);
  }

  $(".filter-search").click(function (e) {
    e.preventDefault();
    mode = $(this).data("id");
    $(".btn-filter").text($(this).text());
    loadDataGroups(mode);
  });

  $("#form-search-group").on("input", function () {
    let content = $(this).val().toLowerCase();
    let result = groups.filter(
      (item) =>
        item.ma_hoc_phan.toLowerCase().includes(content) ||
        item.ten_hoc_phan.toLowerCase().includes(content) ||
        item.ten_nhom_hp.toLowerCase().includes(content)
    );
    showListGroup(result);
  });

  $(document).on("click", ".btn-hide-group", function () {
    let ma_nhom_hp = $(this).data("id");
    actionHide(ma_nhom_hp, 0, "Ẩn nhóm thành công");
  });

  $(document).on("click", ".btn-unhide-group", function () {
    let ma_nhom_hp = $(this).data("id");
    actionHide(ma_nhom_hp, 1, "Hiển thị nhóm thành công");
  });

  function actionHide(ma_nhom_hp, value, message) {
    $.ajax({
      type: "post",
      url: "./Student/hide",
      data: {
        ma_nhom_hp: ma_nhom_hp,
        gia_tri: value,
      },
      success: function (response) {
        if (response) {
          let index = groups.findIndex((item) => item.ma_nhom_hp == ma_nhom_hp);
          groups.splice(index, 1);
          showListGroup(groups);
          Dashmix.helpers("jq-notify", {
            type: "success",
            icon: "fa fa-check me-1",
            message: message,
          });
        }
      },
    });
  }

  $(document).on("click", ".btn-delete-group", function () {
    const swalWithBootstrapButtons = Swal.mixin({
      customClass: {
        confirmButton: "btn btn-success me-2",
        cancelButton: "btn btn-danger",
      },
      buttonsStyling: false,
    });

    swalWithBootstrapButtons
      .fire({
        title: "Cảnh báo !!",
        text: "Bán có chắc muốn thoát nhóm này ?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Có, tôi chắc chắn",
        cancelButtonText: "Hủy",
      })
      .then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            type: "post",
            url: "./Student/delete",
            data: {
              ma_nhom_hp: $(this).data("id"),
            },
            success: function (response) {
              if (response) {
                swalWithBootstrapButtons.fire(
                  "Thành công !",
                  "Bạn đã thoát khỏi nhóm học phần này",
                  "success"
                );
                loadDataGroups(mode);
              }
            },
          });
        }
      });
  });
});
