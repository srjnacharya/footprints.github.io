
<?php
$pageTitle = 'About the Presenter | Footprints Through Time';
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

        <!-- PRESENTER HERO SECTION -->

        <section class="page-hero">

            <div class="container">

                <div class="eyebrow">
                    The voice behind the journey
                </div>

                <h1>
                    Meet the<br>
                    <em>presenter.</em>
                </h1>

                <p>
                    A documentary project presented by
                    Jannak R. Madaan.
                </p>

            </div>

        </section>


        <!-- PRESENTER PROFILE SECTION -->

        <section class="section">

            <div class="container split">

                <!-- PRESENTER IMAGE -->

                <div class="editorial-image">

                    <img
                        src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=1000&q=85"
                        alt="Presenter portrait placeholder"
                    >

                </div>


                <!-- PRESENTER INFORMATION -->

                <div>

                    <div class="section-kicker">
                        Presented by
                    </div>

                    <h2 class="section-heading">
                        Jannak R. Madaan
                    </h2>

                    <p class="section-intro">
                        Jannak R. Madaan presents Footprints Through Time,
                        a documentary journey exploring the history,
                        culture, craftsmanship and innovation of footwear.
                    </p>

                    <p
                        class="section-intro"
                        style="margin-top: 18px;"
                    >
                        Through each episode, the project aims to make
                        the fascinating story behind an everyday object
                        engaging, informative and accessible.
                    </p>


                    <!-- PRESENTER NOTICE -->

                    <div
                        class="notice"
                        style="margin-top: 24px;"
                    >
                        Presenter biography and portrait can be expanded
                        when the approved profile details and photograph
                        are available.
                    </div>

                </div>

            </div>

        </section>

    </main>


    <!-- ================= FOOTER ================= -->

    <?php include 'footer.php'; ?>


    <!-- ================= JAVASCRIPT ================= -->

    <script src="js/main.js"></script>


</body>
</html>
