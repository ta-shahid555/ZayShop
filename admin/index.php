<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css">
    <link rel="stylesheet" href="custom.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
  <!--begin::Body-->
  <body class="lockscreen bg-body-secondary">
    <div class="lockscreen-wrapper">
      <div class="lockscreen-logo">
        <a href="../index.html" class="text-success" style="font-weight: bold;">Zay Shop</a>
      </div>
      <div class="lockscreen-name">John Doe</div>
      <div class="lockscreen-item">
        <div class="lockscreen-image">
          <img src="assets/images/user1-128x128.jpg" alt="User Image" />
        </div>
        <form class="lockscreen-credentials">
          <div class="input-group">
            <input type="password" class="form-control shadow-none" placeholder="password" />
            <div class="input-group-text border-0 bg-transparent px-1">
              <button type="button" class="btn shadow-none">
                <i class="bi bi-box-arrow-right text-body-secondary"></i>
              </button>
            </div>
          </div>
        </form>
      </div>
      <div class="help-block text-center">Enter your password to retrieve your session</div>
      <div class="text-center">
        <a href="login.html" class="text-decoration-none text-success">Or sign in as a different user</a>
      </div>
      <div class="lockscreen-footer text-center">
        Copyright © 2014-2025 &nbsp;
        <b>
          <a href="index.html"
            class="link-success link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover text-success"
            >ZayShop.io
          </a>
        </b>
        <br />
        All Rights Reserved.
      </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>
    <script>
      $(document).ready(function() {
        $('select').niceSelect();
      });
    </script>
  </body>
  <!--end::Body-->
</html>