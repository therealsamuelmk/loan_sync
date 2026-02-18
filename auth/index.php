<!DOCTYPE html>

<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Loan Sync</title>
        <meta name="description" content="Manage and synchronize your loans efficiently.">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="../resources/css/mdb.min.css">
        <link rel="stylesheet" href="../resources/css/app.css">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    </head>
    <body>
        <section class="vh-100 bg-primary">
            <div class="container py-5 h-100">
                <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col col-xl-10">
                    <div class="card" style="border-radius: 1rem;">
                    <div class="row g-0">
                        <div class="col-md-6 col-lg-5 d-none d-md-block">
                        <img src="../resources/img/logo.png"
                            alt="login form" class="img-fluid" style="border-radius: 1rem 0 0 1rem;" />
                        </div>
                        <div class="col-md-6 col-lg-7 d-flex align-items-center">
                        <div class="card-body p-4 p-lg-5 text-black">

                            <form action="controllers/LoginController.php" method="POST">

                            <div class="d-flex align-items-center mb-3 pb-1">

                            </div>

                            <h5 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px;">Sign into your account</h5>

                            <div data-mdb-input-init class="form-outline mb-4">
                                <input type="tel" id="form2Example17" name="username" class="form-control form-control-lg" />
                                <label class="form-label" for="form2Example17">Phone Number</label>
                            </div>

                            <div data-mdb-input-init class="form-outline mb-4">
                                <input type="password" name="password" id="form2Example27" class="form-control form-control-lg" />
                                <label class="form-label" for="form2Example27">Password</label>
                            </div>

                            <div class="pt-1 mb-4">
                                <button  class="btn btn-primary btn-lg btn-block" type="submit">Login</button>
                            </div>

                            <a class="small text-muted" href="#!">Forgot password?</a>

                            <!-- Footer -->
                            <div class="text-center mt-4 pt-3 border-top">
                                <small class="text-muted fw-semibold">
                                    Developed by <span class="text-primary">Microlasan Technologies</span>
                                </small>
                            </div>
                            
                            </form>

                        </div>
                        </div>
                    </div>
                    </div>
                </div>
                </div>
            </div>
            </section>

        <script src="../resources/js/jquery-3.7.1.js"></script>
        <script src="../resources/js/mdb.umd.min.js"></script>
        <script src="../resources/js/app.js"></script>
    </body>
</html>