<?php include __DIR__ . "/../src/active_nav.php" ?>
<?php require __DIR__ . "/../src/head.php" ?>
<body>
    <!-- Page Container -->
    <div id="page-container" class="sidebar-o sidebar-light enable-page-overlay side-scroll page-header-fixed main-content-narrow remember-theme">
        <?php 
        include __DIR__ . "/../src/navbar.php";
        include __DIR__ . "/../src/header.php";
        ?>
        <!-- Main Container -->
        <main id="main-container">
        <!-- Page Content -->
        <?php include "./mvc/views/pages/".$data['Page'].".php" ?>
        <!-- END Page Content -->
        </main>
        <?php include __DIR__ . "/../src/footer.php" ?>
    </div>
    <!-- END Page Container -->
    <?php include __DIR__ . "/../src/script.php" ?>
</body>
</html>

