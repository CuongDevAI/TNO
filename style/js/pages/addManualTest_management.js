// Cắt tham số url
let url = location.href.split("/");
let ma_de_thi = url[url.length - 1];
// Thông tin đề thi
let infoTest;
// Khởi tạo mảng câu hỏi của đề thi
let arrQuestion = [];
// Khởi tạo mảng danh sách câu hỏi lấy từ db
let questions = [];
// Khởi tạo tổng số trang
let totalpage = 0;
let currentQuestionLists;
function getAnswerListForQuestion(questions) {
  if (questions.length == 0) {
    $("#list-question").html(`<p class="text-center">Không có câu hỏi</p>`);
    return;
  }
  showListQuestion(questions);

  const arrMaCauHoi = questions.map((question) => +question.ma_cau_hoi);
  $.ajax({
    type: "post",
    url: "./Question/getAnswersForMultipleQuestions",
    data: {
      questions: arrMaCauHoi,
    },
    dataType: "json",
    success: function (answers) {
      // Gắn các câu trả lời vào tương ứng ma_cau_hoi
      currentQuestionLists = questions.map((question) => {
        const { ma_cau_hoi } = question;
        return {
          ...question,
          cau_tra_loi: answers
            .filter((answer) => answer.ma_cau_hoi === ma_cau_hoi)
            .map(({ ma_cau_tl, noi_dung_tl, la_dap_an }) => ({
              ma_cau_tl,
              ma_cau_hoi,
              noi_dung_tl,
              la_dap_an,
            })),
        };
      });
    },
    error: function (err) {
      console.error(err.responseText);
    },
  });
}

function showListQuestion(questions) {
  let html = ``;
  if (questions.length != 0) {
    questions.forEach((question, index) => {
      let do_kho_text = ["", "Dễ", "TB", "Khó"];
      let check =
        arrQuestion.findIndex(
          (item) => item.ma_cau_hoi == question.ma_cau_hoi
        ) != -1
          ? "checked"
          : "";
      html += `<li class="list-group-item d-flex">
                <div class="form-check">
                    <input class="form-check-input item-question" style="cursor: pointer;" type="checkbox" id="q-${
                      question.ma_cau_hoi
                    }" data-id="${
        question.ma_cau_hoi
      }" data-index="${index}" ${check}>
                    <label class="form-check-label text-muted" for="q-${
                      question.ma_cau_hoi
                    }" style="word-break: break-all;">${
        question.noi_dung_ch
      }</label>
                </div>
                <span class="badge rounded-pill bg-dark m-1 float-end h-100">${
                  do_kho_text[question.do_kho]
                }</span>
            </li>`;
    });
  } else {
    html += `<p class="text-center">Không có câu hỏi</p>`;
  }
  $("#list-question").html(html);
}

function getInfoTest() {
  return $.ajax({
    type: "post",
    url: "./Test/getDetail",
    data: {
      ma_de_thi: ma_de_thi,
    },
    dataType: "json",
    success: function (data) {
      console.log(data);
      infoTest = data;
    },
  });
}

function getQuestionOfTest() {
  return $.ajax({
    type: "post",
    url: "./Test/getQuestionOfTestManual",
    data: { ma_de_thi: ma_de_thi },
    dataType: "json",
    success: function (response) {
      console.log(response);
      arrQuestion = response;
    },
  });
}

// Đợi khi ajax getInfoTest() thực hiện hoàn tất
$.when(getInfoTest(), getQuestionOfTest()).done(function () {
  $("#name-test").text(infoTest.ten_de_thi);
  $("#test-time").text(infoTest.thoi_gian_thi);
  let slgioihan = [
    0,
    infoTest.so_cau_de,
    infoTest.so_cau_tb,
    infoTest.so_cau_kho,
  ];
  let arr_slch = countQuantityLevel(arrQuestion);

  showListQuestionOfTest(arrQuestion);
  displayQuantityQuestion();

  function countQuantityLevel(arrQuestion) {
    let result = [0, 0, 0, 0];
    arrQuestion.forEach((question) => {
      result[`${question.do_kho}`]++;
    });
    return result;
  }

  function displayQuantityQuestion() {
    $("#slcaude").text(arr_slch[1]);
    $("#ttcaude").text(infoTest.so_cau_de);
    $("#slcautb").text(arr_slch[2]);
    $("#ttcautb").text(infoTest.so_cau_tb);
    $("#slcaukho").text(arr_slch[3]);
    $("#ttcaukho").text(infoTest.so_cau_kho);
  }

  // Xử lý sự kiện change trên ô input câu hỏi
  $(document).on("click", ".item-question", function () {
    const id = +$(this).data("id");
    const question = currentQuestionLists.find(
      (question) => question.ma_cau_hoi == id
    );
    if ($(this).prop("checked") == true) {
      if (arr_slch[`${question.do_kho}`] < slgioihan[`${question.do_kho}`]) {
        arrQuestion.push(question);
        arr_slch[`${question.do_kho}`]++;
        displayQuantityQuestion();
        showListQuestionOfTest(arrQuestion);
      } else {
        $(this).prop("checked", false);
        Dashmix.helpers("jq-notify", {
          type: "danger",
          icon: "fa fa-times me-1",
          message: "Số lượng câu hỏi ở mức độ này đã đủ!",
        });
      }
    } else {
      let i = arrQuestion.findIndex((q) => q.ma_cau_hoi == id);
      arrQuestion.splice(i, 1);
      arr_slch[`${question.do_kho}`]--;
      displayQuantityQuestion();
      showListQuestionOfTest(arrQuestion);
    }
  });

  // Hiển thị preview bên phải
  function showListQuestionOfTest(questions) {
    let html = ``;
    if (questions.length == 0) {
      html += `<p class="text-center">Chưa có câu hỏi</p>`;
    } else {
      questions.forEach((question, index) => {
        html += `<div class="question mb-3 d-flex justify-content-between">
                    <div class="question-top px-3">
                        <p class="question-content fw-bold mb-3">${
                          index + 1
                        }. ${question.noi_dung_ch}</p>
                        <div class="row">`;
        question.cau_tra_loi.forEach((item, i) => {
          html += `<div class="col-12 mb-1">
                        <p class="mb-1"><b>${String.fromCharCode(
                          i + 65
                        )}.</b> ${item.noi_dung_tl}</p>
                    </div>`;
        });
        html += `</div></div>
                <div class="btn-group-vertical h-100" role="group">
                    <button type="button" class="btn btn-info btn-up" data-bs-toggle="tooltip" data-bs-placement="left" title="Đưa lên trên" data-index="${index}"><i class="fa fa-arrow-up"></i></button>
                    <button type="button" class="btn btn-info btn-down" data-bs-toggle="tooltip" data-bs-placement="left" title="Đưa xuống dưới" data-index="${index}"><i class="fa fa-arrow-down"></i></button>
                    <button type="button" class="btn btn-info btn-delete" data-bs-toggle="tooltip" data-bs-placement="left" title="Xoá câu hỏi" data-index="${index}"><i class="fa fa-delete-left"></i></button>
                </div>
                </div>`;
      });
    }
    $("#list-question-of-test").html(html);
    $('[data-bs-toggle="tooltip"]').tooltip();
  }

  function getAnswer(ma_cau_hoi) {
    let ans = [];
    $.ajax({
      type: "post",
      url: "./Question/getAnswerById",
      data: {
        id: ma_cau_hoi,
      },
      async: false,
      dataType: "json",
      success: function (response) {
        ans = response;
      },
    });
    return ans;
  }

  $(document).on("click", ".btn-up", function () {
    let index = +$(this).data("index");
    if (index == 0) {
      $(this).tooltip("hide");
      return;
    }
    let temp = arrQuestion[index];
    arrQuestion[index] = arrQuestion[index - 1];
    arrQuestion[index - 1] = temp;
    $(this).tooltip("hide");
    showListQuestionOfTest(arrQuestion);
  });

  $(document).on("click", ".btn-down", function () {
    let index = +$(this).data("index");
    if (index == arrQuestion.length - 1) {
      $(this).tooltip("hide");
      return;
    }
    let temp = arrQuestion[index];
    arrQuestion[index] = arrQuestion[index + 1];
    arrQuestion[index + 1] = temp;
    $(this).tooltip("hide");
    showListQuestionOfTest(arrQuestion);
  });

  $(document).on("click", ".btn-delete", function () {
    let index = $(this).data("index");
    arr_slch[`${arrQuestion[index].do_kho}`]--;
    $(`#q-${arrQuestion[index].ma_cau_hoi}`).prop("checked", false);
    $(this).tooltip("hide");
    arrQuestion.splice(index, 1);
    displayQuantityQuestion();
    showListQuestionOfTest(arrQuestion);
  });

  $("#save-test").click(function (e) {
    e.preventDefault();
    if (
      arr_slch[1] == slgioihan[1] &&
      arr_slch[2] == slgioihan[2] &&
      arr_slch[3] == slgioihan[3]
    ) {
      $.ajax({
        type: "post",
        url: "./Test/addDetail",
        data: {
          ma_de_thi: infoTest.ma_de_thi,
          cau_hoi: arrQuestion,
        },
        success: function (response) {
          if (response) {
            Dashmix.helpers("jq-notify", {
              type: "success",
              icon: "fa fa-check me-1",
              message: "Lưu câu hỏi thành công!",
            });
            setTimeout(function () {
              location.href = `./Test/update/${ma_de_thi}`;
            }, 1500);
          } else {
            Dashmix.helpers("jq-notify", {
              type: "danger",
              icon: "fa fa-times me-1",
              message: "Lưu câu hỏi thất bại!",
            });
          }
        },
      });
    } else {
      Dashmix.helpers("jq-notify", {
        type: "danger",
        icon: "fa fa-times me-1",
        message: "Số lượng câu hỏi không phù hợp!",
      });
    }
  });

  function loadDataChapter(ma_hoc_phan) {
    return $.ajax({
      type: "post",
      url: "./Subject/getAllChapter",
      data: {
        ma_hoc_phan: ma_hoc_phan,
      },
      dataType: "json",
      success: function (response) {
        showChapter(response);
      },
    });
  }

  loadDataChapter(infoTest.hoc_phan_thi);

  function showChapter(data) {
    let html = `<a class="dropdown-item active data-chapter" href="javascript:void(0)" data-id="0">Tất cả</a>`;
    data.forEach((item) => {
      html += `<a class="dropdown-item data-chapter" href="javascript:void(0)" data-id="${item.ma_chuong}">${item.ten_chuong}</a>`;
    });
    $("#list-chapter").html(html);
  }

  $(document).on("click", ".data-chapter", function () {
    $(".data-chapter.active").removeClass("active");
    $(this).addClass("active");
    let ma_chuong = +$(this).data("id");
    if (ma_chuong === 0) {
      delete mainPagePagination.option.filter.ma_chuong;
    } else {
      mainPagePagination.option.filter.ma_chuong = ma_chuong;
    }
    mainPagePagination.getPagination(
      mainPagePagination.option,
      mainPagePagination.valuePage.curPage
    );
  });

  $(document).on("click", ".data-do-kho", function () {
    $(".data-do-kho.active").removeClass("active");
    $(this).addClass("active");
    let do_kho = +$(this).data("id");
    if (do_kho === 0) {
      delete mainPagePagination.option.filter.do_kho;
    } else {
      mainPagePagination.option.filter.do_kho = do_kho;
    }
    mainPagePagination.getPagination(
      mainPagePagination.option,
      mainPagePagination.valuePage.curPage
    );
  });
});

const mainPagePagination = new Pagination(null, null, getAnswerListForQuestion);
mainPagePagination.option.controller = "Test";
mainPagePagination.option.model = "TestModel";
mainPagePagination.option.limit = 10;
mainPagePagination.option.filter = {};
mainPagePagination.option.custom.function = "getQuestionsForTest";

const waitInfoTest = setInterval(function () {
  if (infoTest) {
    mainPagePagination.option.id = infoTest.nguoi_tao;
    mainPagePagination.option.ma_hoc_phan = infoTest.hoc_phan_thi;
    mainPagePagination.getPagination(
      mainPagePagination.option,
      mainPagePagination.valuePage.curPage
    );
    clearInterval(waitInfoTest);
  }
}, 200);
