<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tab Web</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
      crossorigin="anonymous"
    />

    <link rel="Icon" type="image/png" href="img/Cisco_logo_blue_2016.svg.png" />
    <style>
      body {
        font-family: Arial, sans-serif;
        margin: 20px;
        background-color: aliceblue;
      }
      .bg-nav {
        background-color: antiquewhite;
      }
      .navbar-nav .nav-link {
        color: darkblue !important;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.4s;
      }
      .navbar-nav .nav-link:hover {
        color: aqua !important;
      }
      .tab {
        display: none;
        padding: 20px;
        border: 1px solid #ccc;
        border-top: none;
      }
      .tab-buttons button {
        padding: 10px 20px;
        cursor: pointer;
        border: 1px solid #ccc;
        background-color: chocolate;
        margin-right: 5px;
      }
      .tab-buttons button.active {
        background-color: #ddd;
      }
      a {
        transition: 0.4s;
      }
      a:hover {
        color: aqua !important;
      }
      p .btn-primary {
        color: cornflowerblue;
        background-color: aliceblue;
        justify-content: center;
        transition: 0.4s;
      }
      p .btn-primary:hover {
        color: darkcyan;
        background-color: cyan;
        border-color: aquamarine;
      }
    </style>
  </head>
  <body>
    <header>
      <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
          <a class="navbar-brand" href="#"
            ><img
              src="img/n-removebg-preview.png"
              alt="Logo Company"
              width="42"
              height="42"
              class="d-inline-block me-2"
          /></a>
          <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNavDropdown"
            aria-controls="navbarNavDropdown"
            aria-expanded="false"
            aria-label="Toggle navigation"
          >
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="website.php"
                  >Home</a
                >
              </li>
              <li class="nav-item dropdown">
                <a
                  class="nav-link dropdown-toggle"
                  href="#"
                  id="navbarDropdownMenuLink"
                  role="button"
                  data-bs-toggle="dropdown"
                  aria-expanded="false"
                >
                  Other
                </a>
                <ul
                  class="dropdown-menu"
                  aria-labelledby="navbarDropdownMenuLink"
                >
                  <li>
                    <a class="dropdown-item" href="Cisco.php"
                      >Cisco Certificates</a
                    >
                  </li>
                  <li>
                    <a class="dropdown-item" href="Project.php"
                      >Other Certificates</a
                    >
                  </li>
                  <li>
                    <a class="dropdown-item" href="Experiences.php"
                      >Back To My Experiences</a
                    >
                  </li>
                </ul>
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </header>
    <div id="tab1" class="tab" style="display: block">
      <div class="row py-4">
        <div class="col-lg-4 mb-4 mb-lg-10">
          <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-3 p-sm-5">
              <div
                class="col-lg-4 mb-4 mb-lg-10 text-center"
                style="width: 6rem"
              >
                <img
                  src="https://gajigesa.com/wp-content/uploads/2022/09/manfaat-sertifikat-bnsp.jpg"
                  class="img-fluid"
                  alt=""
                />
              </div>
              <h3>Network Administrator Madya</h3>
              <p>
                Lorem ipsum dolor sit amet consectetur, adipisicing elit. Libero
                ducimus dignissimos numquam dolor esse, distinctio ullam ea
                aliquam, deserunt suscipit accusamus! Maiores inventore iusto
                tempora officiis. Libero dolorem nobis accusamus iusto nulla
                officia? Dolorum alias ex, quae cumque rem illo.
              </p>
              <p>
                <a class="btn btn-primary" href="Project.html" role="button">
                  More
                </a>
              </p>
            </div>
          </div>
        </div>
        <div class="col-lg-4 mb-4 mb-lg-10">
          <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-3 p-sm-5">
              <div
                class="col-lg-4 mb-4 mb-lg-10 text-center"
                style="width: 6rem"
              >
                <img
                  src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ_GcW0EPRzvVSOWOT7CSmYppXDQqVfqf4FNw&s"
                  class="img-fluid"
                  alt="Mikrotik"
                />
              </div>
              <h3>Basic Training Program (English Languange)</h3>
              <p>
                Lorem ipsum dolor sit amet consectetur adipisicing elit.
                Voluptate provident necessitatibus ad debitis a exercitationem
                quae unde vero hic molestias at saepe ipsa aliquid rerum
                voluptatem enim fuga ab, tempora aut distinctio laboriosam
                dolore quis.
              </p>
              <p>
                <a
                  href="https://www.netacad.com/certificates?issuanceId=658c8cb6-662f-4d63-a7b9-2503bbb0bdaa"
                  >More</a
                >
              </p>
            </div>
          </div>
        </div>
        <div class="col-lg-4 mb-4 mb-lg-10">
          <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-3 p-sm-5">
              <div
                class="col-lg-4 mb-4 mb-lg-10 text-center"
                style="width: 6rem"
              >
                <img
                  src="https://karirlab-prod-bucket.s3.ap-southeast-1.amazonaws.com/files/privates/cVICYF2IjlDsgUYW52k2cwpJhmNfSjAFQfXjm2iy.png"
                  class="img-fluid"
                  alt="WWW"
                />
              </div>
              <h3>Cloud Computing For Jobseekers</h3>
              <p>
                Lorem, ipsum dolor sit amet consectetur adipisicing elit. Aut
                fugit totam eligendi. Laborum, et maiores asperiores accusamus
                praesentium itaque quia ex nesciunt quaerat, aperiam delectus
                commodi magni sit dolores nostrum non officia consequatur minus
                quis ipsa architecto? Rem, odit sed.
              </p>
              <p>
                <a
                  href="https://www.netacad.com/certificates?issuanceId=912b82a4-c644-4507-82d2-7ad8447669a5"
                  >More</a
                >
              </p>
            </div>
          </div>
        </div>
      </div>
      <div class="row py-4">
        <div class="col-lg-4 mb-4 mb-lg-10">
          <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-3 p-sm-5">
              <div
                class="col-lg-4 mb-4 mb-lg-10 text-center"
                style="width: 6rem"
              >
                <img
                  src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRn8sz_kspdcT_qnJclc1p9ElZ4yNGIxx9w8g&s"
                  class="img-fluid"
                  alt=""
                />
              </div>
              <h3>Tahfidzul Quran 12 Juz</h3>
              <p>
                Lorem ipsum dolor sit amet consectetur, adipisicing elit. Libero
                ducimus dignissimos numquam dolor esse, distinctio ullam ea
                aliquam, deserunt suscipit accusamus! Maiores inventore iusto
                tempora officiis. Libero dolorem nobis accusamus iusto nulla
                officia? Dolorum alias ex, quae cumque rem illo.
              </p>
              <p>
                <a
                  href="https://www.netacad.com/certificates?issuanceId=95216b71-c5e1-4327-b2ec-b4b909dce85e"
                  >More</a
                >
              </p>
            </div>
          </div>
        </div>
        <div class="col-lg-4 mb-4 mb-lg-10">
          <div class="card border-0 rounded-4 shadow-sm">
            <div class="card-body p-3 p-sm-5">
              <div
                class="col-lg-4 mb-4 mb-lg-10 text-center"
                style="width: 6rem"
              >
                <img
                  src="https://haltevacademy.com/wp-content/uploads/2022/01/logo-transparent-haltev.png"
                  class="img-fluid"
                  alt="Mikrotik"
                />
              </div>
              <h3>Junior Web Development</h3>
              <p>
                Lorem ipsum dolor sit amet consectetur adipisicing elit.
                Voluptate provident necessitatibus ad debitis a exercitationem
                quae unde vero hic molestias at saepe ipsa aliquid rerum
                voluptatem enim fuga ab, tempora aut distinctio laboriosam
                dolore quis.
              </p>
              <p>
                <a
                  href="https://www.netacad.com/certificates?issuanceId=45ab5410-8e64-4f4c-9c42-32f257b749c1"
                  >More</a
                >
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div id="tab2" class="tab">
      <div class="card" style="width: 18rem">
        <img
          src="img/Cisco_logo_blue_2016.svg.png"
          class="card-img-top"
          alt="..."
        />
        <div class="card-body">
          <p class="card-text">
            Some quick example text to build on the card title and make up the
            bulk of the card's content.
          </p>
        </div>
      </div>
    </div>
    <div id="tab3" class="tab">
      <h2>Tab 3</h2>
      <p>Ini adalah konten Tab 3.</p>
    </div>

    <script>
      function openTab(event, tabId) {
        var tabs = document.getElementsByClassName("tab");
        for (var i = 0; i < tabs.length; i++) {
          tabs[i].style.display = "none";
        }
        document.getElementById(tabId).style.display = "block";

        var buttons = document
          .getElementsByClassName("tab-buttons")[0]
          .getElementsByTagName("button");
        for (var i = 0; i < buttons.length; i++) {
          buttons[i].classList.remove("active");
        }
        event.currentTarget.classList.add("active");
      }
    </script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
