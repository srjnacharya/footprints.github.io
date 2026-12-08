
<?php
$pageTitle = 'Documentary Library | Footprints Through Time';
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta
        name="description"
        content="Explore the Footprints Through Time documentary library. Discover footwear history, culture, craftsmanship, manufacturing and innovation through documentary episodes."
    >

    <meta name="theme-color" content="#10100f">

    <title>
        <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>
    </title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <!-- ================= HEADER ================= -->

    <?php include 'header.php'; ?>


    <!-- ================= MAIN CONTENT ================= -->

    <main>

        <!-- DOCUMENTARY HERO SECTION -->

        <section class="page-hero">

            <div class="container">

                <div class="eyebrow">
                    WATCH · DISCOVER · EXPLORE
                </div>

                <h1>
                    The documentary<br>
                    <em>library.</em>
                </h1>

                <p>
                    Every episode is another step through the story
                    of footwear. Explore its fascinating journey
                    through history, culture, craftsmanship
                    and innovation.
                </p>

            </div>

        </section>


        <!-- ================= DOCUMENTARY COLLECTION ================= -->

        <section class="section documentary-collection">

            <div class="container">

                <!-- SECTION INTRODUCTION -->

                <div class="section-head">

                    <div>

                        <div class="section-kicker">
                            THE COLLECTION
                        </div>

                        <h2 class="section-heading">
                            Stories worth walking through.
                        </h2>

                        <p class="section-intro">
                            From the earliest forms of footwear to
                            modern innovations, explore the stories,
                            traditions and craftsmanship behind
                            every step of human history.
                        </p>

                    </div>

                </div>


                <!-- ================= EPISODE FILTERS ================= -->

                <div class="filter-bar" id="episode-filters">

                    <button
                        type="button"
                        class="filter-btn active"
                        data-filter="all"
                        aria-pressed="true"
                    >
                        All episodes
                    </button>

                    <button
                        type="button"
                        class="filter-btn"
                        data-filter="history"
                        aria-pressed="false"
                    >
                        History
                    </button>

                    <button
                        type="button"
                        class="filter-btn"
                        data-filter="culture"
                        aria-pressed="false"
                    >
                        Culture
                    </button>

                    <button
                        type="button"
                        class="filter-btn"
                        data-filter="craft"
                        aria-pressed="false"
                    >
                        Manufacturing & craft
                    </button>

                    <button
                        type="button"
                        class="filter-btn"
                        data-filter="innovation"
                        aria-pressed="false"
                    >
                        Innovation
                    </button>

                </div>


                <!-- ================= EPISODE GRID ================= -->

                <div
                    class="episode-grid"
                    id="episode-grid"
                    aria-live="polite"
                >

                    <!-- Episodes are loaded from js/episodes.js -->

                </div>


                <!-- ================= EMPTY MESSAGE ================= -->

                <div
                    class="episode-empty"
                    id="episode-empty"
                    hidden
                >
                    <h3>No episodes found.</h3>

                    <p>
                        There are currently no episodes in this category.
                        Please explore another category.
                    </p>
                </div>


                <!-- ================= YOUTUBE CHANNEL SECTION ================= -->

                <div class="youtube-notice">

                    <div class="youtube-notice-content">

                        <span class="youtube-notice-label">
                            CONTINUE THE JOURNEY
                        </span>

                        <h3>
                            Discover more stories on YouTube.
                        </h3>

                        <p>
                            Explore our documentary episodes and
                            follow the fascinating evolution of
                            footwear through history, culture,
                            craftsmanship and innovation.
                        </p>

                    </div>

                    <a
                        href="YOUR_OFFICIAL_YOUTUBE_CHANNEL_URL"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="youtube-channel-btn"
                    >
                        VISIT OUR YOUTUBE CHANNEL

                        <span class="youtube-arrow">↗</span>

                    </a>

                </div>

            </div>

        </section>


        <!-- ================= DOCUMENTARY MESSAGE ================= -->

        <section class="quote-band">

            <div class="container">

                <div class="quote-decoration"></div>

                <span class="quote-label">
                    EVERY FOOTPRINT TELLS A STORY
                </span>

                <blockquote>
                    “From the first sandal to the future of footwear,
                    every step reflects the journey of humanity.”
                </blockquote>

                <cite class="quote-author">

                    <span class="presenter-name">
                        Presented by Jannak R. Madaan
                    </span>
                    <br>

                    <span class="documentary-name">
                        FOOTPRINTS THROUGH TIME
                    </span>

                </cite>

            </div>

        </section>

    </main>


    <!-- ================= FOOTER ================= -->

    <?php include 'footer.php'; ?>


    <!-- ================= JAVASCRIPT ================= -->

    <script src="js/main.js"></script>

    <script src="js/episodes.js"></script>

</body>
</html>
