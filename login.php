<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0;" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="pragma" content="no-cache" />
    <meta http-equiv="expires" content="-1" />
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
    <style>
        .transisi {
            animation: fadein 1s;
            -moz-animation: fadein 1s;
            /* Firefox */
            -webkit-animation: fadein 1s;
            /* Safari and Chrome */
            -o-animation: fadein 1s;
            /* Opera */
        }
    </style>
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
                                            <?php if ($trial == 'yes') : ?>
                                                <div class="alert alert-info">
                                                    Free trial available, <a href="<?php echo $linkloginonly; ?>?dst=<?php echo $linkorigesc; ?>&amp;username=T-<?php echo $macesc; ?>">click here</a>.
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <h4 class="card-title text-center">Hotspot Giradia</h4>
                                        <div class="alert alert-info" role="alert">
                                            <strong>
                                                <center>
                                                    Login Hotspot Giradia
                                                </center>
                                            </strong>
                                        </div>
                                        <form id="loginForm" class="form-horizontal" role="form" action="<?php echo $linkloginonly; ?>" method="post">
                                            <!-- Nav Tabs Start -->
                                            <div class="row" id="ctr">
                                                <div class="col-lg-12">
                                                    <ul class="nav nav-pills nav-justified flex-column flex-sm-row rounded" id="pills-tab" role="tablist">
                                                        <li class="nav-item">
                                                            <button class="nav-link rounded active" id="pills-cloud-tab" onclick="voucher();" data-bs-toggle="pill" href="#pills-cloud" role="tab" aria-controls="pills-cloud" aria-selected="false">
                                                                <div class="text-center py-2">
                                                                    <h6 class="mb-0">Voucher</h6>
                                                                </div>
                                                            </button>
                                                            <!--end nav link-->
                                                        </li>
                                                        <!--end nav item-->

                                                        <li class="nav-item">
                                                            <button class="nav-link rounded" id="pills-smart-tab" onclick="member();" data-bs-toggle="pill" href="#pills-smart" role="tab" aria-controls="pills-smart" aria-selected="false">
                                                                <div class="text-center py-2">
                                                                    <h6 class="mb-0">Member</h6>
                                                                </div>
                                                            </button>
                                                            <!--end nav link-->
                                                        </li>
                                                        <!--end nav item-->
                                                        <!--end nav item-->
                                                    </ul>
                                                    <!--end nav pills-->
                                                </div>
                                                <!--end col-->
                                            </div>
                                            <!--end col-->
                                            <!-- Nav Tabs End -->
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label class="form-label" id="usern">Voucher <span class="text-danger">*</span></label>
                                                        <div class="form-icon position-relative">
                                                            <i data-feather="user" class="fea icon-sm icons"></i>
                                                            <input type="text" class="form-control ps-5" placeholder="Voucher" id="username" name="username" value="<?= $username ?>" autocomplete="off" autofocus required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 pass" id="passw">
                                                    <div class="mb-3">
                                                        <h5 id="pwd" style="display:none;" class="transisi">Password</h5>
                                                        <div class="form-icon position-relative">
                                                            <i data-feather="key" id="key" class="fea icon-sm icons transisi"></i>
                                                            <input type="hidden" label="false" class="form-control ps-5 transisi" placeholder="Password" id="password" autocomplete="off" name="password" required>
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
                <?php
                $url = "https://giradia.id/api/warung/DYIIoKlEK";
                $content = file_get_contents($url);
                $content = utf8_encode($content);
                $result = json_decode($content, true);
                ?>
                <?php
                foreach ($result as $foto) {
                ?>
                    <div class="col-lg-8 offset-lg-4 padding-less img order-1" style="background-image:url(http://giradia.id/storage/<?= $foto['foto'] ?>)"></div>
                <?php
                }
                ?>
            </div>
        </div>
    </section>
    <section class="bg-half bg-light d-table w-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12 text-center">
                    <div class="page-next-level">
                        <h4 class="title"> Point Of Sales </h4>
                        <div class="page-next">
                            <nav aria-label="breadcrumb" class="d-inline-block">
                                <ul class="breadcrumb bg-white rounded shadow mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">Giradia</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">Hotspot</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Point Of Sales</li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
                <!--end col-->
            </div>
            <!--end row-->
        </div>
        <!--end container-->
    </section>
    <!--end section-->
    <div class="position-relative">
        <div class="shape overflow-hidden text-white">
            <svg viewBox="0 0 2880 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 48H1437.5H2880V0H2160C1442.5 52 720 0 720 0H0V48Z" fill="currentColor"></path>
            </svg>
        </div>
    </div>
    <!-- Hero End -->
    <!-- Start Products -->
    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-4 col-12">
                    <div class="card border-0 sidebar sticky-bar">
                        <div class="card-body p-0">
                            <div class="widget">
                                <form role="search" method="get">
                                    <div class="input-group mb-3 border rounded">
                                        <input type="text" id="s" name="s" class="form-control border-0 inputsearchproduk" placeholder="Cari Sesuatu...">
                                        <button type="submit" class="input-group-text bg-white border-0" id="searchsubmit"><i class="uil uil-search" style="color: white"></i></button>
                                    </div>
                                </form>
                            </div>
                            <div class="widget mt-4 pt-2">
                                <h5 class="widget-title">Kategori</h5>
                                <ul class="list-unstyled mt-4 mb-0 blog-categories">
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9 col-md-8 col-12 mt-5 pt-2 mt-sm-0 pt-sm-0">
                    <div class="row align-items-center">
                        <div class="col-lg-12 col-md-12">
                            <div class="section-title float-right text-right">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <?php
                        # $url = "https://hotspot.giradia.id/api/menu/DYIIoKlEK";
                        # $content = file_get_contents($url);
                        # $content = utf8_encode($content);
                        # $result = json_decode($content, true);

                        $result = [];
                        ?>
                        <?php
                        foreach ($result as $item) {
                        ?>
                            <div class="col-lg-4 col-md-6 col-12 mt-4 pt-2" style="display: none">
                                <div class="card shop-list border-0 position-relative">
                                    <ul class="label list-unstyled mb-0">
                                        <li><a href="javascript:void(0)" class="badge badge-link rounded-pill bg-success"><?= $item['category'] ?></a></li>
                                    </ul>
                                    <div class="shop-image position-relative overflow-hidden rounded shadow">
                                        <a href="javascript:void(0)"><img src="https://hotspot.giradia.id/storage/<?= $item['gambar'] ?>" class="img-fluid w-100" style="object-fit: cover;height: 300px;" alt=""></a>
                                        <a href="javascript:void(0)" class="overlay-work">
                                            <img src="https://hotspot.giradia.id/storage/<?= $item['gambar'] ?>" class="img-fluid w-100" style="object-fit: cover;height: 300px;" alt="">
                                        </a>
                                        <ul class="list-unstyled shop-icons">
                                            <li class="mt-2"><a href="javascript:void(0)" class="btn btn-icon btn-pills btn-soft-warning"><i data-feather="shopping-cart" class="icons"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="card-body content pt-4 p-2">
                                        <a href="shop-product-detail.html" class="text-dark product-name h6"><?= $item['nama'] ?></a>
                                        <div class="d-flex justify-content-between mt-1">
                                            <h6 class="text-muted small fst-italic mb-0 mt-1"><?= rupiah($item['harga']) ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                    <div class="row" id="hasilProduk"></div>
                </div>
            </div>
        </div>
        </div>
    </section>
    <script src="main/js/bootstrap.bundle.min.js"></script>
    <!-- Icons -->
    <script src="main/js/feather.min.js"></script>
    <!-- Main Js -->
    <script src="main/js/plugins.init.js"></script>
    <script src="main/js/app.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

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

    <script type="text/javascript">
        username.value = ""
        var key = document.getElementById("key");
        key.style.display = "none";

        //auto pass by username-->
        function setpass() {
            var user = username.value
            password.value = user;
        }

        username.onkeyup = setpass;

        function voucher() {
            var ctr = document.getElementById("ctr");
            var pwd = document.getElementById("pwd");
            var key = document.getElementById("key");
            var usern = document.getElementById("usern");
            usern.innerHTML = "Voucher <span class='text-danger'>*</span>";
            pwd.style.display = "none";
            key.style.display = "none";
            username.focus();
            password.type = "hidden";
            password.value = username.value;
            username.onkeyup = setpass;
            username.placeholder = "Voucher";
        }

        // change to member mode
        function member() {
            var ctr = document.getElementById("ctr");
            var pwd = document.getElementById("pwd");
            var key = document.getElementById("key");
            var usern = document.getElementById("usern");
            usern.innerHTML = "Username <span class='text-danger'>*</span>";
            pwd.style.display = "";
            key.style.display = "";
            username.focus();
            username.onkeyup = "";
            password.type = "password";
            password.value = "";
            username.placeholder = "Username";
        }

        var fetchProduk = () => {
            var URLAPI = "https://hotspot.giradia.id/api/menu/DYIIoKlEK";
            var URLAPIKATEGORI = "https://hotspot.giradia.id/api/kategori/DYIIoKlEK";
            var renderProduk = (data) => {
                return `<div class="">
                            <div class="card shop-list border-0 position-relative">
                                    <ul class="label list-unstyled mb-0">
                                        <li><a href="javascript:void(0)" class="badge badge-link rounded-pill bg-success">${data['category']}</a></li>
                                    </ul>
                                    <div class="shop-image position-relative overflow-hidden rounded shadow">
                                        <a href="javascript:void(0)"><img src="https://hotspot.giradia.id/storage/${data['gambar']}" class="img-fluid w-100" style="object-fit: cover;height: 300px;" alt=""></a>
                                        <a href="javascript:void(0)" class="overlay-work">
                                            <img src="https://hotspot.giradia.id/storage/${data['gambar']}" class="img-fluid w-100" style="object-fit: cover;height: 300px;" alt="">
                                        </a>
                                    </div>
                                    <div class="card-body content pt-4 p-2">
                                        <a href="shop-product-detail.html" class="text-dark product-name h6">${data['nama']}</a>
                                        <div class="d-flex justify-content-between mt-1">
                                            <h6 class="text-muted small fst-italic mb-0 mt-1">Rp ${data['harga']}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>`
            }
            var listeningSearchInput = (e) => {
                // console.log(e.target.value)
                var keyword = false;
                if (typeof e == "object")
                    if (e.target.value.toString().length > 2)
                        keyword = e.target.value.toString().toLowerCase();
                if (typeof e == "string")
                    keyword = e.toString().toLowerCase()
                // keyword = keyword.toString().toLowerCase();
                console.log(keyword);
                fetch(URLAPI)
                    .then((r) => r.json())
                    .then((data) => {
                        var hasilProduk = document.getElementById("hasilProduk");
                        hasilProduk.innerHTML = "";
                        data.forEach((e) => {
                            var produkDiv = document.createElement("div");
                            produkDiv.setAttribute("class", "col-lg-4 col-md-6 col-12 mt-4 pt-2");
                            produkDiv.innerHTML = typeof keyword == "string" ?
                                (e.nama.toString().toLowerCase().match(keyword) ? renderProduk(e) : (
                                    e.category.toString().toLowerCase().match(keyword) ? renderProduk(e) : ""
                                )) : renderProduk(e)
                            console.log(produkDiv)
                            hasilProduk.appendChild(produkDiv.innerHTML.toString().length > 0 ? produkDiv : document.createDocumentFragment());
                        })
                    })
            }

            var fetchKategori = () => {
                var classKategori = document.getElementsByClassName("blog-categories")[0];
                classKategori.innerHTML = "";
                fetch(URLAPIKATEGORI).then((r) => r.json()).then((data) => {
                    var li = document.createElement("li");
                    var a = document.createElement("a");
                    a.href = "javascript:void(0)"
                    a.innerHTML = "All"
                    li.addEventListener("click", () => {
                        listeningSearchInput(true)
                    });
                    li.appendChild(a)
                    classKategori.appendChild(li);
                    data.forEach((e) => {
                        var li = document.createElement("li");
                        var a = document.createElement("a");
                        a.href = "javascript:void(0)"
                        a.innerHTML = e["name"]
                        li.addEventListener("click", () => {
                            listeningSearchInput(e["name"])
                        });
                        li.appendChild(a)
                        classKategori.appendChild(li);
                    })
                })
            }

            $(document).ready(function() {
                var inputSearchProduk = document.getElementsByClassName("inputsearchproduk")[0];
                inputSearchProduk.addEventListener("change", listeningSearchInput);
                inputSearchProduk.addEventListener("keyup", listeningSearchInput);

                listeningSearchInput(true);
                fetchKategori();
            })
        }
        fetchProduk();
    </script>
    <script>
        $(document).ready(function() {
            window.setTimeout(function() {
                $(".alert").fadeTo(500, 0).slideUp(500, function() {
                    $(this).remove();
                });
            }, 2000);
        });
    </script>
</body>

</html>