<div class="content">
    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">DANH SÁCH NHÓM QUYỀN</h3>
            <div class="block-options">
                <button data-role="nhom_quyen" data-action="create" type="button" class="btn btn-hero btn-primary" data-bs-toggle="modal"
                    data-bs-target="#modal-add-role"><i class="fa-regular fa-plus me-1"></i> Thêm nhóm quyền mới</button>
            </div>
        </div>
        <div class="block-content">
            <div class="row justify-content-center">
                <div class="col-md-11">
                    <form action="be_pages_ecom_orders.html" method="POST" onsubmit="return false;">
                        <div class="mb-4">
                            <div class="input-group">
                            </div>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-vcenter">
                            <thead>
                                <tr>
                                    <th class="text-center">Mã nhóm quyền</th>
                                    <th>Vai trò</th>
                                    <th class="text-center">Số người dùng</th>
                                    <th class="text-center col-header-action">Hành động</th>
                                </tr>
                            </thead>
                            <tbody id="list-roles"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-add-role" tabindex="-1" role="dialog" aria-labelledby="modal-add-role"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header" style="display: none;">
                <h5 class="modal-title add-role-element">Thêm mới nhóm quyền</h5>
                <h5 class="modal-title update-role-element">Chỉnh sửa nhóm quyền</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-1">
                <form class="form_role">
                    <div class="mb-2 text-center">
                        <label class="form-label" for="ten-nhom-quyen">TÍCH CHỌN LOẠI QUYỀN</label>
                        <input type="text" class="form-control form-control-alt" id="ten-nhom-quyen"
                            name="ten-nhom-quyen" placeholder="VD: Giảng viên">
                    </div>
                    <table class="table table-vcenter table-role">
                        <thead>
                            <tr>
                                <th>Tên quyền</th>
                                <th class="text-center">Xem</th>
                                <th class="text-center">Thêm mới</th>
                                <th class="text-center">Chỉnh sửa</th>
                                <th class="text-center">Xoá</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                            <tr>
                                <td>Người dùng</td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="nguoi_dung" value="view">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="nguoi_dung" value="create">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="nguoi_dung" value="update">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="nguoi_dung" value="delete">
                                </td>
                            </tr>
                            <tr>
                                <td>Học phần</td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="hoc_phan" value="view">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="hoc_phan" value="create">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="hoc_phan" value="update">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="hoc_phan" value="delete">
                                </td>
                            </tr>
                            <tr>
                                <td>Chương</td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="chuong" value="view">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="chuong" value="create">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="chuong" value="update">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="chuong" value="delete">
                                </td>
                            </tr>
                            <tr>
                                <td>Phân công</td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="phan_cong" value="view">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="phan_cong" value="create">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="phan_cong" value="update">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="phan_cong" value="delete">
                                </td>
                            </tr>
                            <tr>
                                <td>Nhóm học phần</td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="nhom_hoc_phan" value="view">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="nhom_hoc_phan" value="create">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="nhom_hoc_phan" value="update">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="nhom_hoc_phan" value="delete">
                                </td>
                            </tr>
                            <tr>
                                <td>Câu hỏi</td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="cau_hoi" value="view">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="cau_hoi" value="create">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="cau_hoi" value="update">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="cau_hoi" value="delete">
                                </td>
                            </tr>
                            <tr>
                                <td>Kì thi</td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="de_thi" value="view">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="de_thi" value="create">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="de_thi" value="update">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="de_thi" value="delete">
                                </td>
                            </tr>

                            <tr>
                                <td>Thông báo</td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="thong_bao" value="view">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="thong_bao" value="create">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="thong_bao" value="update">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="thong_bao" value="delete">
                                </td>
                            </tr>
                            <tr>
                                <td>Nhóm quyền</td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="nhom_quyen" value="view">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="nhom_quyen" value="create">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="nhom_quyen" value="update">
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" style="cursor: pointer;" type="checkbox" name="nhom_quyen" value="delete">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="row justify-content-around">
                        <div class="col-6 form-check form-switch d-flex justify-content-center gap-2">
                            <input class="form-check-input" style="cursor: pointer;" type="checkbox" value="join" id="join_de_thi"
                                name="sv_thi">
                            <label class="form-check-label" for="join_de_thi">Tham gia thi</label>
                        </div>
                        <div class="col-6 form-check form-switch d-flex justify-content-center gap-2">
                            <input class="form-check-input" style="cursor: pointer;" type="checkbox" value="join" id="join_hoc_phan"
                                name="sv_hoc_phan">
                            <label class="form-check-label" for="join_hoc_phan">Tham gia học phần</label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <input type="hidden" name="ma_nhom_quyen">
                <button type="button" class="btn btn-sm btn-primary add-role-element" id="save-role">Thêm nhóm quyền</button>
                <button type="button" class="btn btn-sm btn-primary update-role-element" id="update-role-btn">Cập nhật</button>
                <button type="button" class="btn btn-sm btn-alt-secondary" data-bs-dismiss="modal">Huỷ</button>
            </div>
        </div>
    </div>
</div>