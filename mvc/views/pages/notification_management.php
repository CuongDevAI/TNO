<div class="content" data-id="<?php echo $_SESSION["user_id"] ?>">
    <form action="#" method="POST" id="search-form" onsubmit="return false;">
        <div class="row mb-4">
            <div class="col-6 flex-grow-1">
                <div class="input-group">
                    <input type="text" class="form-control" id="search-input" name="search-input" placeholder="Tìm kiếm thông báo...">
                    <span class="input-group-text">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                </div>
            </div>
            <div data-role="thong_bao" và data-action="create" class="col-6 d-flex align-items-center justify-content-end gap-3">
                <a class="btn btn-hero btn-primary" href="./Notification/add"><i class="fa fa-fw fa-plus me-1"></i> THÊM MỚI THÔNG BÁO</a>
            </div>
        </div>
    </form>
    <div class="list-announces" id="list-announces">
        <!-- list  -->
    </div>
    <div class="row my-3">
        <?php if (isset($data["Plugin"]["pagination"])) require "./mvc/views/src/pagination.php" ?>
    </div>
</div>