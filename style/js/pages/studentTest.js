$(document).ready(function () {
  let questions = [];
  const ma_de_thi = $("#de_thi_content").data("id");
  const de_thi = "de_thi" + ma_de_thi;
  const cau_tra_loi = "cau_tra_loi" + ma_de_thi;
  function getQuestion() {
    return $.ajax({
      type: "post",
      url: "./Test/getQuestion",
      data: {
        ma_de_thi: ma_de_thi,
      },
      dataType: "json",
      success: function (response) {
        console.log(response);
        questions = response;
      },
    });
  }

  function showListQuestion(questions, answers) {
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
      html += `</div></div><div class="test-ans bg-primary rounded-bottom py-2 px-3 d-flex align-items-center"><p class="mb-0 text-white me-4">Chọn đáp án:</p><div>`;
      question.cau_tra_loi.forEach((ctl, i) => {
        let check =
          answers[index].cau_tra_loi == ctl.ma_cau_tl ? "checked" : "";
        html += `<input type="radio" class="btn-check" name="options-c${
          index + 1
        }" id="ctl-${ctl.ma_cau_tl}" autocomplete="off" data-index="${
          index + 1
        }" data-ma_cau_tl="${ctl.ma_cau_tl}" ${check}>
                    <label class="btn btn-light rounded-pill me-2 btn-answer" for="ctl-${
                      ctl.ma_cau_tl
                    }">${String.fromCharCode(i + 65)}</label>`;
      });
      html += `</div></div></div>`;
    });
    $("#list-question").html(html);
  }

  function showBtnSideBar(questions, answers) {
    let html = ``;
    questions.forEach((q, i) => {
      let isActive = answers[i].cau_tra_loi == 0 ? "" : " active";
      html += `<li class="answer-item p-1"><a href="javascript:void(0)" class="answer-item-link btn btn-outline-primary w-100 btn-sm${isActive}" data-index="${
        i + 1
      }">${i + 1}</a></li>`;
    });
    $(".answer").html(html);
  }

  function initListAnswer(questions) {
    let listAns = questions.map((item) => {
      let itemAns = {};
      itemAns.ma_cau_hoi = item.ma_cau_hoi;
      itemAns.cau_tra_loi = 0;
      return itemAns;
    });
    return listAns;
  }

  function changeAnswer(index, dap_an) {
    let listAns = JSON.parse(localStorage.getItem(cau_tra_loi));
    listAns[index].cau_tra_loi = dap_an;
    localStorage.setItem(cau_tra_loi, JSON.stringify(listAns));
  }

  $.when(getQuestion()).done(function () {
    if (localStorage.getItem(de_thi) == null) {
      localStorage.setItem(de_thi, JSON.stringify(questions));
    }
    if (localStorage.getItem(cau_tra_loi) == null) {
      localStorage.setItem(
        cau_tra_loi,
        JSON.stringify(initListAnswer(questions))
      );
    }

    let listQues = JSON.parse(localStorage.getItem(de_thi));
    let listAns = JSON.parse(localStorage.getItem(cau_tra_loi));
    showListQuestion(listQues, listAns);
    showBtnSideBar(listQues, listAns);
  });

  $(document).on("click", ".btn-check", function () {
    let ques = $(this).data("index");
    $(`[data-index='${ques}']`).addClass("active");
    changeAnswer(ques - 1, $(this).data("ma_cau_tl"));
  });

  $(document).on("click", ".answer-item-link", function () {
    let ques = $(this).data("index");
    document.getElementById(`c${ques}`).scrollIntoView();
  });

  $("#btn-nop-bai").click(function (e) {
    e.preventDefault();
    Swal.fire({
      title: "<p class='fs-3 mb-0'>Bạn chắc chắn muốn nộp bài ?</p>",
      html: "<p class='text-muted fs-6 text-start mb-0 text-center'>Lưu ý: Sau khi xác nhận nộp bài, bạn sẽ không thể sửa lại bài thi của mình nữa.</p>",
      icon: "info",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Có, tôi chắc chắn",
      cancelButtonText: "Huỷ",
    }).then((result) => {
      if (result.isConfirmed) {
        nop_bai();
      }
    });
  });

  function nop_bai() {
    let de_thiCheck = $("#de_thi_content").data("id");
    let thoi_gian_thi = new Date();
    $.ajax({
      type: "post",
      url: "./Test/submit",
      data: {
        listCauTraLoi: JSON.parse(localStorage.getItem(cau_tra_loi)),
        thoi_gian_lam_bai: thoi_gian_thi,
        ma_de_thi: de_thiCheck,
      },
      success: function (response) {
        localStorage.removeItem(cau_tra_loi);
        localStorage.removeItem(de_thi);
        location.href = `./Test/start/${ma_de_thi}`;
      },
      error: function (response) {
        localStorage.removeItem(cau_tra_loi);
        localStorage.removeItem(de_thi);
        location.href = `./Test/start/${ma_de_thi}`;
      },
    });
  }

  $("#btn-thoat").click(function (e) {
    e.preventDefault();
    Swal.fire({
      title: "Bạn chắc chắn muốn thoát?",
      html: "<p class='text-muted fs-6 text-start mb-0 text-center'>Lưu ý: Sau khi thoát bạn vẫn có thể vào lại bài thi. Hệ thống sẽ lưu số lần thoát của bạn.</p>",
      icon: "question",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Có, tôi chắc chắn",
      cancelButtonText: "Huỷ",
    }).then((result) => {
      if (result.isConfirmed) {
        // Gửi số lần thoát đến máy chủ
        $.ajax({
          type: "POST",
          url: "./Test/slThoat",
          data: {
            ma_de_thi: ma_de_thi,
          },
          success: function (response) {
            console.log("Số lần thoát đã được cập nhật:", response);
            location.href = `./Test/start/${ma_de_thi}`; // Chuyển hướng đến URL mới
          },
          error: function (error) {
            console.error("Lỗi khi lưu số lần thoát:", error);
            location.href = `./Test/start/${ma_de_thi}`; // Chuyển hướng dù có lỗi
          },
        });
      }
    });
  });

  var endTime = -1;
  getTimeTest();

  function getTimeTest() {
    let de_thi = $("#de_thi_content").data("id");
    $.ajax({
      type: "post",
      url: "./Test/getTimeTest",
      data: {
        de_thi: de_thi,
      },
      success: function (response) {
        endTime = new Date(response).getTime();
        let curTime = new Date().getTime();
        if (curTime > endTime) {
          localStorage.removeItem(cau_tra_loi);
          localStorage.removeItem(de_thi);
          location.href = `./Test/start/${ma_de_thi}`;
        } else {
          $.ajax({
            type: "post",
            url: "./Test/getTimeEndTest",
            data: {
              de_thi: de_thi,
            },
            success: function (responseEnd) {
              let endTimeTest = new Date(responseEnd).getTime();
              if (endTimeTest < endTime) {
                endTime = endTimeTest;
              }
            },
          });
          countDown();
        }
      },
    });
  }

  function countDown() {
    var x = setInterval(function () {
      var now = new Date().getTime();
      var distance = endTime - now;
      var hours = Math.floor(
        (distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)
      );
      if (hours < 10) hours = "0" + hours;
      var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
      if (minutes < 10) minutes = "0" + minutes;
      var seconds = Math.floor((distance % (1000 * 60)) / 1000);
      if (seconds < 10) seconds = "0" + seconds;
      $("#timer").html(hours + ":" + minutes + ":" + seconds);
      if (distance <= 1000 && distance >= 0) {
        nop_bai();
        clearInterval(x);
      }
    }, 1000);
  }

  $(window).on("beforeunload", function () {
    let curTime = new Date().getTime();
    if (curTime > endTime) {
      localStorage.removeItem(cau_tra_loi);
      localStorage.removeItem(de_thi);
      location.href = `./Test/start/${ma_de_thi}`;
    } else {
      countDown();
    }
  });

  //Sự kiện này sẽ kích hoạt khi người dùng chuyển tab hoặc giảm kích thước trình duyệt.
  $(window).on("blur", function () {
    $.ajax({
      type: "post",
      url: "./Test/chuyentab",
      data: {
        ma_de_thi: $("#de_thi_content").data("id"),
      },
      success: function (response) {
        if (response == 1) {
          nop_bai();
        }
      },
    });
  });
});
