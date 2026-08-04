<?php $currentYear=$_SESSION['currentY']; ?>
<div class="container">
          <div class="page-inner">
            <div class="page-header">
              <h4 class="page-title d-flex justify-content-between">Opti-Class - <span class="bg-white text-primary fs-4"><strong><?php echo $currentYear ?></strong></span></h4>
              <ul class="breadcrumbs">
                <li class="nav-home">
                  <a href="#">
                    <i class="icon-home"></i>
                  </a>
                </li>
                <li class="separator">
                  <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                  <a href=""><?php if(isset($headerMenu1)){ echo $headerMenu1 ;} ?></a>
                </li>
                <li class="separator">
                  <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                  <a href=""><?php if(isset($headerMenu2)){ echo $headerMenu2 ;} ?></a>
                </li>
                <li></li>
              </ul>
            </div>
        </div>
        