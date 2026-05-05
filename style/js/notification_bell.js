let role = [];
$.getJSON("./Account/getRole", function (data, textStatus, jqXHR) {
  role = data;
});

$(document).ajaxStop(function () {
  $("[data-role]").each(function () {
    if (
      role[`${$(this).data("role")}`] === undefined ||
      !role[`${$(this).data("role")}`].includes($(this).data("action"))
    ) {
      $(this).remove();
    } else {
      $(this).addClass("show");
    }
  });
  $(".col-action").each(function () {
    if ($(this).children().length == 0) {
      $(this).remove();
    }
  });
  $(".col-header-action").each(function () {
    if ($(this).closest("table").find(".col-action").length != 0) {
      $(this).show();
    }
  });
});

$(document).ready(function () {
  $(".btn-show-notifications").on("click", function (e) {
    e.preventDefault();
    $.ajax({
      type: "post",
      url: "./Notification/getNotifications",
      dataType: "json",
      success: function (data) {
        showListNotifications(data);
      },
    });
  });

  function showListNotifications(notifications) {
    let html = "";
    if (notifications.length != 0) {
      notifications.forEach((notification) => {
        const thoi_gian_tao = new Date(notification.thoi_gian_tao);
        let displayDate;
        if (dateIsValid(thoi_gian_tao)) {
          displayDate = formatDate(thoi_gian_tao);
        }
        html += `
                <li>
                    <a class="d-flex text-dark py-2" href="javascript:void(0)">
                        <div class="flex-shrink-0 mx-3">
                            <img class="img-avatar img-avatar48" src="./style/media/avatars/${
                              notification.avatar == null
                                ? `student.jpg`
                                : notification.avatar
                            }" alt="">
                        </div>
                        <div class="flex-grow-1 fs-sm pe-2">
                            <div class="truncate truncate--3"><span class="fw-semibold">${
                              notification.ho_ten
                            }</span> đã gửi một thông báo đến học phần <span class="fw-semibold">${
          notification.ten_hoc_phan + " - " + notification.ten_nhom_hp
        }</span>: ${notification.noi_dung_tb}${
          notification.noi_dung_tb.endsWith(".") ? "" : "."
        }</div>
                            <div class="text-muted">${
                              displayDate || notification.thoi_gian_tao
                            }</div>
                        </div>
                    </a>
                </li>
                `;
      });
    } else {
      html += `<p class="text-center">Không có thông báo</p>`;
    }
    $(".list-notifications").html(html);
  }

  function dateIsValid(date) {
    return !Number.isNaN(new Date(date).getTime());
  }

  function formatDate(date) {
    const calcDaysPassed = (date1, date2) =>
      Math.round(Math.abs((date2 - date1) / (1000 * 60 * 60 * 24)));

    const daysPassed = calcDaysPassed(date, new Date());
    if (daysPassed === 0) return "Hôm nay";
    if (daysPassed === 1) return "Hôm qua";
    if (daysPassed <= 7) return `${daysPassed} ngày trước`;

    return new Intl.DateTimeFormat(navigator.language, {
      year: "numeric",
      month: "2-digit",
      day: "2-digit",
      hour: "2-digit",
      minute: "2-digit",
    }).format(date);
  }
});
