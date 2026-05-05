<div class="content row justify-content-center align-items-center">
    <div class="col-lg-6 col-md-12 bg-white p-4 rounded">
        <h4 class="text-center"><?php echo $data["Test"]["ten_de_thi"] ?></h4>
        <div class="exam-info mb-3">
            <div class="row mb-3">
                <div class="col-6">
                    <span class="text-primary"><i class="far fa-clock me-2"></i></span><span> Thời gian làm bài:</span>
                </div>
                <div class="col-6 text-end">
                    <span><?php echo $data["Test"]["thoi_gian_thi"] ?> phút</span>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-6">
                    <span class="text-primary"><i class="far fa-calendar-days me-2"></i></span><span> Thời gian mở
                        đề:</span>
                </div>
                <div class="col-6 text-end">
                    <span><?php echo date_format(date_create($data["Test"]["thoi_gian_bat_dau"]), "H:i d/m/Y") ?></span>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-6">
                    <span class="text-primary"><i class="far fa-calendar-xmark me-2"></i></span><span> Thời gian kết
                        thúc:</span>
                </div>
                <div class="col-6 text-end">
                    <span><?php echo date_format(date_create($data["Test"]["thoi_gian_ket_thuc"]), "H:i d/m/Y") ?></span>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-6">
                    <span class="text-primary"><i class="far fa-circle-question me-2"></i></span><span> Số lượng câu
                        hỏi:</span>
                </div>
                <div class="col-6 text-end">
                    <span><?php echo $data["Test"]["so_cau_de"] + $data["Test"]["so_cau_tb"] + $data["Test"]["so_cau_kho"] ?></span>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-6">
                    <span class="text-primary"><i class="fa-solid fa-book me-1"></i></span><span> Học phần:</span>
                </div>
                <div class="col-6 text-end">
                    <span><?php echo $data["Test"]["ten_hoc_phan"] ?></span>
                </div>
            </div>
        </div>
        <?php
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        $now = time();
        $start = strtotime($data["Test"]["thoi_gian_bat_dau"]);
        $end = strtotime($data["Test"]["thoi_gian_ket_thuc"]);

        if (isset($data["Check"]['diem_thi']) && $data["Check"]['diem_thi'] != '') {
            echo "<button class='btn btn-hero btn-danger w-100' role='button'>Bạn đã hoàn thành bài thi</button>";
        } else if (isset($data["Check"]['ma_kq']) && $data["Check"]['diem_thi'] == '') {
            echo "<a class='btn btn-hero btn-info w-100 btn-st' href='./Test/taketest/" . $data['Test']['ma_de_thi'] . "'>Tiếp tục thi <i class='fa fa-angle-right'></i></a>";
        } else {
            if ($now > $end) echo "<button class='btn btn-hero btn-danger w-100' role='button'>Đã quá thời gian làm bài</button>";
            else if ($end < $now) echo "<button class='btn btn-hero btn-danger w-100' role='button'>Đã quá thời gian làm bài</button>";
            else if ($start > $now) echo "<button class='btn btn-hero btn-light w-100' role='button'>Chưa tới thời gian mở đề</button>";
            else echo "<button name='start-test' id='start-test' data-id='" . $data['Test']['ma_de_thi'] . "'  class='btn btn-hero btn-info w-100 btn-st' role='button'>Bắt đầu thi <i class='fa fa-angle-right'></i></button>";
        }
        ?>
    </div>
</div>
<?php
if (isset($data["Check"]['diem_thi']) && $data["Check"]['diem_thi'] != '' && $data["Test"]['xem_diem_thi'] == 1) { ?>
    <div class="content row justify-content-center align-items-center">
        <div class="col-lg-6 col-md-12 p-0">
            <a class="fw-bold text-dark" data-bs-toggle="collapse" href="#xem_kq" role="button" aria-expanded="false" aria-controls="xem_kq">Kết quả bài thi <i class="fa fa-angle-down"></i></a>
        </div>
    </div>
    <div class="collapse" id="xem_kq">
        <div class="content row justify-content-center align-items-center mb-4">
            <div class="col-lg-6 col-md-12 bg-white p-4 rounded">
                <h4 class="text-center">Điểm của bạn: <span class="display-6 fw-bold"><?php echo $data["Check"]['diem_thi'] ?></span> </h4>
                <div class="exam-info mb-3">
                    <div class="row mb-3">
                        <div class="col-6">
                            <span class="text-primary"><i class="far fa-clock me-2"></i></span><span> Thời gian làm
                                bài</span>
                        </div>
                        <div class="col-6 text-end">
                            <span><?php echo round($data["Check"]['thoi_gian_lam_bai'] / 60, 0) ?> phút</span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <span class="text-primary"><i class="far fa-calendar-days me-2"></i></span><span> Thời gian vào thi</span>
                        </div>
                        <div class="col-6 text-end">
                            <span><?php echo date_format(date_create($data["Check"]["thoi_gian_vao_thi"]), "H:i d/m/Y") ?></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <span class="text-primary"><i class="far fa-circle-check me-2"></i></span><span> Số câu đúng</span>
                        </div>
                        <div class="col-6 text-end">
                            <span><?php echo $data["Check"]['so_cau_dung'] ?></span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <span class="text-primary"><i class="far fa-circle-question me-2"></i></span><span> Tổng số câu trong đề</span>
                        </div>
                        <div class="col-6 text-end">
                            <span><?php echo $data["Test"]["so_cau_de"] + $data["Test"]["so_cau_tb"] + $data["Test"]["so_cau_kho"] ?></span>
                        </div>
                    </div>
                </div>
                <?php
                if ($data["Test"]['xem_dap_an'] == 1) {
                ?>
                    <button data-id="<?php echo $data["Check"]['ma_kq'] ?>" type="button" class="btn btn-hero btn-primary w-100" id="show-exam-detail">Xem chi tiết bài thi</button>
                <?php
                } else if ($data["Test"]['hien_thi_bai_lam'] == 1) {
                ?>
                    <button data-id="<?php echo $data["Check"]['ma_kq'] ?>" type="button" class="btn btn-hero btn-primary w-100" id="show-exam">Xem chi tiết bài thi</button>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-show-test" tabindex="-1" role="dialog" aria-labelledby="modal-view-test" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">CHI TIẾT KẾT QUẢ BÀI THI</h5>
                </div>
                <div class="modal-body pb-1">
                    <div id="content-file">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>
<?php } ?>