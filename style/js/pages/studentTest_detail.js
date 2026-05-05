$(document).ready(function () {
  $("#start-test").click(function (e) {
    let ma_de_thi = $(this).data("id");
    e.preventDefault();
    $.ajax({
      type: "post",
      url: "./Test/startTest",
      data: {
        ma_de_thi: ma_de_thi,
      },
      dataType: "json",
      success: function (response) {
        if (response) {
          location.href = `./Test/taketest/${ma_de_thi}`;
        } else {
          Dashmix.helpers("jq-notify", {
            type: "danger",
            icon: "fa fa-times me-1",
            message: "Có lỗi gì đó xảy ra!",
          });
        }
      },
    });
  });

  $(document).on("click", "#show-exam-detail", function () {
    $("#modal-show-test").modal("show");
    let ma_kq = $(this).data("id");
    $.ajax({
      type: "post",
      url: "./Test/getResultDetail",
      data: {
        ma_kq: ma_kq,
      },
      dataType: "json",
      success: function (response) {
        console.log(response);
        showTestDetail(response);
      },
    });
  });

  // Hiển thị đề kiểm tra đáp án + câu trả lời của thí sinh đó + đáp án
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
      data += `<div class="test-ans bg-primary rounded-bottom py-2 px-3 d-flex align-items-center"><p class="mb-0 text-white me-4">Đáp án của bạn:</p>`;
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
        da_dung != null && da_dung.ma_cau_tl == item.dap_an_chon
          ? `<span class="h2 mb-0 ms-1"><i class="fa fa-check" style="color:#76BB68;"></i></span>`
          : `<span class="h2 mb-0 ms-1"><i class="fa fa-xmark" style="color:#FF5A5F;"></i></span><span class="mx-2 text-white">Đáp án đúng: ${String.fromCharCode(
              item.cau_tra_loi.indexOf(da_dung) + 65
            )}</span>`;
      data += `</div></div>`;
    });
    $("#content-file").html(data);
  }

  // hiển thị bài làm và đáp án của sinh viên
  $(document).on("click", "#show-exam", function () {
    $("#modal-show-test").modal("show");
    let ma_kq = $(this).data("id");
    $.ajax({
      type: "post",
      url: "./Test/getResultDetail",
      data: {
        ma_kq: ma_kq,
      },
      dataType: "json",
      success: function (response) {
        console.log(response);
        showTest(response);
      },
    });
  });

  function showTest(questions) {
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
      data += `<div class="test-ans bg-primary rounded-bottom py-2 px-3 d-flex align-items-center"><p class="mb-0 text-white me-4">Đáp án của bạn:</p>`;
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
        da_dung != null && da_dung.ma_cau_tl == item.dap_an_chon
          ? `<span class="h2 mb-0 ms-1"><i class="fa fa-check" style="color:#76BB68;"></i></span>`
          : `<span class="h2 mb-0 ms-1"><i class="fa fa-xmark" style="color:#FF5A5F;"></i></span><span class="mx-2 text-white"</span>`;
      data += `</div></div>`;
    });
    $("#content-file").html(data);
  }
});
