function showData(data) {
  let html = "";
  console.log(data);
  data.forEach((Element) => {
    var totalSeconds = Element["thoi_gian_lam_bai"] || 0;
    var hours = Math.floor(totalSeconds / 3600);
    var minutes = Math.floor((totalSeconds % 3600) / 60);
    var seconds = Math.floor(totalSeconds % 60);
    var formattedTime =
      hours.toString().padStart(2, "0") +
      ":" +
      minutes.toString().padStart(2, "0") +
      ":" +
      seconds.toString().padStart(2, "0");
    html += `<tr>
        <td class="text-center">${Element["ma_nguoi_dung"]}</td>
        <td class="fs-sm d-flex align-items-center">
            <img class="img-avatar img-avatar48 me-3"
                src="./style/media/avatars/${
                  Element["avatar"] == null ? "student.jpg" : Element["avatar"]
                }" alt="${Element["ho_ten"]}">
            <div class="d-flex flex-column">
                <strong class="text-primary">${Element["ho_ten"]}</strong>
                <span class="fw-normal fs-sm text-muted">${
                  Element["email"]
                }</span>
            </div>
        </td>
        <td class="text-center">${
          Element["diem_thi"]
            ? Element["diem_thi"]
            : Element["thoi_gian_vao_thi"]
            ? "(Chưa nộp)"
            : "(Chưa thi)"
        }</td>
        <td class="text-center">${
          Element["thoi_gian_vao_thi"] || "(Chưa thi)"
        }</td>
        <td class="text-center">${formattedTime}</td>
        <td class="text-center">${Element["so_lan_chuyen_tab"] || 0}/${
      Element["so_lan_thoat"] || 0
    }</td>
        <td class="text-center">
            <a class="btn btn-sm btn-alt-secondary show-exam-detail" href="javascript:void(0)" data-bs-toggle="tooltip" aria-label="Xem chi tiết" data-bs-original-title="Xem chi tiết" data-id="${
              Element["ma_kq"] || ""
            }">
                <i class="fa fa-fw fa-eye"></i>
            </a>
            <a class="btn btn-sm btn-alt-secondary print-pdf" href="javascript:void(0)" data-bs-toggle="tooltip" aria-label="In bài làm" data-bs-original-title="In bài làm" data-id="${
              Element["ma_kq"] || ""
            }">
                <i class="fa fa-fw fa-print"></i>
            </a>
        </td>
    </tr>`;
  });
  $("#took_the_exam").html(html);
  $('[data-bs-toggle="tooltip"]').tooltip();
}

const ma_de_thi = document.getElementById("chi_tiet_de_thi").dataset.id;

// Lấy danh sách mã nhóm
const listGroupID = [];
document.querySelectorAll(".filtered-by-group").forEach(function (element) {
  const id = element.dataset.value;
  listGroupID.push(+id);
});
let currentGroupID = listGroupID[0];

$(document).ready(function () {
  $("[data-bs-target='#modal-cau-hoi']").click(function (e) {
    e.preventDefault();
    let ma_de_thi = $(this).data("id");
    $.ajax({
      type: "post",
      url: "./Test/getQuestionOfTestManual",
      data: {
        ma_de_thi: ma_de_thi,
      },
      dataType: "json",
      success: function (response) {
        showListQuestion(response);
      },
    });
  });

  function showListQuestion(questions) {
    let html = ``;
    questions.forEach((question, index) => {
      html += `<div class="question rounded border mb-3 bg-white" id="c${
        index + 1
      }">
        <div class="question-top p-3">
            <p class="question-content fw-bold mb-3">${index + 1}. ${
        question.noi_dung_ch
      }</p>
            <div class="row">`;
      question.cau_tra_loi.forEach((ctl, i) => {
        html += `<div class="col-6 mb-1">
                <p class="mb-1"><b>${String.fromCharCode(i + 65)}.</b> ${
          ctl.noi_dung_tl
        }</p>
            </div>`;
      });
      html += `</div></div></div>`;
    });
    $("#list-question").html(html);
  }

  var ma_de_thi = $("#chi_tiet_de_thi").data("id");

  // Dropdown
  $(".filtered-by-group").click(function (e) {
    e.preventDefault();
    $(".btn-filtered-by-group").text($(this).text());
    currentGroupID = $(this).data("value");
    mainPagePagination.option.ma_nhom_hp =
      currentGroupID == 0 ? listGroupID.slice(1) : currentGroupID;
    resetFilterState();
    renderTableTitleColumns();
    resetSortIcons();
    mainPagePagination.getPagination(
      mainPagePagination.option,
      mainPagePagination.valuePage.curPage
    );
  });

  $(".filtered-by-state").click(function (e) {
    e.preventDefault();
    $(".btn-filtered-by-state").text($(this).text());
    const state = $(this).data("state");
    mainPagePagination.option.filter = state;
    renderTableTitleColumns(state);
    resetSortIcons();

    mainPagePagination.getPagination(
      mainPagePagination.option,
      mainPagePagination.valuePage.curPage
    );
  });

  // Hiển thị đề kiểm tra đáp án + câu trả lời của thí sinh đó
  function showTestDetail(questions) {
    let data = ``;
    questions.forEach((item, index) => {
      let da_dung = item.cau_tra_loi.find((op) => op.la_dap_an == 1);
      data += `<div class="question rounded border mb-3">
            <div class="question-top p-3">
                <p class="question-content fw-bold mb-3">${index + 1}. ${
        item.noi_dung_ch
      } </p>
                <div class="row">`;
      item.cau_tra_loi.forEach((op, i) => {
        data += `<div class="col-6 mb-1">
                <p class="mb-1"><b>${String.fromCharCode(i + 65)}.</b> ${
          op.noi_dung_tl
        }</p></div>`;
      });
      data += `</div></div>`;
      data += `<div class="test-ans bg-primary rounded-bottom py-2 px-3 d-flex align-items-center"><p class="mb-0 text-white me-4">Đáp án của sinh viên:</p>`;
      item.cau_tra_loi.forEach((op, i) => {
        let check =
          item.dap_an_chon == op.ma_cau_tl
            ? op.la_dap_an == 1
              ? "btn-answer-true"
              : "btn-answer-false"
            : "";
        data += `<button class="btn btn-light rounded-pill me-2 btn-answer-question ${check}" for="option-c${index}_${i}">${String.fromCharCode(
          i + 65
        )}</button>`;
      });
      data +=
        da_dung.ma_cau_tl == item.dap_an_chon
          ? `<span class="h2 mb-0 ms-1"><i class="fa fa-check" style="color:#76BB68;"></i></span>`
          : `<span class="h2 mb-0 ms-1"><i class="fa fa-xmark" style="color:#FF5A5F;"></i></span><span class="mx-2 text-white">Đáp án đúng: ${String.fromCharCode(
              item.cau_tra_loi.indexOf(da_dung) + 65
            )}</span>`;
      data += `</div></div>`;
    });
    $("#content-file").html(data);
  }

  $(document).on("click", ".show-exam-detail", function () {
    let ma_kq = $(this).data("id");
    if (ma_kq === "" || mainPagePagination.option.filter === "interrupted") {
      alert("Sinh viên không tham gia thi nên không có kết quả");
    } else {
      $.ajax({
        type: "post",
        url: "./Test/getResultDetail",
        data: {
          ma_kq: ma_kq,
          ma_de_thi: ma_de_thi,
        },
        dataType: "json",
        success: function (response) {
          showTestDetail(response);
        },
      });
      $("#modal-show-test").modal("show");
    }
  });

  function resetSortIcons() {
    document.querySelectorAll(".col-sort").forEach((column) => {
      column.dataset.sortOrder = "default";
    });
  }

  function resetFilterState() {
    mainPagePagination.option.filter = "all";
    $(".btn-filtered-by-state").text("Tất cả");
  }

  function renderTableTitleColumns(state = "all") {
    let html = `
    <th class="text-center col-sort" data-sort-column="ma_nguoi_dung" data-sort-order="default">MSSV</th>
    <th class="col-sort" data-sort-column="ho_ten" data-sort-order="default">Họ tên</th>
    `;

    switch (state) {
      case "all":
      case "present":
        html += `
        <th class="text-center col-sort" data-sort-column="diem_thi" data-sort-order="default">Điểm thi</th>
        <th class="text-center col-sort" data-sort-column="thoi_gian_vao_thi" data-sort-order="default">Thời gian vào thi</th>
        <th class="text-center col-sort" data-sort-column="thoi_gian_lam_bai" data-sort-order="default">Thời gian thi</th>
        <th class="text-center col-sort" data-sort-column="so_lan_chuyen_tab" data-sort-order="default">Tab/Thoát</th>
        `;
        break;
      case "absent":
        html += `
        <th class="text-center">Điểm thi</th>
        <th class="text-center">Thời gian vào thi</th>
        <th class="text-center">Thời gian thi</th>
        <th class="text-center">Tab/Thoát</th>
        `;
        break;
      case "interrupted":
        html += `
        <th class="text-center">Điểm thi</th>
        <th class="text-center col-sort" data-sort-column="thoi_gian_vao_thi" data-sort-order="default">Thời gian vào thi</th>
        <th class="text-center">Thời gian thi</th>
        <th class="text-center">Tab/Thoát</th>
        `;
        break;
      default:
    }
    html += `
    <th class="text-center">Hành động</th>
    `;
    $(".table-col-title").html(html);
  }

  $(".table-col-title").click(function (e) {
    if (!e.target.classList.contains("col-sort")) {
      return;
    }
    const column = e.target.dataset.sortColumn;

    switch (mainPagePagination.option.filter) {
      case "absent":
        switch (column) {
          case "diem_thi":
          case "thoi_gian_vao_thi":
          case "thoi_gian_lam_bai":
          case "so_lan_chuyen_tab":
            return;
          default:
        }
        break;
      case "interrupted":
        switch (column) {
          case "diem_thi":
          case "thoi_gian_lam_bai":
          case "so_lan_chuyen_tab":
            return;
          default:
        }
        break;
      default:
    }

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

  $(document).on("click", ".print-pdf", function () {
    const ma_kq = $(this).data("id");
    if (!ma_kq) {
      alert("Thí sinh này không tham gia thi nên không có kết quả!");
      return;
    }

    // Hiển thị loading trong khi chờ xử lý
    const $button = $(this);
    const originalHtml = $button.html();
    $button.html('<i class="fa fa-spinner fa-spin"></i> Đang tạo PDF...');
    $button.prop("disabled", true);

    $.ajax({
      url: `./Test/exportPdf/${ma_kq}`,
      method: "POST",
      dataType: "text", // Nhận dữ liệu dạng text (base64)
      beforeSend: function () {
        // Có thể thêm hiệu ứng loading ở đây
      },
      success: function (response) {
        try {
          // Chuyển đổi base64 sang Uint8Array
          const binaryString = atob(response);
          const binaryLen = binaryString.length;
          const bytes = new Uint8Array(binaryLen);

          for (let i = 0; i < binaryLen; i++) {
            bytes[i] = binaryString.charCodeAt(i);
          }

          // Tạo blob và URL
          const blob = new Blob([bytes], { type: "application/pdf" });
          const url = URL.createObjectURL(blob);

          // Tạo link tải xuống
          const a = document.createElement("a");
          a.href = url;
          a.download = `ket_qua_thi_${ma_kq}.pdf`; // Thêm mã kết quả vào tên file
          document.body.appendChild(a);
          a.click();

          // Dọn dẹp
          setTimeout(() => {
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
          }, 100);
        } catch (error) {
          console.error("Lỗi khi xử lý PDF:", error);
          alert("Có lỗi xảy ra khi tạo file PDF. Vui lòng thử lại.");
        }
      },
      error: function (xhr, status, error) {
        console.error("AJAX Error:", status, error);
        alert("Không thể tải kết quả. Vui lòng thử lại sau.");
      },
      complete: function () {
        // Khôi phục trạng thái ban đầu của nút
        $button.html(originalHtml);
        $button.prop("disabled", false);
      },
    });
  });
  $("#export_excel").click(function () {
    let ma_nhom_hp = $(".filtered-by-group.active").data("value");
    let ds = mainPagePagination.option.ma_nhom_hp;
    console.log(ma_nhom_hp);
    console.log(ds);
    $.ajax({
      method: "post",
      url: "./Test/exportExcel",
      dataType: "json",
      data: {
        ma_de_thi: ma_de_thi,
        ma_nhom_hp: ma_nhom_hp,
        ds: ds,
      },
      success: function (response) {
        var $a = $("<a>");
        $a.attr("href", response.file);
        $("body").append($a);
        $a.attr("download", "Kết quả bài thi.xls");
        $a[0].click();
        $a.remove();
      },
    });
  });
});

$(".filtered-by-group").click(function (e) {
  e.preventDefault();
  $(".filtered-by-group.active").removeClass("active");
  $(this).addClass("active");
  $(".chart-container").html('<canvas id="myChart"></canvas>');
  getStatictical();
});

$(".filtered-by-static").click(function (e) {
  e.preventDefault();
  $(".filtered-by-static.active").removeClass("active");
  $(this).addClass("active");
  $(".chart-container").html('<canvas id="myChart"></canvas>');
  getStatictical();
});

function getStatictical() {
  $.ajax({
    type: "post",
    url: "./Test/getStatictical",
    data: {
      ma_de_thi: ma_de_thi,
      ma_nhom_hp: $(".filtered-by-static.active").data("id"),
    },
    dataType: "json",
    success: function (response) {
      $("#da_nop").text(response.da_nop_bai);
      $("#chua_nop").text(response.chua_nop_bai);
      $("#khong_thi").text(response.khong_thi);
      $("#diem_trung_binh").text(response.diem_trung_binh);
      $("#diem_duoi_1").text(response.thong_ke_diem[0]);
      $("#diem_duoi_5").text(
        response.thong_ke_diem[0] +
          response.thong_ke_diem[1] +
          response.thong_ke_diem[2] +
          response.thong_ke_diem[3] +
          response.thong_ke_diem[4]
      );
      $("#diem_lon_5").text(
        response.thong_ke_diem[5] +
          response.thong_ke_diem[6] +
          response.thong_ke_diem[7] +
          response.thong_ke_diem[8] +
          response.thong_ke_diem[9]
      );
      $("#diem_cao_nhat").text(response.diem_cao_nhat);
      showChart(response.thong_ke_diem);
    },
  });
}

getStatictical();

function showChart(data) {
  // Thiết lập các nhãn cho biểu đồ
  const labels = [
    "<= 1",
    "<= 2",
    "<= 3",
    "<= 4",
    "<= 5",
    "<= 6",
    "<= 7",
    "<= 8",
    "<= 9",
    "<= 10",
  ];

  // Thiết lập các tùy chọn cho biểu đồ
  const options = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        position: "bottom",
      },
      title: {
        display: true,
        text: "Thống kê điểm thi",
        font: {
          size: 20,
          weight: "normal",
          family: "Inter",
        },
      },
    },
  };
  // Vẽ biểu đồ dạng pie
  const ctx = document.getElementById("myChart").getContext("2d");
  const chart = new Chart(ctx, {
    type: "bar",
    data: {
      labels: labels,
      datasets: [
        {
          label: "Số lượng sinh viên",
          data: data,
          backgroundColor: "rgba(6, 101, 208, 1)",
          borderColor: "rgba(6, 101, 208, 1)",
          borderWidth: 1,
        },
      ],
    },
    options: options,
  });
}
// Pagination
const mainPagePagination = new Pagination();
mainPagePagination.option.controller = "Test";
mainPagePagination.option.model = "ResultTestModel";
mainPagePagination.option.ma_de_thi = ma_de_thi;
mainPagePagination.option.ma_nhom_hp = listGroupID.slice(1);
mainPagePagination.option.limit = 10;
mainPagePagination.option.filter = "all";
mainPagePagination.getPagination(
  mainPagePagination.option,
  mainPagePagination.valuePage.curPage
);
