<div class="content">
    <div class="row">
        <div class="col-6 flex-grow-1">
            <div class="input-group">
                <button class="btn btn btn-alt-primary dropdown-toggle btn-filter" type="button"
                    data-bs-toggle="dropdown" aria-expanded="false">Đang giảng dạy </button>
                <ul class="dropdown-menu mt-1">
                    <li><a class="dropdown-item filter-search" href="javascript:void(0)" data-value="1">Đang giảng
                            dạy </a></li>
                    <li><a class="dropdown-item filter-search" href="javascript:void(0)" data-value="0">Đã ẩn </a></li>
                </ul>
                <input type="text" class="form-control" placeholder="Tìm kiếm nhóm..." id="form-search-group">
            </div>
        </div>
        <div class="col-6 d-flex align-items-center justify-content-end gap-3">
            <button type="button" class="btn btn-hero btn-primary" data-bs-toggle="modal"
                data-bs-target="#modal-add-group" data-role="nhom_hoc_phan" data-action="create"><i class="fa fa-fw fa-plus me-1"></i> Thêm nhóm học phần mới</button>
        </div>
    </div>
    <div class="class-group" id="class-group">
    </div>
</div>
<div class="modal fade" id="modal-add-group" tabindex="-1" role="dialog" aria-labelledby="modal-add-group"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title add-group-element">THÊM NHÓM HỌC PHẦN MỚI</h3>
                    <h3 class="block-title update-group-element">CHỈNH SỬA THÔNG TIN NHÓM HỌC PHẦN</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form class="block-content fs-sm form-add-group">
                    <div class="mb-3">
                        <label for="" class="form-label">Tên nhóm</label>
                        <input type="text" class="form-control" name="ten-nhom" id="ten-nhom"
                            placeholder="Nhập tên nhóm">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Ghi chú</label>
                        <input type="text" class="form-control" name="ghi-chu" id="ghi-chu" placeholder="Nhập ghi chú">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Học phần</label>
                        <select class="js-select2 form-select" id="hoc-phan" name="hoc-phan" style="width: 100%;"
                            data-placeholder="Chọn học phần">
                        </select>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-6">
                            <label for="" class="form-label">Năm học</label>
                            <select class="js-select2 form-select" id="nam-hoc" name="nam-hoc" style="width: 100%;"
                                data-placeholder="Chọn năm học">
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="" class="form-label">Học kỳ</label>
                            <select class="js-select2 form-select" id="hoc-ky" name="hoc-ky" style="width: 100%;"
                                data-placeholder="Chọn học kỳ">
                                <option></option>
                                <option value="1A">1A</option>
                                <option value="1B">1B</option>
                                <option value="2A">2A</option>
                                <option value="2B">2B</option>
                                <option value="Hè">Hè</option>
                            </select>
                        </div>
                    </div>
                </form>
                <div class="block-content block-content-full text-end bg-body">
                    <button type="button" class="btn btn-sm btn-primary add-group-element" id="add-group">Thêm nhóm</button>
                    <button type="button" class="btn btn-sm btn-primary update-group-element" id="update-group"
                        data-id="">Lưu</button>
                    <button type="button" class="btn btn-sm btn-alt-secondary me-1"
                        data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>
</div>