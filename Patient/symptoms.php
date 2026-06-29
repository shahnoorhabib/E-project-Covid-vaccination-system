<?php include 'header.php' ?>

    <div class="hero-v1" style="min-height:40vh;">
      <div class="container text-center">
        <span class="d-block subheading">Know the Signs</span>
        <h1 class="heading mb-3">COVID-19 Symptoms</h1>
        <p>Recognize symptoms early to protect yourself and your family.</p>
      </div>
    </div>

    <div class="site-section" style="background:#fff;">
      <div class="container">
        <div class="row mb-5">
          <div class="col-lg-7 mx-auto text-center">
            <span class="subheading">Common Symptoms</span>
            <h2 class="section-heading section-heading-line">What to Look For</h2>
          </div>
        </div>
        <div class="row">
          <?php
          $symptoms = [
            ['images/symptom_high-fever.png','High Fever','🌡️','Temperature above 38°C, sudden onset, may be accompanied by chills. Seek medical advice if it persists more than 3 days.','High'],
            ['images/symptom_cough.png','Persistent Cough','😮‍💨','New, continuous dry cough. If you are coughing a lot for more than an hour, get tested.','High'],
            ['images/symptom_sore-troath.png','Sore Throat','😮','Throat irritation or pain when swallowing. Often one of the earliest symptoms reported.','Medium'],
            ['images/symptom_headache.png','Headache','🤕','Severe, unusual headaches especially with other symptoms may indicate COVID-19 infection.','Medium'],
            ['images/symptom_breathlessness.png','Breathlessness','💨','Difficulty breathing or shortness of breath. If severe, seek EMERGENCY medical care immediately.','Severe'],
            ['images/symptom_loss-of-smell.png','Loss of Smell/Taste','👃','Sudden loss of smell or taste is a unique hallmark of COVID-19. Very common in mild cases.','High'],
          ];
          $severity = ['High'=>'var(--pink-primary)','Medium'=>'#f59e0b','Severe'=>'#dc2626'];
          foreach($symptoms as [$img,$title,$icon,$desc,$sev]): ?>
          <div class="col-lg-6 mb-4">
            <div class="symptom d-flex" style="border:1px solid var(--border-light);">
              <div class="img" style="flex-shrink:0;">
                <img src="<?= $img ?>" alt="<?= $title ?>" class="img-fluid" onerror="this.src='';this.style.display='none';this.parentElement.innerHTML='<span style=font-size:2.5rem><?= $icon ?></span>'">
              </div>
              <div class="text">
                <div class="d-flex align-items-center mb-1">
                  <h3 style="margin:0;margin-right:10px;"><?= $title ?></h3>
                  <span style="background:<?= $severity[$sev] ?>;color:#fff;padding:2px 10px;border-radius:20px;font-size:.65rem;font-weight:700;"><?= $sev ?></span>
                </div>
                <p><?= $desc ?></p>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <div class="row justify-content-center mt-3">
          <div class="col-lg-10">
            <div class="note row">
              <div class="col-lg-8 mb-3 mb-lg-0">
                <strong>⚠️ Emergency:</strong> If experiencing difficulty breathing, chest pain, or loss of consciousness — call emergency services immediately.
              </div>
              <div class="col-lg-4 text-lg-right">
                <a href="contact.php" class="btn">📞 Emergency Contact</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

<?php include 'footer.php' ?>
