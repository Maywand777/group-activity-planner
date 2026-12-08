<head>
  <meta charset="utf-8" />
  <meta http-equiv="x-ua-compatible" content="ie=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="styles/opmaak.css" />
  <link rel="icon" href="../images/logo_head.ico" type="image/x-icon">

  <title>Webtechnologie voor KI/INF 2024</title>
</head>

<body>
  <div class="upper-container">
    <header class="header">
      <a class="header_title">
        <h3 class="header_title">Ikwilnietbowlen</h3>
      </a>
      <nav class="navbar">
        <ul class="nav-list">
          <li><a href="pages/aboutus.php">Over ons</a></li>
          <li><a href="pages/login.php">Log in</a></li>
        </ul>
      </nav>
      <div class="hamburger-menu">
        <div></div>
        <div></div>
        <div></div>
      </div>
      <script>

        // turn on the hamburger menu
        document.querySelector('.hamburger-menu').addEventListener('click', function () {
          var nav = document.querySelector('.nav-list');
          if (nav.style.display === 'none') {
            nav.style.display = 'block';
          } else {
            nav.style.display = 'none';
          }
        });
      </script>
    </header>