<?php
// Ruta que viene de DB
$banner = "/futro/imagenes-principales/bannergv.png"; // ej.
?>

<section id="heroSection" class="hero-section d-flex align-items-center text-white"
         style="background-image:url('<?= htmlspecialchars($banner, ENT_QUOTES) ?>');">
  <div class="container">
    <div class="row align-items-center justify-content-center justify-content-md-start">
      <div class="col-12 col-md-8 col-lg-6">
        <div class="typewriter-box bg-dark bg-opacity-75 p-3 rounded-3 text-center text-md-start mx-auto mx-md-0">
          <div class="typewriter-text">
            <div class="line1"><span class="text1"></span></div>
            <div class="line2"><span class="text2"></span></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
