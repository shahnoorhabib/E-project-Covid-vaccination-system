<?php $pageTitle='Centers'; include 'includes/config.php'; include 'header.php';
$city = isset($_GET['city']) ? clean($conn,$_GET['city']) : '';
$where = $city ? "WHERE city='$city'" : '';
$centers = $conn->query("SELECT * FROM centers $where ORDER BY city, name");
$cities = $conn->query("SELECT DISTINCT city FROM centers ORDER BY city");
?>
<div class="hero-v1 mini"><div class="container position-relative" style="z-index:2;"><div class="row"><div class="col-lg-8"><span class="subheading">Find a Center</span><h1 class="heading">Vaccination Centers</h1><p>Locate your nearest COVID-19 vaccination center and book your appointment today.</p></div></div></div></div>
<div class="site-section" style="background:#fff;padding:60px 0;"><div class="container">
  <!-- Filter -->
  <div class="mb-4 d-flex gap-2 flex-wrap align-items-center">
    <span style="font-weight:700;font-size:.88rem;">Filter by city:</span>
    <a href="centers.php" class="btn btn-sm <?=!$city?'btn-primary':'btn-outline-pink'?>">All Cities</a>
    <?php while($c=$cities->fetch_assoc()): ?><a href="centers.php?city=<?=urlencode($c['city'])?>" class="btn btn-sm <?=$city===$c['city']?'btn-primary':'btn-outline-pink'?>"><?=htmlspecialchars($c['city'])?></a><?php endwhile; ?>
  </div>
  <div class="row">
    <?php $icons=['🏥','🏨','🩺','🏗️','💊','🏥','🏨','🩺']; $i=0; while($c=$centers->fetch_assoc()): ?>
    <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up">
      <div class="centre-card">
        <div style="font-size:2.2rem;margin-bottom:10px;"><?=$icons[$i%8]?></div>
        <div class="centre-badge mb-2"><?=htmlspecialchars($c['type'])?></div>
        <h4><?=htmlspecialchars($c['name'])?></h4>
        <div class="cc-info">
          <div><i class="bi bi-geo-alt-fill"></i><?=htmlspecialchars($c['city'])?></div>
          <div><i class="bi bi-map"></i><?=htmlspecialchars($c['address'])?></div>
          <?php if($c['phone']): ?><div><i class="bi bi-telephone"></i><?=htmlspecialchars($c['phone'])?></div><?php endif; ?>
          <div><i class="bi bi-speedometer2"></i>Daily Capacity: <?=number_format($c['capacity'])?> doses</div>
          <div><i class="bi bi-circle-fill" style="font-size:.5rem;color:<?=$c['status']==='Active'?'#1a7a4a':'#c62828'?>;"></i> <?=$c['status']?></div>
        </div>
        <a href="book-appointment.php" class="btn btn-primary btn-sm w-100 mt-3">💉 Book Here</a>
      </div>
    </div>
    <?php $i++; endwhile; ?>
  </div>
  <div class="text-center mt-4" style="background:linear-gradient(135deg,var(--pink),var(--blue));border-radius:14px;padding:32px;color:#fff;">
    <h4 style="font-weight:900;">Can't find a center near you?</h4>
    <p style="opacity:.9;margin-bottom:16px;">Call our helpline — mobile vaccination units may be available in your area.</p>
    <a href="tel:1166" style="font-size:1.8rem;font-weight:900;color:#fff;text-decoration:none;">📞 1166</a>
  </div>
</div></div>
<?php include 'footer.php'; ?>
