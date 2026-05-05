<div class="row g-0 flex-md-grow-1" id="chi_tiet_de_thi" data-id="<?php echo $data["Test"]["ma_de_thi"] ?>">
    <div class="content content-full">
        <div class="block block-rounded">
            <ul class="nav nav-tabs nav-tabs-alt align-items-center" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="bang-diem-tab" data-bs-toggle="tab" data-bs-target="#bang-diem" role="tab" aria-controls="bang-diem" aria-selected="true">Bảng
                        điểm</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="thong-ke-tab" data-bs-toggle="tab" data-bs-target="#thong-ke" role="tab" aria-controls="thong-ke" aria-selected="false">Thống kê</button>
                </li>
                <li class="nav-item ms-auto">
                    <div class="block-options ps-3 pe-2">
                        <button type="button" class="btn-block-option" data-bs-toggle="offcanvas" title="Thông tin đề thi" data-bs-target="#offcanvasSetting" aria-controls="offcanvasSetting">
                            <i class="si si-info"></i>
                        </button>
                        <a data-bs-toggle="tooltip" data-bs-placement="top" title="Chỉnh sửa đề thi" class="btn-block-option" href="./Test/update/<?php echo $data["Test"]["ma_de_thi"] ?>" role="button"><i class="si si-pencil"></i></a>
                        <button data-bs-toggle="tooltip" data-bs-placement="top" title="Toàn màn hình" type="button" class="btn-block-option" data-toggle="block-option" data-action="fullscreen_toggle"></button>
                    </div>
                </li>
            </ul>
            <div class="block-content tab-content">
                <div class="tab-pane active" id="bang-diem" role="tabpanel" aria-labelledby="bang-diem-tab" tabindex="0">
                    <form action="#" method="POST" id="search-form" onsubmit="return false;">
                        <div class="row mb-4">
                            <div class="input-group">
                                <div class="col-md-6 d-flex gap-3">
                                    <button class="btn btn-alt-secondary dropdown-toggle btn-filtered-by-group" id="dropdown-filter-group" type="button" data-bs-toggle="dropdown" aria-expanded="false">Tất cả</button>
                                    <ul class="dropdown-menu mt-1" aria-labelledby="dropdown-filter-group">
                                        <li><a class="dropdown-item filtered-by-group active" href="javascript:void(0)" data-value="0">Tất cả</a></li>
                                        <?php
                                        foreach ($data["Test"]["nhom_hoc_phan"] as $nhom_hoc_phan) {
                                            echo '<li><a class="dropdown-item filtered-by-group" href="javascript:void(0)" data-value="' . $nhom_hoc_phan['ma_nhom_hp'] . '">' . $nhom_hoc_phan['ten_nhom_hp'] . '</a></li>';
                                        }
                                        ?>
                                    </ul>
                                    <button class="btn btn-alt-secondary dropdown-toggle btn-filtered-by-state" id="dropdown-filter-state" type="button" data-bs-toggle="dropdown" aria-expanded="false">Tất cả</button>
                                    <ul class="dropdown-menu mt-1" aria-labelledby="dropdown-filter-state">
                                        <li><a class="dropdown-item filtered-by-state" href="javascript:void(0)" data-state="all">Tất cả</a></li>
                                        <li><a class="dropdown-item filtered-by-state" href="javascript:void(0)" data-state="present">Đã nộp bài</a></li>
                                        <li><a class="dropdown-item filtered-by-state" href="javascript:void(0)" data-state="absent">Vắng thi</a></li>
                                        <li><a class="dropdown-item filtered-by-state" href="javascript:void(0)" data-state="interrupted">Chưa nộp bài</a></li>
                                    </ul>
                                    <span class="input-group-text bg-body border-0">
                                        <i class="fa fa-search"></i>
                                        <input type="text" class="form-control form-control-alt" id="search-input" name="search-input" placeholder="Tìm kiếm sinh viên...">
                                    </span>
                                </div>
                                <div class="col-md-6 d-flex justify-content-end">
                                    <button type="button" class="btn btn-hero btn-primary btn-sm" id="export_excel"><i class="fa-solid fa-cloud-arrow-up"></i> Xuất bảng
                                        điểm</button>
                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-vcenter">
                            <thead>
                                <tr class="table-col-title">
                                    <th class="text-center col-sort" data-sort-column="ma_nguoi_dung" data-sort-order="default">MSSV</th>
                                    <th class="col-sort" data-sort-column="ho_ten" data-sort-order="default">Họ tên</th>
                                    <th class="text-center col-sort" data-sort-column="diem_thi" data-sort-order="default">Điểm thi</th>
                                    <th class="text-center col-sort" data-sort-column="thoi_gian_vao_thi" data-sort-order="default">Thời gian vào thi</th>
                                    <th class="text-center col-sort" data-sort-column="thoi_gian_lam_bai" data-sort-order="default">Thời gian thi</th>
                                    <th class="text-center col-sort" data-sort-column="so_lan_chuyen_tab" data-sort-order="default">Tab/Thoát</th>
                                    <th class="text-center">Hành động</th>
                                </tr>
                            </thead>
                            <tbody id="took_the_exam">
                            </tbody>
                        </table>
                    </div>
                    <?php if (isset($data["Plugin"]["pagination"])) require "./mvc/views/src/pagination.php" ?>
                </div>
                <div class="tab-pane" id="thong-ke" role="tabpanel" aria-labelledby="thong-ke-tab" tabindex="0">
                    <button class="btn btn-alt-secondary dropdown-toggle btn-filtered-by-static mb-3" id="dropdown-filter-static" type="button" data-bs-toggle="dropdown" aria-expanded="false">Tất cả</button>
                    <ul class="dropdown-menu mt-1" aria-labelledby="dropdown-filter-static">
                        <li><a class="dropdown-item filtered-by-static active" href="javascript:void(0)" data-id="0">Tất cả</a></li>
                        <?php
                        foreach ($data["Test"]["nhom_hoc_phan"] as $index => $nhom_hoc_phan) {
                            echo '<li><a class="dropdown-item filtered-by-static" href="javascript:void(0)" data-id="' . $nhom_hoc_phan['ma_nhom_hp'] . '">' . $nhom_hoc_phan['ten_nhom_hp'] . '</a></li>';
                        }
                        ?>
                    </ul>
                    <div class="row g-3">
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="block block-rounded block-fx-shadow h-100">
                                <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                                    <div class="me-3">
                                        <p class="fs-lg fw-semibold mb-0" id="da_nop">0</p>
                                        <p class="text-muted mb-0">Sinh viên đã nộp</p>
                                    </div>
                                    <div class="item item-circle bg-body-light">
                                        <i class="fa fa-user-check text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="block block-rounded block-fx-shadow h-100">
                                <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                                    <div class="me-3">
                                        <p class="fs-lg fw-semibold mb-0" id="chua_nop">0</p>
                                        <p class="text-muted mb-0">Sinh viên chưa nộp</p>
                                    </div>
                                    <div class="item item-circle bg-body-light">
                                        <i class="fa fa-user-pen text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="block block-rounded block-fx-shadow h-100">
                                <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                                    <div class="me-3">
                                        <p class="fs-lg fw-semibold mb-0" id="khong_thi">0</p>
                                        <p class="text-muted mb-0">Sinh viên không thi</p>
                                    </div>
                                    <div class="item item-circle bg-body-light">
                                        <i class="fa fa-user-xmark text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="block block-rounded block-fx-shadow h-100">
                                <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                                    <div class="me-3">
                                        <p class="fs-lg fw-semibold mb-0" id="diem_trung_binh">0.0</p>
                                        <p class="text-muted mb-0">Điểm trung bình</p>
                                    </div>
                                    <div class="item item-circle bg-body-light">
                                        <i class="fa-solid fa-chart-pie text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="block block-rounded block-fx-shadow h-100">
                                <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                                    <div class="me-3">
                                        <p class="fs-lg fw-semibold mb-0" id="diem_duoi_1">0</p>
                                        <p class="text-muted mb-0">Số sinh viên điểm <= 1</p>
                                    </div>
                                    <div class="item item-circle bg-body-light">
                                        <i class="fa-regular fa-face-dizzy text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="block block-rounded block-fx-shadow h-100">
                                <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                                    <div class="me-3">
                                        <p class="fs-lg fw-semibold mb-0" id="diem_duoi_5">0</p>
                                        <p class="text-muted mb-0">Số sinh viên điểm <= 5</p>
                                    </div>
                                    <div class="item item-circle bg-body-light">
                                        <i class="fa-regular fa-face-sad-cry text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="block block-rounded block-fx-shadow h-100">
                                <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                                    <div class="me-3">
                                        <p class="fs-lg fw-semibold mb-0" id="diem_lon_5">0</p>
                                        <p class="text-muted mb-0">Số sinh viên điểm >= 5</p>
                                    </div>
                                    <div class="item item-circle bg-body-light">
                                        <i class="fa-regular fa-face-smile-wink text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="block block-rounded block-fx-shadow h-100">
                                <div class="block-content block-content-full d-flex align-items-center justify-content-between">
                                    <div class="me-3">
                                        <p class="fs-lg fw-semibold mb-0" id="diem_cao_nhat">0</p>
                                        <p class="text-muted mb-0">Điểm cao nhất</p>
                                    </div>
                                    <div class="item item-circle bg-body-light">
                                        <i class="fa-regular fa-face-kiss-wink-heart text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="chart-container mt-4" style="position: relative; height:40vh">
                        <canvas id="myChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<div class="modal fade" id="modal-cau-hoi" tabindex="-1" role="dialog" aria-labelledby="modal-cau-hoi" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Chi tiết đề thi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-1">
                <div id="list-question"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-primary" data-bs-dismiss="modal">Xong</button>
            </div>
        </div>
    </div>
</div>


<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasSetting" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
        <h4 class="offcanvas-title" id="offcanvasExampleLabel"></h4>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body content-side">
        <div class="d-md-none push">
            <button type="button" class="btn w-100 btn-alt-primary" data-toggle="class-toggle" data-target="#side-content" data-class="d-none">
                Thông tin
            </button>
        </div>
        <div>
            <h5 class="mb-3 text-center">THÔNG TIN KÌ THI</h5>
            <ul class="list-unstyled text-dark fs-sm">
                <li class="mb-1 fs-base"><i class="text-primary fa fa-file-signature me-2"></i><span>Tên đề thi:
                        <?php echo $data["Test"]["ten_de_thi"] ?></span>
                </li>
                <li class="mb-1 fs-base"><i class="text-primary fa fa-clock me-2"></i><span>Thời gian tạo:
                        <?php echo date_format(date_create($data["Test"]["thoi_gian_tao"]), "H:i d/m/Y") ?></span>
                </li>
            </ul>
            <h5 class="mb-3">HỌC PHẦN THI</h5>
            <p class="mb-3"><?php echo $data["Test"]["ma_hoc_phan"] . " - " . $data["Test"]["ten_hoc_phan"] ?></p>
            <h5 class="mb-3">GIAO CHO</h5>
            <ul class="nav nav-pills nav-justified push">
                <?php
                foreach ($data["Test"]["nhom_hoc_phan"] as $nhom_hoc_phan) {
                    echo '<li class="nav-item me-1 mb-2"><a class="nav-link border text-muted" href="./SubjectGroup/detail/' . $nhom_hoc_phan['ma_nhom_hp'] . '">' . $nhom_hoc_phan['ten_nhom_hp'] . '</a></li>';
                }
                ?>
            </ul>
            <?php
            if ($data["Test"]["loai_de"] == 0) {
                echo '<h5 class="mb-3">NỘI DUNG</h5>
                    <a href="javasript:void(0)" class="text-primary fw-bold" data-bs-toggle="modal"
                            data-bs-target="#modal-cau-hoi" data-id="' . $data["Test"]["ma_de_thi"] . '"><i class="fa fa-file me-2"></i>Xem chi tiết</a>';
            }
            ?>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-show-test" tabindex="-1" role="dialog" aria-labelledby="modal-cau-hoi" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">CHI TIẾT KẾT QUẢ THI CỦA SINH VIÊN</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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