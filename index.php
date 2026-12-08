
<?php
$pageTitle = 'The Story of Footwear | Footprints Through Time';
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


    <!-- MAIN CONTENT -->
    <main>

        <!-- HERO SECTION -->
        <section class="hero">
            <div class="container">
                <div class="hero-content">

                    <div class="eyebrow">
                        A documentary journey through time
                    </div>

                    <h1>
                        Every step has a story.<br>
                        <em>Every shoe has a history.</em>
                    </h1>

                    <p>
                        From prehistoric sandals to modern sneakers,
                        discover the fascinating journey of footwear
                        through history, culture, craftsmanship and innovation.
                    </p>

                    <div class="hero-actions">
                        <a class="btn btn-filled" href="documentary.php">
                            Explore the journey ↗
                        </a>

                        <a class="btn btn-quiet" href="#our-story">
                            Discover our story
                        </a>
                    </div>

                    <div class="hero-note">
                        “From the First Sandal to the Future of Footwear”
                    </div>

                </div>
            </div>
        </section>


        <!-- OUR STORY SECTION -->
        <section class="section" id="our-story">
            <div class="container split">

                <div>
                    <div class="section-kicker">
                        More than what we wear
                    </div>

                    <h2 class="section-heading">
                        A story written with every step.
                    </h2>

                    <p class="section-intro">
                        Footwear is more than protection for our feet.
                        It reflects the way people lived, travelled, worked,
                        expressed identity and imagined the future.
                    </p>

                    <ul class="check-list">
                        <li>Explore footwear across civilizations and centuries</li>
                        <li>Discover the people and skills behind the craft</li>
                        <li>Understand the ideas shaping footwear innovation</li>
                    </ul>

                    <a class="btn" href="about.php">
                        The story behind the project ↗
                    </a>
                </div>

                <div class="editorial-image">
                    <img
                        src="img/image1.png"
                        alt="Footwear evolution through history"
                    >

                    <div class="image-caption">
                        Past, present and what comes next.
                    </div>
                </div>

            </div>
        </section>

     <!-- QUOTE SECTION -->
            <section class="quote-band">
                <div class="container">

                    <div class="quote-decoration"></div>

                    <span class="quote-label">
                        BEYOND EVERY FOOTPRINT
                    </span>

                    <blockquote>
                        “Footwear is more than something we wear.
                        It is a reflection of our history, a symbol of our
                        culture and a story of human creativity.”
                    </blockquote>

            <cite class="quote-author">
                <span class="presenter-name">Presented by Jannak R. Madaan</span>
                <br>
                <span class="documentary-name">FOOTPRINTS THROUGH TIME</span>
            </cite>

                </div>
            </section>
      
        <!-- DOCUMENTARY CATEGORIES -->
        <section class="section">
            <div class="container">

                <div class="section-head">

                    <div>
                        <div class="section-kicker">
                            Explore the collection
                        </div>

                        <h2 class="section-heading">
                            Four paths into the story.
                        </h2>

                        <p class="section-intro">
                            Explore the many dimensions of footwear
                            through our documentary themes.
                        </p>
                    </div>

                    <a class="text-link" href="documentary.php">
                        View documentary library
                    </a>

                </div>


                <div class="grid-3">

                    <!-- CATEGORY 01 -->
                    <article class="feature-card">

                        <div class="card-image">
                            <img
                                src="img/image2.png"
                                alt="Historical footwear collection"
                            >
                        </div>

                        <div class="card-body">
                            <span class="card-meta">01 / Origins</span>

                            <h3>History of Footwear</h3>

                            <p>
                                Trace the journey from early protective
                                coverings to the shoes of today.
                            </p>
                        </div>

                    </article>


                    <!-- CATEGORY 02 -->
                    <article class="feature-card">

                        <div class="card-image">
                            <img
                                src="img/slipermakingimage.jpg"
                                alt="Footwear fashion and culture"
                            >
                        </div>

                        <div class="card-body">
                            <span class="card-meta">02 / Identity</span>

                            <h3>Footwear Across Cultures</h3>

                            <p>
                                Discover how traditions, beliefs and
                                lifestyles shaped what people wore.
                            </p>
                        </div>

                    </article>


                    <!-- CATEGORY 03 -->
                    <article class="feature-card">

                        <div class="card-image">
                            <img
                                src="img/gridimage3.jpg"
                                alt="Footwear craftsmanship"
                            >
                        </div>

                        <div class="card-body">
                            <span class="card-meta">03 / Making</span>

                            <h3>Craftsmanship & Innovation</h3>

                            <p>
                                Meet the materials, makers and ideas
                                that move footwear forward.
                            </p>
                        </div>

                    </article>

                </div>

            </div>
        </section>


        <!-- FEATURED DOCUMENTARY SECTION -->
        <!-- <section class="section" style="padding-top: 0;">
            <div class="container split">

                <div class="editorial-image">
                    <img
                        src="https://images.unsplash.com/photo-1495555961986-6d4c1ecb7be3?auto=format&fit=crop&w=1100&q=85"
                        alt="Classic leather footwear"
                    >
                </div>

                <div>
                    <div class="section-kicker">
                        The documentary
                    </div>

                    <h2 class="section-heading">
                        History beneath our feet.
                    </h2>

                    <p class="section-intro">
                        An ongoing exploration of the objects, stories
                        and turning points that shaped footwear.
                        Each episode opens another chapter in a history
                        we all walk with.
                    </p>

                    <a class="btn btn-filled" href="documentary.php">
                        Browse episodes ↗
                    </a>
                </div>

            </div>
        </section>

    </main> -->

<!-- FEATURED DOCUMENTARY VIDEO -->
<section class="featured-video">

    <div class="container">

        <div class="video-top">

            <div class="video-heading">
                <span class="video-label">
                    THE FOOTWEAR DOCUMENTARY
                </span>

                <h2>
                    Every shoe has a story.
                    <span>Discover it with us.</span>
                </h2>

                <p>
                    Explore the fascinating journey of footwear through
                    history, culture, craftsmanship and innovation.
                    Every episode brings another chapter to life.
                </p>
            </div>

            <div class="video-side-note">
                <span class="side-line"></span>
                <span>HISTORY · CULTURE · CRAFT · INNOVATION</span>
            </div>

        </div>

        <div class="video-frame">

            <div class="video-frame-inner">
                <iframe
                    src="https://www.youtube.com/embed/YOUR_VIDEO_ID"
                    title="Footprints Through Time Documentary"
                    allow="accelerometer; autoplay; clipboard-write;
                    encrypted-media; gyroscope; picture-in-picture;
                    web-share"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen>
                </iframe>
            </div>

            <div class="video-corner-label">
                <span class="video-dot"></span>
                FEATURED DOCUMENTARY
            </div>

        </div>

        <div class="video-bottom">

            <div class="video-brand">
                <span class="brand-line"></span>
                <span>FOOTPRINTS THROUGH TIME</span>
            </div>

            <a href="https://www.youtube.com/"
               target="_blank"
               rel="noopener noreferrer"
               class="youtube-link">
                EXPLORE OUR YOUTUBE CHANNEL
                <span>↗</span>
            </a>

        </div>

    </div>

</section>



    <!-- FOOTER -->
    <?php include 'footer.php'; ?>


    <!-- JAVASCRIPT -->
    <script src="js/main.js"></script>
    <script src="js/shoe-sketch.js"></script>

</body>
</html>
