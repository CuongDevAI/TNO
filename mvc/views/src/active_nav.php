<?php
$GLOBALS['navbar'] = [
    array(
        'name'  => 'Sinh viên',
        'type'  => 'heading',
        'navbarItem' => [
            array(
                'name'  => 'Nhóm học phần',
                'icon'  => 'fa-solid fa-people-roof',
                'url'   => 'Student/Group',
                'role' => 'sv_hoc_phan'
            ),
            array(
                'name'  => 'Kỳ thi',
                'icon'  => 'fa fa-graduation-cap',
                'url'   => 'Student/Test',
                'role' => 'sv_thi'
            ),
        ]
    ),
    array(
        'name'  => 'Quản lý',
        'type'  => 'heading',
        'navbarItem' => [
            array(
                'name'  => 'Người dùng',
                'icon'  => 'fa-solid fa-user-gear',
                'url'   => 'User',
                'role' => 'nguoi_dung'
            ),
            array(
                'name'  => 'Học phần',
                'icon'  => 'fa-solid fa-swatchbook',
                'url'   => 'Subject',
                'role' => 'hoc_phan'
            ),
            array(
                'name'  => 'Phân công',
                'icon'  => 'fa fa-person-harassing',
                'url'   => 'Assignment',
                'role' => 'phan_cong'
            ),
            array(
                'name'  => 'Nhóm học phần',
                'icon'  => 'fa-solid fa-people-roof',
                'url'   => 'SubjectGroup',
                'role' => 'nhom_hoc_phan'
            ),
            array(
                'name'  => 'Câu hỏi',
                'icon'  => 'fa-regular fa-circle-question',
                'url'   => 'Question',
                'role' => 'cau_hoi'
            ),
            array(
                'name'  => 'Kỳ thi',
                'icon'  => 'fa-solid fa-graduation-cap',
                'url'   => 'Test',
                'role' => 'de_thi'
            ),
            array(
                'name'  => 'Thông báo',
                'icon'  => 'fa-solid fa-comments',
                'url'   => 'Notification',
                'role' => 'thong_bao'
            ),
        ]
    ),
    array(
        'name'  => 'Quản trị',
        'type'  => 'heading',
        'navbarItem' => [
            array(
                'name'  => 'Nhóm quyền',
                'icon'  => 'fa fa-users-gear',
                'url'   => 'Role',
                'role' => 'nhom_quyen'
            ),
        ]
    )
];

// Xử lý url để active navbar
function getActiveNav()
{
    $directoryURI = $_SERVER['REQUEST_URI'];
    $path = parse_url($directoryURI, PHP_URL_PATH);
    $components = array_filter(explode('/', trim($path, '/')));
    $components = array_values($components);

    // Lấy toàn bộ đường dẫn sau /TNO/ dưới dạng chuỗi
    $current_path = implode('/', array_slice($components, 1));
    $current = !empty($current_path) ? $current_path : '';

    // Ưu tiên ánh xạ Test/start thành Student/Test
    if (strpos($current, 'Test/start') === 0) {
        return 'Student/Test';
    }

    // Ưu tiên Student nếu có
    if (isset($components[1]) && $components[1] === 'Student' && isset($components[2])) {
        return 'Student/' . implode('/', array_slice($components, 2));
    }

    return $current;
}

function build_navbar()
{
    // Loại bỏ các navbar item không có trong session nhóm quyền
    foreach ($GLOBALS['navbar'] as $key => $nav) {
        if (isset($nav['navbarItem'])) {
            foreach ($nav['navbarItem'] as $key1 => $navItem) {
                if (isset($navItem['role']) && !array_key_exists($navItem['role'], $_SESSION['user_role'])) {
                    unset($GLOBALS['navbar'][$key]['navbarItem'][$key1]);
                }
            }
            if (empty($GLOBALS['navbar'][$key]['navbarItem'])) {
                unset($GLOBALS['navbar'][$key]);
            }
        }
    }

    // Tạo navbar
    $html = '';
    $current_page = getActiveNav();
    foreach ($GLOBALS['navbar'] as $nav) {
        if (isset($nav['navbarItem']) && isset($nav['type']) && count($nav['navbarItem']) > 0) {
            $is_heading_active = false;
            $active_item = '';
            foreach ($nav['navbarItem'] as $navItem) {
                if (strpos($current_page, $navItem['url']) === 0) {
                    $is_heading_active = true;
                    if (empty($active_item) || strlen($navItem['url']) > strlen($active_item)) {
                        $active_item = $navItem['url'];
                    }
                }
            }
            $html .= "<li class=\"nav-main-heading" . ($is_heading_active ? " active" : "") . "\">" . $nav['name'] . "</li>";
            foreach ($nav['navbarItem'] as $navItem) {
                $link_name = '<span class="nav-main-link-name">' . $navItem['name'] . '</span>' . "\n";
                $link_icon = '<i class="nav-main-link-icon ' . $navItem['icon'] . '"></i>' . "\n";
                $html .= "<li class=\"nav-main-item\">" . "\n";
                $is_active = (strpos($current_page, $navItem['url']) === 0 && $navItem['url'] === $active_item) ? " active" : "";
                $html .= "<a class=\"nav-main-link" . $is_active . "\" href=\"./" . $navItem['url'] . "\">";
                $html .= $link_icon;
                $html .= $link_name;
                $html .= "</a></li>\n";
            }
        }
    }
    echo $html;
}
