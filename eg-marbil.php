 <?php
 include("func/conn.php");
 $cat_id = 1;

$sel_pro = $conn->query("SELECT * FROM product WHERE cat = '$cat_id'");
 include("incloud/header.php");
include("incloud/nav.php");
 ?>

    <!-- Hero Start -->
    <div class="container-fluid bg-primary hero-header mb-5">
        <div class="container text-center">
            <h1 class="display-4 text-white mb-3 animated slideInDown">الرخام المصري</h1>
            <!-- <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0 animated slideInDown">
                    <li class="breadcrumb-item"><a class="text-white" href="index.php">Home</a></li>
                     <li class="breadcrumb-item text-white active" aria-current="page">Products</li>
                </ol>
            </nav> -->
        </div>
    </div>
    <!-- Hero End -->


    <!-- Product Start -->
    <div class="container-fluid py-5">


        <div class="container">
            <div class="mx-auto text-center wow fadeIn" data-wow-delay="0.1s" style="max-width: 600px;">
                <h1 class="text-primary mb-3"><span class="fw-light text-dark">الرخام </span>المصري</h1>
                <p class="mb-5">الرخام المصري من افضل انواع الرخام حول العالم ويتميز باسعاره ف معرضنا نتميز بانتقاء افضل جوده بافضل سعر مع تركيب ممتاز وفنش عالي </p>
            </div>

            <div class="row g-4">
            <?php
foreach ($sel_pro as $row) {?>
                <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.1s">
                    <div class="product-item text-center border h-100 p-4">
                        <img class="img-fluid mb-4" src="admin/img/<?= $row['img'] ?>" alt="">
                        <div class="mb-2">
                            <small class="fa fa-star text-primary"></small>
                            <small class="fa fa-star text-primary"></small>
                            <small class="fa fa-star text-primary"></small>
                            <small class="fa fa-star text-primary"></small>
                            <small class="fa fa-star text-primary"></small>
                            <small>(99)</small>
                        </div>
                        <a href="" class="h6 d-inline-block mb-2"><?= $row['name'] ?></a>
                        <h5 class="text-primary mb-3"><?= $row['des'] ?></h5>
                        <h5 class="text-primary mb-3">
                            <?php
                           $cat_id = $row['cat'] ;
$sel_cat = $conn->query("SELECT * FROM cat WHERE id='$cat_id'");
$cat = $sel_cat->fetch_assoc();
  
print_r( $cat['name'] );
                            
                            ?>
                    </h5>
                        <h5 class="text-primary mb-3"><?= $row['brand'] ?></h5>
                     </div>
                </div>
                <!-- #region -->
<?php
}

            ?>
        </div>
                
        </div>
    </div>
    <!-- Product End -->


   <!-- #endregion -->


    <!-- Footer Start -->
 <?php
include("incloud/footer.php");

 ?>