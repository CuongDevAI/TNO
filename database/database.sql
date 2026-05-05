SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- tạo bảng nhóm quyền
CREATE TABLE `nhom_quyen` (
  `ma_nhom_quyen` int(11) NOT NULL,
  `ten_nhom_quyen` varchar(50) NOT NULL,
  `trang_thai` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
-- set auto
ALTER TABLE `nhom_quyen`
ADD PRIMARY KEY (`ma_nhom_quyen`),
MODIFY `ma_nhom_quyen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

INSERT INTO `nhom_quyen` (`ma_nhom_quyen`, `ten_nhom_quyen`, `trang_thai`) VALUES
(1, 'Admin', 1),
(10, 'Giảng viên', 1),
(100, 'Sinh viên', 1);

-- tạo bảng người dùng
CREATE TABLE `nguoi_dung` (
  `email` varchar(255) NOT NULL,
  `id` varchar(50) NOT NULL,
  `google_id` varchar(150) DEFAULT NULL,
  `ho_ten` varchar(255) NOT NULL,
  `gioi_tinh` tinyint(1) DEFAULT NULL,
  `ngay_sinh` date DEFAULT '1999-09-09',
  `avatar` varchar(255) DEFAULT NULL,
  `ngay_tham_gia` datetime NOT NULL DEFAULT current_timestamp(),
  `mat_khau` varchar(60) DEFAULT NULL,
  `trang_thai` int(11) NOT NULL,
  `token` varchar(255) DEFAULT NULL,
  `otp` varchar(10) DEFAULT NULL,
  `ma_nhom_quyen` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- set key
ALTER TABLE `nguoi_dung`
ADD PRIMARY KEY (`id`),
ADD KEY `FK_NGUOIDUNG_NHOMQUYEN` (`ma_nhom_quyen`);

INSERT INTO `nguoi_dung` (`email`, `id`, `google_id`, `ho_ten`, `gioi_tinh`, `ngay_sinh`, `avatar`, `ngay_tham_gia`, `mat_khau`, `trang_thai`, `token`, `otp`, `ma_nhom_quyen`) VALUES
('cuongcfvtc.vv@gmail.com', 123123, NULL, 'Hứa Văn Cường', 1, '2023-04-23', NULL, '2023-04-24', '$2y$10$aJQyiREtG6wU1XxQ1hS1BOyLGo4Ac02zXTRxuRIgG9S9l6cbMxJpG', 1, NULL, NULL, 1);


-- tạo bảng phân quyền
CREATE TABLE `phan_quyen` (
    `ma_nhom_quyen` int(11) NOT NULL,
    `chuc_nang` varchar(50) NOT NULL,
    `hanh_dong` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- set key
ALTER TABLE `phan_quyen`
ADD PRIMARY KEY (`ma_nhom_quyen`,`chuc_nang`,`hanh_dong`) USING BTREE,
ADD key `hanh_dong` (`chuc_nang`) USING BTREE;


-- thêm dữ liệu phân quyền
INSERT INTO `phan_quyen` (`ma_nhom_quyen`, `chuc_nang`, `hanh_dong`) VALUES
(1, 'cau_hoi', 'create'),
(1, 'cau_hoi', 'delete'),
(1, 'cau_hoi', 'update'),
(1, 'cau_hoi', 'view'),
(1, 'chuong', 'create'),
(1, 'chuong', 'delete'),
(1, 'chuong', 'update'),
(1, 'chuong', 'view'),
(1, 'de_thi', 'create'),
(1, 'de_thi', 'delete'),
(1, 'de_thi', 'update'),
(1, 'de_thi', 'view'),
(1, 'hoc_phan', 'create'),
(1, 'hoc_phan', 'delete'),
(1, 'hoc_phan', 'update'),
(1, 'hoc_phan', 'view'),
(1, 'nhom_hoc_phan', 'create'),
(1, 'nhom_hoc_phan', 'delete'),
(1, 'nhom_hoc_phan', 'update'),
(1, 'nhom_hoc_phan', 'view'),
(1, 'nguoi_dung', 'create'),
(1, 'nguoi_dung', 'delete'),
(1, 'nguoi_dung', 'update'),
(1, 'nguoi_dung', 'view'),
(1, 'nhom_quyen', 'create'),
(1, 'nhom_quyen', 'delete'),
(1, 'nhom_quyen', 'update'),
(1, 'nhom_quyen', 'view'),
(1, 'phan_cong', 'create'),
(1, 'phan_cong', 'delete'),
(1, 'phan_cong', 'update'),
(1, 'phan_cong', 'view'),
(1, 'thong_bao', 'create'),
(1, 'thong_bao', 'delete'),
(1, 'thong_bao', 'update'),
(1, 'thong_bao', 'view');




-- tạo bảng môn học
CREATE TABLE `hoc_phan` (
  `ma_hoc_phan` int(11) NOT NULL,
  `ten_hoc_phan` varchar(255) NOT NULL,
  `so_tin_chi` int(11) DEFAULT NULL,
  `so_tiet_ly_thuyet` int(11) DEFAULT NULL,
  `so_tiet_thuc_hanh` int(11) DEFAULT NULL,
  `trang_thai` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- set key
ALTER TABLE `hoc_phan`
  ADD PRIMARY KEY (`ma_hoc_phan`);

-- tạo bảng chương
CREATE TABLE `chuong` (
  `ma_chuong` int(11) NOT NULL,
  `ten_chuong` varchar(255) NOT NULL,
  `ma_hoc_phan` int(11) NOT NULL,
  `trang_thai` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
-- set auto
ALTER TABLE `chuong`
	ADD KEY (`ma_chuong`),
  MODIFY `ma_chuong` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

-- tạo bảng phân công
CREATE TABLE `phan_cong` (
  `ma_hoc_phan` int(11) NOT NULL,
  `ma_nguoi_dung` varchar(50) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- set key
ALTER TABLE `phan_cong`
ADD PRIMARY KEY (`ma_hoc_phan`,`ma_nguoi_dung`),
ADD KEY `FK_giangday_nguoi_dung` (`ma_nguoi_dung`);

-- tạo bảng nhóm
CREATE TABLE `nhom_hoc_phan` (
  `ma_nhom_hp` int(11) NOT NULL,
  `ten_nhom_hp` varchar(255) NOT NULL,
  `ma_moi` varchar(50) DEFAULT NULL,
  `si_so` int(11) DEFAULT 0,
  `ghi_chu` varchar(255) DEFAULT NULL,
  `nam_hoc` varchar(255) DEFAULT NULL,
  `hoc_ky` varchar(255) DEFAULT NULL,
  `trang_thai` tinyint(1) DEFAULT 1,
  `hien_thi` tinyint(1) DEFAULT 1,
  `giang_vien` varchar(50) NOT NULL DEFAULT '',
  `ma_hoc_phan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
-- set key + auto
ALTER TABLE `nhom_hoc_phan`
  ADD PRIMARY KEY (`ma_nhom_hp`),
  MODIFY `ma_nhom_hp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

-- tạo bảng chi_tiet_nhom
CREATE TABLE `chi_tiet_nhom_hoc_phan` (
  `ma_nhom_hp` int(11) NOT NULL,
  `ma_nguoi_dung` varchar(50) NOT NULL DEFAULT '0',
  `hien_thi` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- set key
ALTER TABLE `chi_tiet_nhom_hoc_phan`
  ADD PRIMARY KEY (`ma_nhom_hp`,`ma_nguoi_dung`),
  ADD KEY `FK_CHITIETNHOM_NGUOIDUNG` (`ma_nguoi_dung`);

-- trigger siso
DELIMITER $$
CREATE TRIGGER `update_group_participants_after_delete` AFTER DELETE ON `chi_tiet_nhom_hoc_phan` FOR EACH ROW UPDATE nhom_hoc_phan
SET si_so = 
(SELECT count(*) FROM chi_tiet_nhom_hoc_phan where ma_nhom_hp = OLD.ma_nhom_hp)
WHERE ma_nhom_hp = OLD.ma_nhom_hp
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `update_group_participants_after_insert` AFTER INSERT ON `chi_tiet_nhom_hoc_phan` FOR EACH ROW UPDATE nhom_hoc_phan
SET si_so = 
(SELECT count(*) FROM chi_tiet_nhom_hoc_phan where ma_nhom_hp = NEW.ma_nhom_hp)
WHERE ma_nhom_hp = NEW.ma_nhom_hp
$$
DELIMITER ;

-- set trigger
DELIMITER $$
CREATE TRIGGER `delete_chi_tiet_nhom_hoc_phan_by_id` BEFORE DELETE ON `nguoi_dung` FOR EACH ROW DELETE FROM chi_tiet_nhom_hoc_phan WHERE chi_tiet_nhom_hoc_phan.ma_nguoi_dung = OLD.id
$$
DELIMITER ;

-- tạo bảng câu hỏi
CREATE TABLE `cau_hoi` (
  `ma_cau_hoi` int(11) NOT NULL,
  `noi_dung_ch` varchar(500) NOT NULL,
  `do_kho` int(11) NOT NULL,
  `ma_hoc_phan` int(11) NOT NULL,
  `ma_chuong` int(11) NOT NULL,
  `nguoi_tao` varchar(50) DEFAULT NULL,
  `trang_thai` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- set key
ALTER TABLE `cau_hoi`
  ADD PRIMARY KEY (`ma_cau_hoi`),
  ADD KEY `FK_CAUHOI_NGUOIDUNG` (`nguoi_tao`),
  ADD KEY `FK_CAUHOI_CHUONG` (`ma_chuong`),
  ADD KEY `FK_CAUHOI_HOCPHAN` (`ma_hoc_phan`);

-- set auto
ALTER TABLE `cau_hoi`
  MODIFY `ma_cau_hoi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;


-- tạo bảng câu trả lời
CREATE TABLE `cau_tra_loi` (
  `ma_cau_tl` int(11) NOT NULL,
  `ma_cau_hoi` int(11) NOT NULL,
  `noi_dung_tl` varchar(500) NOT NULL,
  `la_dap_an` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- set key
ALTER TABLE `cau_tra_loi`
  ADD PRIMARY KEY (`ma_cau_tl`),
  ADD KEY `FK_CAUTRALOI_CAUHOI` (`ma_cau_hoi`);

-- set auto
ALTER TABLE `cau_tra_loi`
  MODIFY `ma_cau_tl` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;


-- tạo bảng đề thì
CREATE TABLE `de_thi` (
  `ma_de_thi` int(11) NOT NULL,
  `hoc_phan_thi` int(11) DEFAULT NULL,
  `nguoi_tao` varchar(50) DEFAULT NULL,
  `ten_de_thi` varchar(255) DEFAULT NULL,
  `thoi_gian_tao` datetime DEFAULT current_timestamp(),
  `thoi_gian_thi` int(11) DEFAULT NULL,
  `thoi_gian_bat_dau` datetime DEFAULT NULL,
  `thoi_gian_ket_thuc` datetime DEFAULT NULL,
  `hien_thi_bai_lam` tinyint(1) DEFAULT NULL,
  `xem_diem_thi` tinyint(1) DEFAULT NULL,
  `xem_dap_an` tinyint(1) DEFAULT NULL,
  `dao_cau_hoi` tinyint(1) DEFAULT NULL,
  `dao_dap_an` tinyint(1) DEFAULT NULL,
  `nop_bai_chuyen_tab` tinyint(1) DEFAULT NULL,
  `loai_de` int(11) DEFAULT NULL,
  `so_cau_de` int(11) DEFAULT NULL,
  `so_cau_tb` int(11) DEFAULT NULL,
  `so_cau_kho` int(11) DEFAULT NULL,
  `trang_thai` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- set key + auto
ALTER TABLE `de_thi`
ADD PRIMARY KEY (`ma_de_thi`),
MODIFY `ma_de_thi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

-- tạo bảng chi tiết đè thi
CREATE TABLE `de_thi_thu_cong` (
  `ma_de_thi` int(11) NOT NULL,
  `ma_cau_hoi` int(11) NOT NULL,
  `thu_tu` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- set key
ALTER TABLE `de_thi_thu_cong`
ADD PRIMARY KEY (`ma_de_thi`,`ma_cau_hoi`),
ADD KEY `FK_CHITIETDETHI_CAUHOI` (`ma_cau_hoi`);

-- tạo bảng chi tiết kết quả
CREATE TABLE `chi_tiet_ket_qua` (
  `ma_kq` int(11) NOT NULL,
  `ma_cau_hoi` int(11) NOT NULL,
  `dap_an_chon` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
-- set key
ALTER TABLE `chi_tiet_ket_qua`
  ADD PRIMARY KEY (`ma_kq`,`ma_cau_hoi`),
  ADD KEY `FK_CHITIETKETQUA_CAUHOI` (`ma_cau_hoi`),
  ADD KEY `FK_CHITIETKETQUA_CAUTRALOI` (`dap_an_chon`);

-- tạo bảng đề thi tự dộng
CREATE TABLE `de_thi_tu_dong` (
  `ma_de_thi` int(11) NOT NULL,
  `ma_chuong` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- set key 
ALTER TABLE `de_thi_tu_dong`
ADD PRIMARY KEY (`ma_de_thi`,`ma_chuong`),
ADD KEY `FK_DETHITUDONG_CHUONG` (`ma_chuong`);

-- tạo bảng kết quả 
CREATE TABLE `ket_qua_thi` (
  `ma_kq` int(11) NOT NULL,
  `ma_de_thi` int(11) NOT NULL,
  `ma_nguoi_dung` varchar(50) NOT NULL DEFAULT '',
  `diem_thi` double DEFAULT NULL,
  `thoi_gian_vao_thi` datetime DEFAULT current_timestamp(),
  `thoi_gian_lam_bai` int(11) DEFAULT NULL,
  `so_cau_dung` int(11) DEFAULT NULL,
  `so_lan_chuyen_tab` int(11) DEFAULT 0,
  `so_lan_thoat` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- set key + auto
ALTER TABLE `ket_qua_thi`
  ADD PRIMARY KEY (`ma_de_thi`,`ma_nguoi_dung`),
  ADD UNIQUE KEY `stt` (`ma_kq`) USING BTREE,
  ADD KEY `FK_KETQUA_NGUOIDUNG` (`ma_nguoi_dung`),
  MODIFY `ma_kq` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

-- tao bảng giao đề thi
CREATE TABLE `giao_de_thi` (
  `ma_de_thi` int(11) NOT NULL,
  `ma_nhom_hp` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--  set key
ALTER TABLE `giao_de_thi`
  ADD PRIMARY KEY (`ma_de_thi`,`ma_nhom_hp`),
  ADD KEY `FK_GIAODETHI_NHOM` (`ma_nhom_hp`);

-- tạo bảng thông báo
CREATE TABLE `thong_bao` (
  `ma_tb` int(11) NOT NULL,
  `noi_dung_tb` varchar(255) DEFAULT NULL,
  `thoi_gian_tao` datetime DEFAULT NULL,
  `nguoi_tao` varchar(50) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- setkey + auto
ALTER TABLE `thong_bao`
  ADD PRIMARY KEY (`ma_tb`),
  ADD KEY `FK_THONGBAO_NGUOIDUNG` (`nguoi_tao`),
  MODIFY `ma_tb` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

-- tạo bảng chi tiết thông báo
CREATE TABLE `chi_tiet_thong_bao` (
  `ma_tb` int(11) NOT NULL,
  `ma_nhom_hp` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- set key
ALTER TABLE `chi_tiet_thong_bao`
  ADD PRIMARY KEY (`ma_tb`,`ma_nhom_hp`),
  ADD KEY `FK_CHITIETTHONGBAO_NHOM` (`ma_nhom_hp`);



-- 
-- set ràng buộc cho các bảng
-- 

ALTER TABLE `cau_hoi`
  ADD CONSTRAINT `FK_CAUHOI_CHUONG` FOREIGN KEY (`ma_chuong`) REFERENCES `chuong` (`ma_chuong`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `FK_CAUHOI_HOCPHAN` FOREIGN KEY (`ma_hoc_phan`) REFERENCES `hoc_phan` (`ma_hoc_phan`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- set ràng buộc cho bảng `cau_tra_loi`
--
ALTER TABLE `cau_tra_loi`
  ADD CONSTRAINT `FK_CAUTRALOI_CAUHOI` FOREIGN KEY (`ma_cau_hoi`) REFERENCES `cau_hoi` (`ma_cau_hoi`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- set ràng buộc cho bảng `de_thi_thu_cong`
--
ALTER TABLE `de_thi_thu_cong`
  ADD CONSTRAINT `FK_DETHITHUCONG_CAUHOI` FOREIGN KEY (`ma_cau_hoi`) REFERENCES `cau_hoi` (`ma_cau_hoi`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `FK_DETHITHUCONG_DETHI` FOREIGN KEY (`ma_de_thi`) REFERENCES `de_thi` (`ma_de_thi`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- set ràng buộc cho bảng `chi_tiet_ket_qua`
--
ALTER TABLE `chi_tiet_ket_qua`
  ADD CONSTRAINT `FK_CHITIETKETQUA_CAUHOI` FOREIGN KEY (`ma_cau_hoi`) REFERENCES `cau_hoi` (`ma_cau_hoi`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `FK_CHITIETKETQUA_CAUTRALOI` FOREIGN KEY (`dap_an_chon`) REFERENCES `cau_tra_loi` (`ma_cau_tl`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `FK_CHITIETKETQUA_KETQUA` FOREIGN KEY (`ma_kq`) REFERENCES `ket_qua_thi` (`ma_kq`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- set ràng buộc cho bảng `chi_tiet_nhom_hoc_phan`
--
ALTER TABLE `chi_tiet_nhom_hoc_phan`
  ADD CONSTRAINT `FK_CHITIETNHOM_NHOM` FOREIGN KEY (`ma_nhom_hp`) REFERENCES `nhom_hoc_phan` (`ma_nhom_hp`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `FK_CHITIETNHOM_NGUOIDUNG` FOREIGN KEY (`ma_nguoi_dung`) REFERENCES `nguoi_dung` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- set ràng buộc cho bảng `phan_quyen`
--
ALTER TABLE `phan_quyen`
  ADD CONSTRAINT `FK_PHANQUYEN_NHOMQUYEN` FOREIGN KEY (`ma_nhom_quyen`) REFERENCES `nhom_quyen` (`ma_nhom_quyen`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- set ràng buộc cho bảng `chi_tiet_thong_bao`
--
ALTER TABLE `chi_tiet_thong_bao`
  ADD CONSTRAINT `FK_CHITIETTHONGBAO_NHOM` FOREIGN KEY (`ma_nhom_hp`) REFERENCES `nhom_hoc_phan` (`ma_nhom_hp`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `FK_CHITIETTHONGBAO_THONGBAO` FOREIGN KEY (`ma_tb`) REFERENCES `thong_bao` (`ma_tb`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- set ràng buộc cho bảng `chuong`
--
ALTER TABLE `chuong`
  ADD CONSTRAINT `FK_CHUONG_HOCPHAN` FOREIGN KEY (`ma_hoc_phan`) REFERENCES `hoc_phan` (`ma_hoc_phan`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- set ràng buộc cho bảng `de_thi_tu_dong`
--
ALTER TABLE `de_thi_tu_dong`
  ADD CONSTRAINT `FK_DETHITUDONG_CHUONG` FOREIGN KEY (`ma_chuong`) REFERENCES `chuong` (`ma_chuong`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `FK_DETHITUDONG_DETHI` FOREIGN KEY (`ma_de_thi`) REFERENCES `de_thi` (`ma_de_thi`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- set ràng buộc cho bảng `giao_de_thi`
--
ALTER TABLE `giao_de_thi`
  ADD CONSTRAINT `FK_GIAODETHI_DETHI` FOREIGN KEY (`ma_de_thi`) REFERENCES `de_thi` (`ma_de_thi`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `FK_GIAODETHI_NHOM` FOREIGN KEY (`ma_nhom_hp`) REFERENCES `nhom_hoc_phan` (`ma_nhom_hp`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- set ràng buộc cho bảng `ket_qua_thi`
--
ALTER TABLE `ket_qua_thi`
  ADD CONSTRAINT `FK_KETQUA_DETHI` FOREIGN KEY (`ma_de_thi`) REFERENCES `de_thi` (`ma_de_thi`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `FK_KETQUA_NGUOIDUNG` FOREIGN KEY (`ma_nguoi_dung`) REFERENCES `nguoi_dung` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- set ràng buộc cho bảng `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  ADD CONSTRAINT `FK_NGUOIDUNG_NHOMQUYEN` FOREIGN KEY (`ma_nhom_quyen`) REFERENCES `nhom_quyen` (`ma_nhom_quyen`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- set ràng buộc cho bảng `nhom_hoc_phan`
--
ALTER TABLE `nhom_hoc_phan`
  ADD CONSTRAINT `FK_NHOMHOCPHAN` FOREIGN KEY (`ma_hoc_phan`) REFERENCES `hoc_phan` (`ma_hoc_phan`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- set ràng buộc cho bảng `phan_cong`
--
ALTER TABLE `phan_cong`
  ADD CONSTRAINT `FK_GIANGDAY_HOCPHAN` FOREIGN KEY (`ma_hoc_phan`) REFERENCES `hoc_phan` (`ma_hoc_phan`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `FK_PHANCONG_NGUOIDUNG` FOREIGN KEY (`ma_nguoi_dung`) REFERENCES `nguoi_dung` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;