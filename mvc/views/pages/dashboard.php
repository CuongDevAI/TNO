<div class="content">
    <div class="js-slider slick-dotted-inner slick-dotted-white" data-dots="true" data-autoplay="true"
        data-autoplay-speed="6000">
        <div>
            <img class="img-fluid" src="./style/media/photos/1.png" alt="">
        </div>
        <div>
            <img class="img-fluid" src="./style/media/photos/2.png" alt="">
        </div>
        <div>
            <img class="img-fluid" src="./style/media/photos/3.png" alt="">
        </div>
        <div>
            <img class="img-fluid" src="./style/media/photos/4.png" alt="">
        </div>
        <div>
            <img class="img-fluid" src="./style/media/photos/5.png" alt="">
        </div>
    </div>
</div>
<div class="modal fade" id="modal-onboarding" tabindex="-1" role="dialog" aria-labelledby="modal-onboarding"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content rounded overflow-hidden bg-image bg-image-bottom border-0"
            style="background-image: url('style/media/photos/TNO.png');">
            <div class="row">
                <div class="col-md-5">

                </div>
                <div class="col-md-7">
                    <div class="bg-body-extra-light shadow-lg">
                        <div class="js-slider slick-dotted-inner" data-dots="true" data-arrows="false"
                            data-infinite="false">
                            <div class="p-5">
                                <div class="p-3 text-end text-md-end">
                                    <a class="fw-semibold" href="#" data-bs-dismiss="modal" aria-label="Close">
                                        Để sau
                                    </a>
                                </div>
                                <i class="fa fa-award fa-3x text-muted my-4"></i>
                                <h3 class="fs-2 fw-light mb-2">Chào mừng bạn đến với hệ thống <span class="text-primary fw-semibold">TN Online</span> !</h3>
                                <p class="text-muted">
                                    Hệ thống thi trực tuyến và quản lý sinh viên Online, để có thể sử dụng đầy đủ các tính năng của chúng mình bạn vui lòng cho <span class="text-primary fw-semibold">TNO</span> xin thêm một chút thông tin của bạn nhé <i class="fa-solid fa-heart"></i>
                                </p>
                                <button type="button" class="btn btn-alt-primary mb-4"
                                    onclick="jQuery('.js-slider').slick('slickGoTo', 1);">
                                    Đồng ý <i class="fa fa-arrow-right ms-1"></i>
                                </button>
                            </div>
                            <div class="slick-slide p-5">
                                <i class="fa fa-user-check fa-3x text-muted my-4 mt-5 pt-5"></i>
                                <h3 class="fs-2 fw-light">Cập nhật Email của bạn </h3>
                                <form class="mb-4">
                                    <div class="mb-4">
                                        <input type="text" class="form-control form-control-alt" id="email"
                                            name="onboard-first-name" placeholder="Nhập địa chỉ email của bạn ...">
                                    </div>
                                </form>

                                <button type="button" class="btn btn-primary mb-4" id="btn-email">
                                    Cập nhật <i class="fa fa-check opacity-50 ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>