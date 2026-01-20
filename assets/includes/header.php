<?php
/**
 * Header Include File
 * This file contains the header navigation and logo
 * Include this file at the top of each page
 */

// Include config if not already included
if (!function_exists('getBasePath')) {
    require_once __DIR__ . '/config.php';
}

$basePath = getBasePath();
$currentPage = getCurrentPage();
?>
<!-- ======= Header ======= -->
<header id="header" class="header d-flex align-items-center">
  <div class="container d-flex align-items-center justify-content-between">

    <a href="<?php echo $basePath; ?>index.php" class="logo d-flex align-items-center" id="header-logo-link">
      <img src="<?php echo $basePath; ?>assets/img/bimlab-logo.png" alt="BIMLab HCMUT" class="img-fluid" id="header-logo-img" style="width: 150px; height: 900px;">
    </a>

    <i class="mobile-nav-toggle mobile-nav-show bi bi-list"></i>
    <i class="mobile-nav-toggle mobile-nav-hide d-none bi bi-x"></i>
    <nav id="navbar" class="navbar">
      <ul>
        <li><a href="<?php echo $basePath; ?>index.php" class="nav-link-home <?php echo ($currentPage === 'index.php' || $currentPage === 'index.html') ? 'active' : ''; ?>" data-translate="nav.home">Home</a></li>
        <li class="dropdown"><a href="#"><span data-translate="nav.about">About</span> <i class="bi bi-chevron-down dropdown-indicator"></i></a>
          <ul>
            <li><a href="<?php echo $basePath; ?>about/organizational-chart.html" class="nav-link-about" data-translate="nav_about.organizational_chart">Sơ đồ tổ chức</a></li>
            <li><a href="<?php echo $basePath; ?>about/vision-mission.html" class="nav-link-about" data-translate="nav_about.vision_mission">Tầm nhìn - Sứ mệnh</a></li>
            <li><a href="<?php echo $basePath; ?>about/core-values.html" class="nav-link-about" data-translate="nav_about.core_values">Giá trị cốt lõi</a></li>
            <li><a href="<?php echo $basePath; ?>about/people.html" class="nav-link-about" data-translate="nav_about.people">Con người</a></li>
          </ul>
        </li>
        <li class="dropdown"><a href="#"><span data-translate="nav.services">Services</span> <i class="bi bi-chevron-down dropdown-indicator"></i></a>
          <ul>
            <li><a href="<?php echo $basePath; ?>services/design-consulting.html" class="nav-link-services" data-translate="nav_services.design_consulting">Tư vấn thiết kế</a></li>
            <li><a href="<?php echo $basePath; ?>services/project-management-consulting.html" class="nav-link-services" data-translate="nav_services.project_management_consulting">Tư vấn quản lý dự án</a></li>
            <li><a href="<?php echo $basePath; ?>services/bim-consulting.html" class="nav-link-services" data-translate="nav_services.bim_consulting">Tư vấn BIM</a></li>
            <li><a href="<?php echo $basePath; ?>services/bim-implementation.html" class="nav-link-services" data-translate="nav_services.bim_implementation">Triển khai mô hình BIM</a></li>
            <li><a href="<?php echo $basePath; ?>services/experts-support.html" class="nav-link-services" data-translate="nav_services.experts_support">Experts and Engineers Support</a></li>
          </ul>
        </li>
        <li class="dropdown"><a href="#"><span data-translate="nav.education">Education</span> <i class="bi bi-chevron-down dropdown-indicator"></i></a>
          <ul>
            <li><a href="<?php echo $basePath; ?>services/education.html" class="nav-link-education" data-translate="nav_education.main_page">Trang chính</a></li>
            <li><a href="<?php echo $basePath; ?>services/bim-architecture.html" class="nav-link-education" data-translate="nav_education.bim_architecture">BIM kiến trúc</a></li>
            <li><a href="<?php echo $basePath; ?>services/bim-structure.html" class="nav-link-education" data-translate="nav_education.bim_structure">BIM kết cấu</a></li>
            <li><a href="<?php echo $basePath; ?>services/bim-mepf.html" class="nav-link-education" data-translate="nav_education.bim_mepf">BIM MEPF</a></li>
            <li><a href="<?php echo $basePath; ?>services/bim-bridge-road.html" class="nav-link-education" data-translate="nav_education.bim_bridge_road">BIM cầu đường</a></li>
            <li><a href="<?php echo $basePath; ?>services/tekla.html" class="nav-link-education" data-translate="nav_education.tekla">Tekla</a></li>
            <li><a href="<?php echo $basePath; ?>services/robot-design.html" class="nav-link-education" data-translate="nav_education.robot_design">Thiết kế nhà cao tầng và công nghiệp bằng Robot</a></li>
            <li><a href="<?php echo $basePath; ?>services/etabs-sap-design.html" class="nav-link-education" data-translate="nav_education.etabs_sap_design">Thiết kế nhà cao tầng và công nghiệp Etabs/Sap</a></li>
            <li><a href="<?php echo $basePath; ?>services/bim-qs.html" class="nav-link-education" data-translate="nav_education.bim_qs">BIM QS</a></li>
            <li><a href="<?php echo $basePath; ?>services/plaxis-geoslope.html" class="nav-link-education" data-translate="nav_education.plaxis_geoslope">Plaxis/Geoslope</a></li>
            <li><a href="<?php echo $basePath; ?>services/corporate-bim-training.html" class="nav-link-education" data-translate="nav_education.corporate_bim_training">Đào tạo BIM doanh nghiệp</a></li>
          </ul>
        </li>
        <li><a href="<?php echo $basePath; ?>projects.html" class="nav-link-projects" data-translate="nav.projects">Projects</a></li>
        <li><a href="<?php echo $basePath; ?>careers.html" class="nav-link-careers" data-translate="nav.careers">Careers</a></li>
        <li><a href="<?php echo $basePath; ?>blog/blog.html" class="nav-link-news" data-translate="nav.news">News</a></li>
        <li><a href="<?php echo $basePath; ?>contact.html" class="nav-link-contact" data-translate="nav.contact">Contact</a></li>
      </ul>
    </nav><!-- .navbar -->

    <!-- Language Switcher -->
    <div class="language-switcher dropdown">
      <a class="dropdown-toggle" href="#" role="button" id="languageDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <img src="<?php echo $basePath; ?>assets/img/flag/vi_flag.png" alt="VI" class="lang-flag-img" id="currentLangFlag">
        <span class="lang-text" id="currentLangText">VI</span>
        <i class="bi bi-chevron-down"></i>
      </a>
      <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="languageDropdown">
        <li>
          <a class="dropdown-item active" href="#" data-lang="vi" data-flag="<?php echo $basePath; ?>assets/img/flag/vi_flag.png">
            <img src="<?php echo $basePath; ?>assets/img/flag/vi_flag.png" alt="VI" class="lang-flag-img">
            <span>Tiếng Việt</span>
          </a>
        </li>
        <li>
          <a class="dropdown-item" href="#" data-lang="en" data-flag="<?php echo $basePath; ?>assets/img/flag/en_flag.png">
            <img src="<?php echo $basePath; ?>assets/img/flag/en_flag.png" alt="EN" class="lang-flag-img">
            <span>English</span>
          </a>
        </li>
      </ul>
    </div>

  </div>
</header><!-- End Header -->
