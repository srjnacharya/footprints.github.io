<?php
$pageTitle = 'About the Documentary | Footprints Through Time';
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta
      name="description"
      content="Footprints Through Time — discover the story of footwear through history, culture, craftsmanship and innovation."
    >
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="css/style.css">
  </head>

  <body>
    
    <!-- HEADER -->
    <?php include 'header.php'; ?>


    <main>
      <section class="page-hero">
        <div class="container">
          <div class="eyebrow">The idea behind the journey</div>
          <h1>Every era leaves<br><em>a footprint.</em></h1>
          <p>
            Footprints Through Time explores footwear as a reflection of human
            history — shaped by necessity, culture, creativity and change.
          </p>
        </div>
      </section>


<!-- OUR PERSPECTIVE SECTION -->

<section class="section">
    <div class="container split">

        <!-- LEFT CONTENT -->

        <div>
            <div class="section-kicker">
                Our perspective
            </div>

            <h2 class="section-heading">
                A different way to look at footwear.
            </h2>

            <p class="section-intro">
                A shoe is an everyday object, but its story reaches across
                centuries. It can reveal the materials available to a society,
                the work people performed, the journeys they made and the values
                they carried.
            </p>

            <p class="section-intro" style="margin-top: 18px">
                This documentary project brings those connections together
                through accessible storytelling and an appreciation for the
                history, culture, craftsmanship and innovation of footwear.
            </p>
        </div>




<!-- INTERACTIVE 3D FOOTWEAR SHOWCASE -->

<div class="editorial-image sneaker-showcase" id="sneakerShowcase">

    <!-- ANIMATED BACKGROUND WAVES -->

    <div class="sneaker-waves">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>

    <!-- SNEAKER IMAGE -->

    <div class="sneaker-object">

        <img
            src="img/shoeimage2.png"
            alt="Premium footwear design"
            class="sneaker-product"
        >

    </div>

    <div class="sneaker-caption">
        FOOTWEAR · DESIGN · INNOVATION
    </div>

</div>



      <!-- <section class="section">
        <div class="container split">
          <div>
            <div class="section-kicker">Our perspective</div>
            <h2 class="section-heading">A different way to look at footwear.</h2>
            <p class="section-intro">
              A shoe is an everyday object, but its story reaches across
              centuries. It can reveal the materials available to a society,
              the work people performed, the journeys they made and the values
              they carried.
            </p>
            <p class="section-intro" style="margin-top: 18px">
              This documentary project brings those connections together
              through accessible storytelling and an appreciation for the
              history, culture, craftsmanship and innovation of footwear.
            </p>
          </div>

          <div class="editorial-image">
            <img
              src="https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&amp;fit=crop&amp;w=1100&amp;q=85"
              alt="Footwear collection"
            >
          </div>
        </div>
      </section> -->

      <section class="section" style="background: #151512">
        <div class="container">
          <div class="section-kicker">The journey through time</div>
          <h2 class="section-heading">Six chapters. Countless stories.</h2>

          <div class="timeline">
            <div class="timeline-item">
              <strong>Prehistory</strong>
              <span>Early protection and practical beginnings</span>
            </div>
            <div class="timeline-item">
              <strong>Ancient worlds</strong>
              <span>Sandals, status and civilization</span>
            </div>
            <div class="timeline-item">
              <strong>Middle Ages</strong>
              <span>Tradition, trade and changing styles</span>
            </div>
            <div class="timeline-item">
              <strong>Industrial age</strong>
              <span>Mechanization and wider access</span>
            </div>
            <div class="timeline-item">
              <strong>Modern era</strong>
              <span>Sport, fashion and global culture</span>
            </div>
            <div class="timeline-item">
              <strong>Future</strong>
              <span>Materials, technology and new ideas</span>
            </div>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="container">
          <div class="section-kicker">What guides the project</div>
          <h2 class="section-heading">Curiosity, context and craftsmanship.</h2>

          <div class="grid-3">
            <article class="feature-card">
              <div class="card-body">
                <span class="card-meta">01 / History</span>
                <h3>Look back</h3>
                <p>
                  Explore the evolution of footwear and the historical moments
                  that influenced it.
                </p>
              </div>
            </article>

            <article class="feature-card">
              <div class="card-body">
                <span class="card-meta">02 / Culture</span>
                <h3>Understand meaning</h3>
                <p>
                  See how footwear connects to identity, tradition, geography
                  and everyday life.
                </p>
              </div>
            </article>

            <article class="feature-card">
              <div class="card-body">
                <span class="card-meta">03 / Innovation</span>
                <h3>Look ahead</h3>
                <p>
                  Follow the materials, techniques and technologies shaping
                  tomorrow's footwear.
                </p>
              </div>
            </article>
          </div>
        </div>
      </section>
    </main>

    
    <!-- FOOTER -->
    <?php include 'footer.php'; ?>

    <script src="js/main.js"></script>
    <script src="js/shoe-sketch.js"></script>
    <script src="js/sneaker-animation.js"></script>
  </body>
</html>