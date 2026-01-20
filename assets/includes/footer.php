<?php
/**
 * Footer Include File
 * This file contains the footer with contact info and links
 * Include this file at the bottom of each page
 */

// Include config if not already included
if (!function_exists('getBasePath')) {
    require_once __DIR__ . '/config.php';
}

$basePath = getBasePath();
?>
<!-- ======= Footer ======= -->
<footer id="footer" class="footer">

  <div class="footer-content position-relative">
    <div class="container">
      <div class="row">

        <div class="col-lg-4 col-md-6">
          <div class="footer-info">
            <h3>BIMLab</h3>
            <p>
              1 phần Tầng 4 - Cao Ốc Thoại Ngọc Hầu (ResGreen Tower) <br>
              số 7A Thoại Ngọc Hầu, Phường Tân Phú, TP Hồ Chí Minh, Việt Nam<br><br>
              <strong>Phone:</strong> 0888694788<br>
              <strong>Email:</strong> info@bimlab.com<br>
            </p>
            <div class="social-links d-flex mt-3">
              <a href="#" class="d-flex align-items-center justify-content-center"><i class="bi bi-twitter"></i></a>
              <a href="#" class="d-flex align-items-center justify-content-center"><i class="bi bi-facebook"></i></a>
              <a href="#" class="d-flex align-items-center justify-content-center"><i class="bi bi-instagram"></i></a>
              <a href="#" class="d-flex align-items-center justify-content-center"><i class="bi bi-linkedin"></i></a>
            </div>
          </div>
        </div><!-- End footer info column-->

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="<?php echo $basePath; ?>index.html">Home</a></li>
            <li><a href="<?php echo $basePath; ?>about/organizational-chart.html">About us</a></li>
            <li><a href="<?php echo $basePath; ?>services/design-consulting.html">Services</a></li>
            <li><a href="#">Terms of service</a></li>
            <li><a href="#">Privacy policy</a></li>
          </ul>
        </div><!-- End footer links column-->

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><a href="<?php echo $basePath; ?>services/design-consulting.html">Tư vấn thiết kế</a></li>
            <li><a href="<?php echo $basePath; ?>services/project-management-consulting.html">Tư vấn quản lý dự án</a></li>
            <li><a href="<?php echo $basePath; ?>services/bim-consulting.html">Tư vấn BIM</a></li>
            <li><a href="<?php echo $basePath; ?>services/bim-implementation.html">Triển khai mô hình BIM</a></li>
            <li><a href="<?php echo $basePath; ?>services/experts-support.html">Experts Support</a></li>
          </ul>
        </div><!-- End footer links column-->

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Education</h4>
          <ul>
            <li><a href="<?php echo $basePath; ?>services/education.html">Trang chính</a></li>
            <li><a href="<?php echo $basePath; ?>services/bim-architecture.html">BIM kiến trúc</a></li>
            <li><a href="<?php echo $basePath; ?>services/bim-structure.html">BIM kết cấu</a></li>
            <li><a href="<?php echo $basePath; ?>services/bim-mepf.html">BIM MEPF</a></li>
            <li><a href="<?php echo $basePath; ?>services/tekla.html">Tekla</a></li>
          </ul>
        </div><!-- End footer links column-->

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Quick Links</h4>
          <ul>
            <li><a href="<?php echo $basePath; ?>projects.html">Projects</a></li>
            <li><a href="<?php echo $basePath; ?>careers.html">Careers</a></li>
            <li><a href="<?php echo $basePath; ?>blog/blog.html">News</a></li>
            <li><a href="<?php echo $basePath; ?>contact.html">Contact</a></li>
          </ul>
        </div><!-- End footer links column-->

      </div>
    </div>
  </div>

  <div class="footer-legal text-center position-relative">
    <div class="container">
      <div class="copyright">
        &copy; Copyright <strong><span>BIMLab</span></strong>. All Rights Reserved
      </div>
      <div class="credits">
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> Distributed by <a
          href="https://themewagon.com">ThemeWagon</a>
      </div>
    </div>
  </div>

</footer>
<!-- End Footer -->

<a href="#" class="scroll-top d-flex align-items-center justify-content-center"><i
    class="bi bi-arrow-up-short"></i></a>

<div id="preloader"></div>
