<div class="content">
    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">DANH SÁCH HỌC PHẦN</h3>
            <div class="block-options">
                <button type="button" class="btn btn-hero btn-primary" data-bs-toggle="modal"
                    data-bs-target="#modal-add-subject" data-role="hoc_phan" data-action="create">
                    <i class="fa-regular fa-plus"></i> Thêm học phần mới
                </button>
            </div>
        </div>
        <div class="block-content">
            <form action="#" id="search-form" onsubmit="return false;">
                <div class="mb-4">
                    <div class="input-group">
                        <input type="text" class="form-control form-control-alt" id="search-input" name="search-input"
                            placeholder="Tìm kiếm học phần...">
                        <button class="input-group-text bg-body border-0 btn-search">
                            <i class="fa fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
            <div class="table-responsive">
                <table class="table table-vcenter">
                    <thead>
                        <tr>
                            <th class="text-center">Mã học phần</th>
                            <th>Tên học phần</th>
                            <th class="d-none d-sm-table-cell text-center">Số tín chỉ</th>
                            <th class="d-none d-sm-table-cell text-center">Số tiết lý thuyết</th>
                            <th class="d-none d-sm-table-cell text-center">Số tiết thực hành</th>
                            <th class="text-center col-header-action">Hành động</th>
                        </tr>
                    </thead>
                    <tbody id="list-subject">
                    </tbody>
                </table>
            </div>
            <?php if (isset($data["Plugin"]["pagination"])) require "./mvc/views/src/pagination.php" ?>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-add-subject" tabindex="-1" role="dialog" aria-labelledby="modal-add-subject"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title update-subject-element">CHỈNH SỬA HỌC PHẦN</h3>
                    <h3 class="block-title add-subject-element">THÊM HỌC PHẦN MỚI</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="add-subject-element">
                    <ul class="nav nav-tabs nav-tabs-block add-subject-element" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="btabs-static-home-tab" data-bs-toggle="tab"
                                data-bs-target="#btabs-static-home" role="tab" aria-controls="btabs-static-home"
                                aria-selected="true">
                                Thêm thủ công
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="btabs-static-profile-tab" data-bs-toggle="tab"
                                data-bs-target="#btabs-static-profile" role="tab" aria-controls="btabs-static-profile"
                                aria-selected="false">
                                Thêm từ file
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="block-content tab-content fs-sm">
                    <div class="tab-pane active" id="btabs-static-home" role="tabpanel" aria-labelledby="btabs-static-home-tab" tabindex="0">
                        <form class="form-add-subject">
                            <div class="mb-3">
                                <label for="ma_hoc_phan" class="form-label">Mã học phần</label>
                                <input type="text" class="form-control form-control-alt" name="ma_hoc_phan" id="ma_hoc_phan"
                                    placeholder="Nhập mã học phần">
                            </div>
                            <div class="mb-3">
                                <label for="ten_hoc_phan" class="form-label">Tên học phần</label>
                                <input type="text" class="form-control form-control-alt" name="ten_hoc_phan" id="ten_hoc_phan"
                                    placeholder="Nhập tên học phần">
                            </div>
                            <div class="mb-3">
                                <label for="so_tin_chi" class="form-label">Số tín chỉ</label>
                                <input type="number" class="form-control form-control-alt" name="so_tin_chi" id="so_tin_chi"
                                    placeholder="Nhập số tín chỉ">
                            </div>
                            <div class="mb-3">
                                <div class="row">
                                    <div class="col-6">
                                        <label for="so_tiet_lt" class="form-label">Số tiết lý thuyết</label>
                                        <input type="number" class="form-control form-control-alt" name="so_tiet_lt"
                                            id="so_tiet_lt" placeholder="Nhập số tiết lý thuyết">
                                    </div>
                                    <div class="col-6">
                                        <label for="so_tiet_th" class="form-label">Số tiết thực hành</label>
                                        <input type="number" class="form-control form-control-alt" name="so_tiet_th"
                                            id="so_tiet_th" placeholder="Nhập số tiết thực hành">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane" id="btabs-static-profile" role="tabpanel"
                        aria-labelledby="btabs-static-profile-tab" tabindex="0">
                        <form id="form-upload" method="POST" enctype="multipart/form-data">
                            <div class="mb-4">
                                <label class="form-label" for="file_tai_len">Chọn file</label>
                                <input class="form-control" type="file" id="file_tai_len" name="fileToUpload" accept=".xlsx, .xls, .csv">
                            </div>
                            <div class="mb-4">
                                <em>Vui lòng nạp dữ liệu học phần theo đúng định dạng. <a href="./file/file_mau/Mẫu import học phần.xlsx">Tải về file mẫu</a></em>
                            </div>
                            <div class="mb-4 d-flex justify-content-between">
                                <button type="submit" class="btn btn-hero btn-primary" id="nhap-file"><i
                                        class="fa fa-cloud-arrow-up"></i> Thêm vào hệ thống</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="block-content block-content-full text-end bg-body footer-btn">
                    <button type="button" class="btn btn-sm btn-primary add-subject-element"
                        id="add_subject">Thêm học phần</button>
                    <button type="button" class="btn btn-sm btn-primary update-subject-element" id="update_subject"
                        data-id="">Cập nhật</button>
                    <button type="button" class="btn btn-sm btn-alt-secondary me-1"
                        data-bs-dismiss="modal">Hủy</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-chapter" tabindex="-1" role="dialog" aria-labelledby="modal-chapter"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Quản lý chương</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="block block-rounded mb-3">
                <div class="block-content pb-3">
                    <a data-role="chuong" data-action="create" class="fw-bold" data-bs-toggle="collapse" href="#collapseChapter" role="button"
                        aria-expanded="false" aria-controls="collapseChapter" id="btn-add-chapter">
                        <i class="fa fa-fw fa-plus"></i> Thêm chương
                    </a>
                    <div class="collapse" id="collapseChapter">
                        <p id="title-edit-chapter" class="fw-bold mt-5">Đổi tên chương</p>
                        <form method="post" class="mt-2 form-chapter">
                            <div class="row mb-1">
                                <div class="col-8">
                                    <input type="text" class="form-control" name="name_chapter"
                                        id="name_chapter" placeholder="Nhập tên chương">
                                </div>
                                <div class="col-4">
                                    <input type="hidden" name="ma_hoc_phan_chuong" id="ma_hoc_phan_chuong">
                                    <input type="hidden" name="ma_chuong" id="ma_chuong">
                                    <button id="add-chapter" type="submit" class="btn btn-alt-primary">Thêm chương</button>
                                    <button id="edit-chapter" type="submit" class="btn btn-primary">Cập nhật</button>
                                    <button type="button" class="btn btn-alt-secondary close-chapter">Hủy</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-body pb-1">
                <div class="table-responsive">
                    <table class="table table-vcenter">
                        <thead>
                            <tr>
                                <th class="text-center">Số lượng</th>
                                <th>Danh sách chương</th>
                                <th class="text-center col-header-action">Hành động</th>
                            </tr>
                        </thead>
                        <tbody id="showChapper"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <p class="text-primary text-center">TN Online</p>
            </div>
        </div>
    </div>
</div>