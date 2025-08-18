<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PolishCrafts</title>
    <link rel="canonical" href="http://polishcrafts.in/" />
    <meta name="description"
        content="EXCELLENCE IN LUXURY WOOD WORKING, WOOD COATING AND BACK PAINTED GLASS COATING CUSTOMIZED WOOD AND BACKPAINTED GLASS">
    <meta name="author" content="Polish Crafts">
    <meta name="description" content="Elegance in Every Grain">
    <meta property="og:image" content="https://enternine.in/Beta/PolishCrat-new/Assets/images/Home/logo.webp">
    <meta property="og:title" content="PolishCrafts" />
    <meta property="og:url" content="http://polishcrafts.in/">
    <meta property="og:description"
        content="EXCELLENCE IN LUXURY WOOD WORKING, WOOD COATING AND BACK PAINTED GLASS COATING CUSTOMIZED WOOD AND BACKPAINTED GLASS">

    <!-- links -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
    <link rel="icon" type="image/png" href="Assets/images/Home/no-text-logo.webp">

    <link rel="stylesheet" href="Assets/css/style.css">
    <link href="Assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="Assets/css/Navbar.css">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="Assets/css/slick.css">
    <link rel="stylesheet" href="Assets/css/slicktheme.css">

</head>

<body>

    <div class="bg-black">
        <?php include 'header.php' ?>
    </div>


    <style>
        .error-container {
            min-height: 80vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 2rem;
        }

        .error-heading {
            color: #fac023;
            font-size: 8rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .error-message {
            font-size: 1.5rem;
            color: #2c2d37;
            margin-bottom: 2rem;
        }

        .home-button {
            background-color: #e93543;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 5px;
            font-size: 1.2rem;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .home-button:hover {
            background-color: #fac023;
            color: white;
        }

        .error-icon {
            font-size: 5rem;
            color: #fac023;
            margin-bottom: 2rem;
        }
    </style>



</head>

<body>






    <section>
        <!-- 404 Error Content -->
        <div class="container">
            <div class="error-container">
                <i class="fas fa-home error-icon"></i>
                <h1 class="error-heading">404</h1>
                <p class="error-message">Oops! The page you're looking for seems to have moved or doesn't exist.</p>
                <a href="index.php" class="home-button">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </a>
            </div>
        </div>
    </section>



    <?php include 'footer.php' ?>








    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="Assets/js/custom.js"></script>
    <script src="Assets/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>


</body>

</html>