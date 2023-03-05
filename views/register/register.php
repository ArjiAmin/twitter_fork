<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Twitter - register</title>

    <!-- Ajax -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js" integrity="sha256-FgpCb/KJQlLNfOu91ta32o/NMZxltwRo8QtmkMRdAu8=" crossorigin="anonymous" defer></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,500;1,400&display=swap" rel="stylesheet">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">

    <!-- css -->
    <link rel="stylesheet" href="/views/register/style.css">
    <link rel="icon" type="image/x-icon" href="/views/favicon.ico">

    <!-- Scripts -->
    <script src="/views/register/focus.js" defer></script>
    <script src="/views/register/requests.js?v=<?= md5('/views/register/requests.js') ?>" defer></script>
</head>

<body>

    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-2"></div>
            <div class="col-lg-6 col-md-8 login-box">

                <svg viewBox="0 0 24 24" aria-label="Twitter" role="img" class="twitter-logo">
                    <g>
                        <path d="M23.643 4.937c-.835.37-1.732.62-2.675.733.962-.576 1.7-1.49 2.048-2.578-.9.534-1.897.922-2.958 1.13-.85-.904-2.06-1.47-3.4-1.47-2.572 0-4.658 2.086-4.658 4.66 0 .364.042.718.12 1.06-3.873-.195-7.304-2.05-9.602-4.868-.4.69-.63 1.49-.63 2.342 0 1.616.823 3.043 2.072 3.878-.764-.025-1.482-.234-2.11-.583v.06c0 2.257 1.605 4.14 3.737 4.568-.392.106-.803.162-1.227.162-.3 0-.593-.028-.877-.082.593 1.85 2.313 3.198 4.352 3.234-1.595 1.25-3.604 1.995-5.786 1.995-.376 0-.747-.022-1.112-.065 2.062 1.323 4.51 2.093 7.14 2.093 8.57 0 13.255-7.098 13.255-13.254 0-.2-.005-.402-.014-.602.91-.658 1.7-1.477 2.323-2.41z"></path>
                    </g>
                </svg>

                <div class="col-lg-12 login-title">
                    Join Twitter today!
                </div>

                <div class="col-lg-12 login-form">
                    <div class="col-lg-12 login-form">
                        <form>

                            <!-- EMAIL -->
                            <div class="form-group">
                                <label for="email" class="form-control-label" id="email-label">EMAIL</label>
                                <input type="text" class="form-control" name="email" id="email">
                                <small class="form-text text-secondary">We'll never share your email with anyone else.</small>
                            </div>

                            <!-- NAME -->
                            <div class="form-group">
                                <label for="name" class="form-control-label" id="name-label">NAME</label>
                                <input type="text" class="form-control" name="name" id="name">
                            </div>

                            <!-- USERNAME -->
                            <div class="form-group">
                                <label for="username" class="form-control-label" id="username-label">USERNAME</label>
                                <input type="text" class="form-control" name="username" id="username">
                                <small class="form-text text-secondary">Your username always comes after the @ and will always be unique.</small>
                            </div>

                            <!-- PASSWORD -->
                            <div class="form-group">
                                <label for="password" class="form-control-label" id="password-label">PASSWORD</label>
                                <input type="password" class="form-control" id="password">
                                <small class="form-text text-secondary">Your password needs at least 8 character.</small>
                            </div>

                            <hr>

                            <!-- BIRTHDAY -->
                            <div class="form-group">
                                <label for="birthday" class="form-control-label" id="birthday-label">BIRTHDATE</label>
                                <input type="date" class="form-control" name="birthday" id="birthday">
                            </div>

                            <!-- BIO -->
                            <div class="form-group">
                                <label for="biography" class="form-control-label" id="biography-label">BIO</label>
                                <textarea class="form-control" id="biography" rows="3"></textarea>
                            </div>

                            <div class="col-lg-12 login-text-container">
                                <div class="col-lg-6 login-text" id="login-text">
                                    <!-- If error show here -->
                                </div>
                                <div class="">
                                    <div class="col-lg-12 login-button">
                                        <button type="button" id="login-btn" class="login-btn">REGISTER</button>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center register-text"><span>Already have an account? <a href="/">Login here!</a></span></div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-3 col-md-2"></div>
            </div>
        </div>

</body>

</html>