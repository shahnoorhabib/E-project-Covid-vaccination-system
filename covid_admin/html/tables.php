<?php $pageTitle = 'Data Tables'; include 'header.php'; ?>
<div class="admin-shell"><?php include 'sidebar.php'; ?>
<div class="admin-main"><?php include 'navbar.php'; ?>
<main class="dashboard-content"><div class="container-fluid px-3 px-lg-4 py-4">
  <div class="page-heading">
    <div class="page-heading-copy"><span class="page-icon"><i class="bi bi-table"></i></span>
      <div><p class="eyebrow mb-1">Data</p><h1 class="h3 mb-1">Data Tables</h1><p class="text-muted mb-0">Sortable and searchable vaccination data tables.</p></div>
    </div>
  </div>
  <!-- All Records Combined Table -->
  <div class="panel mb-4">
    <div class="panel-header">
      <div><h2 class="h5 mb-0 section-title"><i class="bi bi-people"></i><span>All Vaccination Records</span></h2></div>
      <div class="d-flex gap-2 flex-wrap">
        <input type="search" class="form-control form-control-sm table-search" placeholder="Search..." data-table-search="mainTable">
        <a class="btn btn-outline-secondary btn-sm" href="reports.php"><i class="bi bi-download"></i> Export</a>
      </div>
    </div>
    <div class="table-responsive">
      <table class="table align-middle mb-0" id="mainTable">
        <thead><tr><th>#</th><th>Patient</th><th>CNIC</th><th>Vaccine</th><th>Dose</th><th>Center</th><th>Date</th><th>Certificate</th><th>Status</th></tr></thead>
        <tbody>
          <?php $rows=[
            ['avatar-1.jpg','Fatima Zahra','42101-1234567-8','Pfizer-BioNTech','2nd','Aga Khan, Karachi','12 Jun 2026','Issued','Completed'],
            ['avatar-2.jpg','Kamran Sheikh','35202-9876543-1','Moderna','1st','Shaukat Khanum, Lahore','11 Jun 2026','Pending','Pending 2nd'],
            ['avatar-3.jpg','Nadia Hussain','61101-5554433-2','Sinopharm','Booster','Indus Hospital, Karachi','11 Jun 2026','Issued','Completed'],
            ['avatar-4.jpg','Bilal Ahmed','42301-7778899-3','AstraZeneca','1st','Services Hospital, Lahore','10 Jun 2026','Pending','Pending 2nd'],
            ['avatar-5.jpg','Sana Rehman','54400-1112233-4','J&J','Single','Liaquat National, Karachi','10 Jun 2026','Issued','Completed'],
            ['avatar-6.jpg','Tariq Mahmood','35501-3334455-5','Pfizer-BioNTech','1st','Aga Khan, Karachi','09 Jun 2026','Pending','Pending 2nd'],
            ['avatar-7.jpg','Aisha Malik','42201-4445566-6','Moderna','2nd','Services Hospital, Lahore','08 Jun 2026','Issued','Completed'],
            ['avatar-8.jpg','Usman Khan','35101-6667788-7','Sinopharm','2nd','Indus Hospital, Karachi','07 Jun 2026','Issued','Completed'],
            ['avatar-9.jpg','Hira Baig','61201-8889900-8','Pfizer-BioNTech','1st','Liaquat National, Karachi','06 Jun 2026','Pending','Pending 2nd'],
            ['avatar-10.jpg','Faisal Qureshi','42401-0001122-9','AstraZeneca','2nd','Aga Khan, Karachi','05 Jun 2026','Issued','Completed'],
          ];
          $sc=['Completed'=>'pill-available','Pending 2nd'=>'pill-pending'];
          foreach($rows as $i=>$r): $s=$sc[$r[8]]??'pill-out'; ?>
          <tr>
            <td style="color:var(--admin-muted);font-size:.82rem;"><?=$i+1?></td>
            <td><div class="d-flex align-items-center gap-2"><img class="avatar-img avatar-sm" src="../assets/images/avatar/<?=$r[0]?>" alt="" style="border-radius:50%;border:2px solid var(--pink-light);"><span style="font-size:.88rem;font-weight:600;"><?=$r[1]?></span></div></td>
            <td style="font-size:.8rem;"><?=$r[2]?></td>
            <td style="font-size:.83rem;font-weight:600;color:var(--pink);"><?=$r[3]?></td>
            <td><span class="badge badge-blue"><?=$r[4]?></span></td>
            <td style="font-size:.8rem;"><?=$r[5]?></td>
            <td style="font-size:.82rem;"><?=$r[6]?></td>
            <td><span class="pill-status <?=$r[7]==='Issued'?'pill-available':'pill-pending'?>"><?=$r[7]?></span></td>
            <td><span class="pill-status <?=$s?>"><?=$r[8]?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
      <span class="text-muted" style="font-size:.84rem;">Showing 1–10 of 84,260 records</span>
      <nav><ul class="pagination pagination-sm mb-0">
        <li class="page-item disabled"><a class="page-link" href="#">«</a></li>
        <li class="page-item active"><a class="page-link" href="#">1</a></li>
        <li class="page-item"><a class="page-link" href="#">2</a></li>
        <li class="page-item"><a class="page-link" href="#">3</a></li>
        <li class="page-item"><a class="page-link" href="#">»</a></li>
      </ul></nav>
    </div>
  </div>

  <!-- Stock Table -->
  <div class="panel">
    <div class="panel-header"><div><h2 class="h5 mb-0 section-title"><i class="bi bi-box-seam"></i><span>Vaccine Stock Summary</span></h2></div></div>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr><th>Vaccine</th><th>Manufacturer</th><th>Doses Req.</th><th>Total Stock</th><th>Administered</th><th>Remaining</th><th>Expiry</th><th>Status</th></tr></thead>
        <tbody>
          <?php $vs=[
            ['Pfizer-BioNTech','Pfizer Inc.',2,35000,24820,10180,'Dec 2026','Available'],
            ['Moderna','Moderna Inc.',2,28000,18400,9600,'Sep 2026','Available'],
            ['Sinopharm','Sinopharm',2,22000,14200,7800,'Oct 2026','Available'],
            ['AstraZeneca','AstraZeneca',2,8000,6840,320,'Jul 2026','Low Stock'],
            ['Johnson & Johnson','Janssen',1,15000,9600,5400,'Nov 2026','Available'],
            ['Sputnik V','Gamaleya',2,5000,5000,0,'—','Out of Stock'],
          ];
          $sc=['Available'=>'pill-available','Low Stock'=>'pill-out','Out of Stock'=>'pill-inactive'];
          foreach($vs as $v): $s=$sc[$v[7]]??'pill-out'; ?>
          <tr>
            <td style="font-weight:700;font-size:.88rem;color:var(--pink);"><?=$v[0]?></td>
            <td style="font-size:.83rem;"><?=$v[1]?></td>
            <td style="text-align:center;"><?=$v[2]?></td>
            <td style="font-size:.85rem;"><?=number_format($v[3])?></td>
            <td style="font-size:.85rem;color:var(--blue);font-weight:600;"><?=number_format($v[4])?></td>
            <td style="font-size:.85rem;font-weight:700;color:<?=($v[7]=='Low Stock') ? '#c62828' : 'var(--admin-text)'?>;">
            <td style="font-size:.83rem;"><?=$v[6]?></td>
            <td><span class="pill-status <?=$s?>"><?=$v[7]?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div></main>
<?php include 'footer.php'; ?>
