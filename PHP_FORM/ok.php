<?php
require_once('./php-validation/jwt/jwt-scan.php');

$user = jwtScan();

if (isset($_GET['do']) && $_GET['do'] == 'logout') {
    refreshTokenDie();
    cookieDie();
    header('Location: sign-in.php');
    die;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <script defer type="module"
        src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="css/style.css">
    <title>ok</title>
</head>

<body>
    <main class="main">
        <div class="container">
            <div class="main-inner">
                <div class="main-info__container">
                    <div class="main-info__backround">
                    </div>
                    <div class="user-info__container">
                        <svg class="icon" width="73" height="73" viewBox="0 0 73 73" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="36.5" cy="36.5" r="36.5" fill="#577CFF" />
                            <path d="M36 37.7635C42.009 37.7635 46.881 32.8916 46.881 26.8818C46.881 20.8736 42.009 16 36 16C29.9902 16 25.1191 20.8736 25.1191 26.8818C25.1191 32.8916 29.9902 37.7635 36 37.7635Z" fill="white" />
                            <path d="M49.935 48.2468C49.4492 45.3368 46.9818 41.3144 45.2139 39.4313C44.7358 38.9217 43.9057 39.1337 43.614 39.3143C41.3959 40.6819 38.792 41.4798 35.9999 41.4798C33.2079 41.4798 30.6041 40.6819 28.3859 39.3143C28.0943 39.1337 27.2642 38.9217 26.7859 39.4313C25.0181 41.3144 22.5508 45.3368 22.0649 48.2468C20.8712 55.4114 28.5251 58 36 58C43.4749 58 51.1288 55.4114 49.935 48.2468Z" fill="white" />
                        </svg>
                        <div class="user-info">
                            <div class="name"><?= $user['name'] ?></div>
                            <div class="email"><?= $user['name'] ?> | <?= $user['email'] ?></div>
                        </div>
                    </div>
                    <p class="about">Lorem ipsum dolor sit amet consectetur.</p>
                </div>
                <div class="actions-buttons">
                    <button class="user-action-button btn btn-primary">
                        Follow
                        <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_4929_2)">
                                <path d="M25 8H23V23H8V25H23V40H25V25H40V23H25V8Z" fill="white" />
                            </g>
                            <defs>
                                <clipPath id="clip0_4929_2">
                                    <rect width="48" height="48" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>

                    </button>
                    <button class="user-action-button btn btn-primary">
                        Message
                    </button>
                </div>
                <div class="posts cards_container">
                    <h4 class="posts-title">posts</h4>
                    <div id="carouselId" class="posts-carousel carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner" role="listbox">
                            <div class="carousel-item active">
                                <div class="post card bg-white">
                                    <div class="img-placeholder">Welcome!</div>
                                    <div class="card-body">
                                        <h4 class="card-title">Title</h4>
                                        <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Exercitationem commodi provident totam adipisci aspernatur, error tempora necessitatibus accusamus, quaerat quidem dolor nobis eum vitae, reprehenderit eaque velit iusto doloremque expedita.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="post card bg-white">
                                    <div class="img-placeholder">Welcome!</div>
                                    <div class="card-body">
                                        <h4 class="card-title">Title</h4>
                                        <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Exercitationem commodi provident totam adipisci aspernatur, error tempora necessitatibus accusamus, quaerat quidem dolor nobis eum vitae, reprehenderit eaque velit iusto doloremque expedita.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="post card bg-white">
                                    <div class="img-placeholder">Welcome!</div>
                                    <div class="card-body">
                                        <h4 class="card-title">Title</h4>
                                        <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Exercitationem commodi provident totam adipisci aspernatur, error tempora necessitatibus accusamus, quaerat quidem dolor nobis eum vitae, reprehenderit eaque velit iusto doloremque expedita.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <ol class="carousel-indicators">
                            <button
                                data-bs-target="#carouselId"
                                data-bs-slide-to="0"
                                class="active"
                                aria-current="true"
                                aria-label="First slide"
                                type="button"></button>
                            <button
                                data-bs-target="#carouselId"
                                data-bs-slide-to="1"
                                aria-label="Second slide"
                                type="button"></button>
                            <button
                                data-bs-target="#carouselId"
                                data-bs-slide-to="2"
                                aria-label="Third slide"
                                type="button"></button>
                        </ol>
                        <!-- <button
                            class="carousel-control-prev"
                            type="button"
                            data-bs-target="#carouselId"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button
                            class="carousel-control-next"
                            type="button"
                            data-bs-target="#carouselId"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button> -->
                    </div>
                </div>
                <div class="bottom">
                    <a class="btn-link logout" href="?do=logout">logout</a>
                </div>
            </div>
    </main>

</body>

</html>



<?php
// session_start();

// if (!isset($_SESSION['login']) && $_SESSION['login'] !== 1) {
//     header('Location: sign-in.php');
// }
// unset($_SESSION['login']);
// unset($_SESSION['name']);
// unset($_SESSION['email']);
?>