<?php
$mac = $_POST['mac'];
$ip = $_POST['ip'];
$username = $_POST['username'];
$linklogin = $_POST['link-login'];
$linkorig = $_POST['link-orig'];
$error = $_POST['error'];
$trial = $_POST['trial'];
$chapid = $_POST['chap-id'];
$chapchallenge = $_POST['chap-challenge'];
$linkloginonly = $_POST['link-login-only'];
$linkorigesc = $_POST['link-orig-esc'];
$macesc = $_POST['mac-esc'];
$identity = $_POST['identity'];
$bytesinnice = $_POST['bytes-in-nice'];
$bytesoutnice = $_POST['bytes-out-nice'];
$sessiontimeleft = $_POST['session-time-left'];
$uptime = $_POST['uptime'];
$refreshtimeout = $_POST['refresh-timeout'];
$linkstatus = $_POST['link-status'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login WiFi</title>
    <meta name="description" content="Premium Bootstrap 5 Landing Page Template">
    <meta name="keywords" content="Saas, Software, multi-uses, HTML, Clean, Modern">
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon/favicon-16x16.png">
    <link rel="manifest" href="favicon/site.webmanifest">
    <!-- Bootstrap -->
    <link href="main/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <!-- Icons -->
    <link href="main/css/materialdesignicons.min.css" rel="stylesheet" type="text/css">
    <link href="https://unicons.iconscout.com/release/v3.0.6/css/line.css" rel="stylesheet">
    <!-- Main Css -->
    <link href="main/css/style-dark.min.css" rel="stylesheet" type="text/css" id="theme-opt">
    <link href="main/css/colors/default.css" rel="stylesheet" id="color-opt">
</head>

<body>
    <div style="position: absolute;top: 6%;z-index: 1;left: 6.6%;">
        <a target="_blank" href="https://giradia.id/"><img src="images/giradia_white.png" style="width: 130px;"></a>
    </div>

    <section class="cover-user bg-white">
        <div class="container-fluid px-0">
            <div class="row g-0">
                <div class="col-lg-4 cover-my-30 order-2">
                    <div class="cover-user-img d-flex align-items-center">
                        <div class="row">
                            <div class="col-12">
                                <div class="card login-page border-0" style="z-index: 1">
                                    <div class="card-body p-0">
                                        <div class="row">
                                            <?php if ($error) : ?>
                                                <div class="alert alert-danger"><?php echo $error; ?></div>
                                            <?php endif; ?>

                                            <div class="alert alert-info">Please log on to use the hotspot service.</div>
                                            <?php if ($trial == 'yes') : ?>
                                                <div class="alert alert-info">
                                                    Free trial available, <a href="<?php echo $linkloginonly; ?>?dst=<?php echo $linkorigesc; ?>&amp;username=T-<?php echo $macesc; ?>">click here</a>.
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <h4 class="card-title text-center">Login</h4>
                                        <form id="loginForm" class="form-horizontal" role="form" action="<?php echo $linkloginonly; ?>" method="post">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label class="form-label">Username <span class="text-danger">*</span></label>
                                                        <div class="form-icon position-relative">
                                                            <i data-feather="user" class="fea icon-sm icons"></i>
                                                            <input type="text" class="form-control ps-5" placeholder="Username" name="username" autofocus required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label class="form-label">Password <span class="text-danger">*</span></label>
                                                        <div class="form-icon position-relative">
                                                            <i data-feather="key" class="fea icon-sm icons"></i>
                                                            <input type="password" class="form-control ps-5" placeholder="Password" name="password" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 mb-3">
                                                    <div class="d-grid">
                                                        <button type="submit" class="btn btn-primary">Login</button>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <small style="color: #efefef">Hak Cipta &copy; <?= date('Y') ?></small>
                                                </div>
                                                <div class="col-6">
                                                    <a href="https://giradia.id" target="_blank" class="text-dark fw-bold" style="float: right;">GIRADIA</a>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 offset-lg-4 padding-less img order-1" style="background-image:url(http://giradia.id/storage/upload/FNlCdRZ7VnayevLLa3hUBi8qVE2Uv4Yhfb5zbz5W.jpg)"></div>
            </div>
        </div>
    </section>

    <script src="main/js/bootstrap.bundle.min.js"></script>
    <!-- Icons -->
    <script src="main/js/feather.min.js"></script>
    <!-- Main Js -->
    <script src="main/js/plugins.init.js"></script>
    <script src="main/js/app.js"></script>


    <?php if ($chapid) : ?>
        <script type="text/javascript" src="js/md5.js"></script>
        <script type="text/javascript">
            <!--
            function doLogin() {
                <?php if (strlen($chapid) < 1) echo "return true;\n"; ?>
                document.sendin.username.value = document.login.username.value;
                document.sendin.password.value = hexMD5('<?php echo $chapid; ?>' + document.login.password.value + '<?php echo $chapchallenge; ?>');
                document.sendin.submit();
                return false;
            }
            //
            -->
        </script>
    <?php endif; ?>

    <script type="text/javascript">
        document.login.username.focus();
    </script>

</body>

</html>