<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
      crossorigin="anonymous"
    />

    <title>Training</title>
    <style>
      body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-image: url(img/background\ baru.png);
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        color: #333;
      }
      header {
        color: white;
        text-align: ;
        padding: 0;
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
      img.img-fluid {
        width: 600px;
      }
      section {
        padding: 20px;
        text-align: center;
      }
      .project {
        background: white;
        padding: 15px;
        margin: 10px auto;
        width: 80%;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      }
      footer {
        background: #333;
        color: white;
        text-align: center;
        padding: 10px 0;
        margin-top: 20px;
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
                  Dropdown link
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
                    <a class="dropdown-item" href="S1.html"
                      >College Experiences</a
                    >
                  </li>
                </ul>
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </header>

    <section id="about">
      <h2>Experiences</h2>
    </section>
    <section id="projects">
      <h2>Proyek</h2>
      <div class="project">
        <h3>Judul Proyek 1</h3>
        <img src="img/pare2.jpg" class="img-fluid" alt="..." />
        <p>
          Lorem ipsum dolor sit amet consectetur, adipisicing elit. Impedit
          autem ipsum pariatur maiores vero itaque nemo cupiditate quos nobis
          accusamus, neque porro nostrum dicta deleniti consequatur accusantium
          sequi. Facilis minus voluptas cumque aliquid fugiat ducimus accusamus
          officiis, dolorum necessitatibus nemo laboriosam perspiciatis
          aspernatur facere nostrum fuga. Eius doloribus, culpa reiciendis
          similique sapiente, magni porro ea voluptatem magnam atque veritatis
          explicabo sint ipsa minus delectus iste dolorum impedit provident
          molestias dolores sed earum? Alias officia inventore illo doloribus
          explicabo consectetur quasi reiciendis! Sunt qui libero fugit nam
          sapiente, accusantium quidem laudantium neque quod hic dolorum
          explicabo iusto reprehenderit cumque? Eaque tempora cumque voluptates
          placeat, sed natus adipisci blanditiis totam facilis, ducimus deleniti
          necessitatibus, deserunt tempore. Quibusdam reprehenderit voluptate
          quo magni ducimus quaerat impedit aliquid fugiat, totam odit
          recusandae facilis officiis reiciendis eveniet sequi nulla doloremque
          necessitatibus corrupti molestias placeat dolore, laudantium officia
          cupiditate! Fugit id animi eum nisi corporis ut beatae illo, debitis
          nostrum in repellendus assumenda aliquam itaque quae natus optio?
          Consequuntur, quos minima optio, cumque adipisci maiores nihil porro
          eveniet aliquid expedita exercitationem et, vel sapiente! Voluptas,
          repellat! Debitis cupiditate ab expedita officiis placeat quidem
          architecto modi rem aspernatur dolorum. Doloribus explicabo nulla nemo
          at quos pariatur nisi soluta.
        </p>
      </div>
      <div class="project">
        <h3>Judul Proyek 2</h3>
        <p>Deskripsi singkat proyek.</p>
      </div>
      <div class="project">
        <h3>Judul Proyek 2</h3>
        <p>Deskripsi singkat proyek.</p>
      </div>
    </section>
    <section id="contact">
      <h2>Kontak</h2>
      <p>Email: emailanda@example.com</p>
      <p>LinkedIn: linkedin.com/in/username</p>
    </section>
    <footer>
      <p>Andhika Fariz Irwanto</p>
    </footer>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
