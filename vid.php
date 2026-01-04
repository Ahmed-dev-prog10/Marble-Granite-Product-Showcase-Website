 <?php
include("func/conn.php");
$sel_vid = $conn->query("SELECT * FROM videos");
include("incloud/header.php");
include("incloud/nav.php");
?>

<!-- Hero Start -->
<div class="container-fluid bg-primary hero-header mb-5">
    <div class="container text-center">
        <h1 class="display-4 text-white mb-3 animated slideInDown">فيديوهات لأعمالنا</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center mb-0 animated slideInDown">
                <li class="breadcrumb-item"><a class="text-white" href="index.php">Home</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page">Videos</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Hero End -->

<!-- Videos Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="mx-auto text-center wow fadeIn" data-wow-delay="0.1s" style="max-width: 600px;">
            <h1 class="text-primary mb-3"><span class="fw-light text-dark">اعمالنا و</span>فيديوهاتنا</h1>
            <p class="mb-5">فيديوهات لبعض من اعمالنا ع الطبيعه</p>
        </div>

        <div class="row g-4">
            <?php foreach ($sel_vid as $row) { ?>
                <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay="0.1s">
                    <div class="product-item text-center border h-100 p-4">
                        <?php if (!empty($row['video'])) { ?>
                            <video width="100%" height="180" controls class="mb-3">
                                <source src="admin/videos/<?= $row['video'] ?>" type="video/mp4">
                            </video>
                        <?php } elseif (!empty($row['video_link'])) { ?>
                            <iframe width="100%" height="180" src="<?= $row['video_link'] ?>" frameborder="0" allowfullscreen class="mb-3"></iframe>
                        <?php } ?>
                        
                        <a href="" class="h6 d-inline-block mb-2"><?= htmlspecialchars($row['name']) ?></a>
                        <h5 class="text-primary mb-3"><?= htmlspecialchars($row['des']) ?></h5>
                         
                        <?php if(!empty($row['brand'])) { ?>
                            <h5 class="text-primary mb-3"><?= htmlspecialchars($row['brand']) ?></h5>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
<!-- Videos End -->

<!-- Footer Start -->
<?php
include("incloud/footer.php");
?>
