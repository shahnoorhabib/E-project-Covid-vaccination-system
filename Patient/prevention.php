<?php include 'header.php' ?>

    <div class="hero-v1" style="min-height:40vh;">
      <div class="container text-center">
        <span class="d-block subheading">Stay Safe</span>
        <h1 class="heading mb-3">COVID-19 Prevention Guide</h1>
        <p>Follow these proven steps to protect yourself and those around you.</p>
      </div>
    </div>

    <div class="site-section" style="background:#fff;">
      <div class="container">
        <div class="row mb-5">
          <div class="col-lg-7 mx-auto text-center">
            <span class="subheading">Prevention Measures</span>
            <h2 class="section-heading section-heading-line">How to Stay Protected</h2>
          </div>
        </div>
        <div class="row">
          <?php
          $tips = [
            ['🏠','Stay at Home','stay-at-home','Avoid non-essential travel. Staying home is the safest way to prevent exposure to the COVID-19 virus, especially when case numbers are high in your area.'],
            ['😷','Wear a Facemask','mask','Wear a well-fitting mask in public indoor spaces. N95 respirators offer the highest protection. Ensure the mask covers both your nose and mouth.'],
            ['↔️','Social Distancing','distancing','Maintain at least 1.5 metres of distance from others in public. Avoid crowded, poorly ventilated spaces and large gatherings.'],
            ['🧼','Wash Your Hands','wash','Wash hands frequently with soap and water for at least 20 seconds. Use alcohol-based hand sanitizer when soap isn\'t available.'],
            ['🌬️','Ventilate Spaces','ventilation','Open windows and doors to increase airflow. Good ventilation significantly reduces the risk of airborne transmission indoors.'],
            ['🚫','Avoid Touching Face','face','COVID-19 can enter your body through your eyes, nose, and mouth. Avoid touching your face, especially with unwashed hands.'],
          ];
          foreach($tips as [$icon,$title,$id,$desc]): ?>
          <div class="col-lg-4 col-md-6 mb-4" id="<?= $id ?>">
            <div class="stat-card blue" style="text-align:left;padding:28px;">
              <div class="stat-icon" style="font-size:2rem;"><?= $icon ?></div>
              <h4 style="font-weight:900;color:var(--text-dark);margin:16px 0 8px;"><?= $title ?></h4>
              <p style="color:var(--text-muted);font-size:.87rem;margin:0;"><?= $desc ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- Do's and Don'ts -->
        <div class="row mt-5">
          <div class="col-lg-6 mb-4">
            <div class="appt-card" style="border-top:4px solid #10b981;">
              <h4 class="font-weight-900 mb-4" style="color:#059669;">✅ Do's</h4>
              <ul class="check list-unstyled">
                <li>Get vaccinated and encourage others</li>
                <li>Wear a mask in crowded public places</li>
                <li>Wash hands for at least 20 seconds</li>
                <li>Keep 1.5m distance from others</li>
                <li>Stay home if feeling unwell</li>
                <li>Open windows for ventilation</li>
                <li>Follow official health guidelines</li>
              </ul>
            </div>
          </div>
          <div class="col-lg-6 mb-4">
            <div class="appt-card" style="border-top:4px solid var(--pink-primary);">
              <h4 class="font-weight-900 mb-4 text-pink">✕ Don'ts</h4>
              <ul class="cross list-unstyled">
                <li>Don't skip your 2nd vaccine dose</li>
                <li>Don't touch your face unnecessarily</li>
                <li>Don't attend gatherings while sick</li>
                <li>Don't share personal items</li>
                <li>Don't believe misinformation online</li>
                <li>Don't ignore symptoms — get tested</li>
                <li>Don't remove mask before disinfecting</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>

<?php include 'footer.php' ?>
