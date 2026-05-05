<form class="row g-0 flex-md-grow-1 form-tao-de-thi">
    <div class="col-md-4 col-lg-5 col-xl-3 order-md-1 bg-white">
        <div class="content px-2">
            <div class="d-md-none push">
                <button type="button" class="btn w-100 btn-alt-primary" data-toggle="class-toggle"
                    data-target="#side-content" data-class="d-none">
                    CẤU HÌNH
                </button>
            </div>
            <div id="side-content" class="d-none d-md-block push">
                <h3 class="fs-5">CẤU HÌNH</h3>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="tu_dong_soan_de" name="tu_dong_soan_de" checked>
                    <label class="form-check-label" for="tu_dong_soan_de">Tự động tạo đề từ ngân hàng câu hỏi </label>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="hien_thi_bai_lam" name="hien_thi_bai_lam">
                    <label class="form-check-label" for="hien_thi_bai_lam">Xem bài làm sau khi thi xong</label>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="xem_diem_thi" name="xem_diem_thi">
                    <label class="form-check-label" for="xem_diem_thi">Xem điểm sau khi thi xong</label>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="xem_dap_an" name="xem_dap_an">
                    <label class="form-check-label" for="xem_dap_an">Xem đáp án sau khi thi xong</label>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="dao_cau_hoi" name="dao_cau_hoi">
                    <label class="form-check-label" for="dao_cau_hoi">Đảo câu hỏi</label>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="dao_dap_an" name="dao_dap_an">
                    <label class="form-check-label" for="dao_dap_an">Đảo đáp án</label>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="nop_bai_chuyen_tab" name="nop_bai_chuyen_tab">
                    <label class="form-check-label" for="nop_bai_chuyen_tab">Tự động nộp bài khi chuyển tab</label>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8 col-lg-7 col-xl-9 order-md-0">
        <div class="content content-full">
            <form class="block block-rounded form-tao-de">
                <div class="block-header block-header-default text-center">
                    <?php
                    $title = "";
                    if ($data["Action"] == "create") $title = "THÊM ĐỀ THI MỚI";
                    else if ($data["Action"] == "update") $title = "CHỈNH SỬA ĐỀ THI";
                    ?>
                    <h3 class="block-title"><?php echo $title ?></h3>
                </div>
                <div class="block block-content">
                    <div class="mb-4">
                        <label class="form-label" for="name-exam">Tên đề thi</label>
                        <input type="text" class="form-control" id="name-exam" name="name-exam"
                            placeholder="Nhập tên đề thi">
                    </div>
                    <div class="row mb-4">
                        <label class="form-label" for="time-start">Thời gian bắt
                            đầu</label>
                        <div class="col-xl-6">
                            <input type="text" class="js-flatpickr form-control" id="time-start" name="time-start"
                                data-enable-time="true" data-time_24hr="true" placeholder="Từ">
                        </div>
                        <div class="col-xl-6">
                            <input type="text" class="js-flatpickr form-control" id="time-end" name="time-end"
                                data-enable-time="true" data-time_24hr="true" placeholder="Đến">
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="input-group">
                            <span class="input-group-text">Thời gian làm bài</span>
                            <input type="number" class="form-control text-center" id="exam-time" name="exam-time"
                                placeholder="00">
                            <span class="input-group-text">phút</span>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="block block-rounded border">
                            <div class="block-header block-header-default">
                                <h3 class="block-title">Giao cho</h3>
                                <div class="block-option">
                                    <select class="js-select2 form-select" id="nhom-hp" name="nhom-hp"
                                        style="width: 100%;" data-placeholder="Chọn nhóm học phần giảng dạy..." <?php if ($data["Action"] == "update") echo "disabled" ?>>
                                    </select>
                                </div>
                            </div>
                            <div class="block-content pb-3">
                                <div class="row" id="list-group">
                                    <div class="text-center fs-sm">
                                        <p>Không có dữ liệu</p><img style="width:100px"
                                            src="./style/media/photos/empty_data.png" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4 show-chap">
                        <label class="form-label">Chương</label>
                        <select class="js-select2 form-select" id="chuong" name="chuong" style="width: 100%;"
                            data-placeholder="Chọn chương..." multiple>
                        </select>
                    </div>
                    <div class="mb-4">
                        <div class="row">
                            <div class="col-4">
                                <label class="form-label" for="cau_de">Số câu dễ</label>
                                <input type="number" class="form-control" name="cau_de" id="cau_de">
                            </div>
                            <div class="col-4">
                                <label class="form-label" for="cau_tb">Số câu trung bình</label>
                                <input type="number" class="form-control" name="cau_tb" id="cau_tb">
                            </div>
                            <div class="col-4">
                                <label class="form-label" for="cau_kho">Số câu khó</label>
                                <input type="number" class="form-control" name="cau_kho" id="cau_kho">
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <?php
                        if ($data["Action"] == "create") echo '<button type="submit" class="btn btn-hero btn-primary" id="btn-add-test"><i class="fa fa-fw fa-plus me-1"></i> Thêm mới đề thi</button>';
                        else if ($data["Action"] == "update") echo '<button type="submit" class="btn btn-hero btn-primary" id="btn-update-test"><i class="fa-solid fa-file-pen"></i> Cập nhật đề thi</button>';
                        ?>
                        <a class="btn btn-hero btn-success" id="btn-update-quesoftest"><i class="fa fa-fw fa-pencil me-1"></i> Chỉnh sửa danh sách câu hỏi</a>
                        <a class="btn btn-hero btn-primary" href="./Test/default"> Hủy</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    </d>