<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Portofolio</title>
    <link rel="Icon" type="image/png"  href="img/n-removebg-preview.png">
    <!-- Bootstrap Icon -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
      integrity="sha384-tViUnnbYAV00FLIhhi3v/dWt3Jxw4gZQcNoSCxCIFNJVCx7/D55/wXsrNIRANwdD"
      crossorigin="anonymous"
    />
    <!-- External CSS -->
    <link rel="stylesheet" href="website.css"/>
    <!-- Bootstrap CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"
    />
    
  </head>
  <body>
    <!-- header -->
    <header>
      <!-- Navbar -->
      <nav class="navbar navbar-expand-lg bg-primary bg bg-gradient">
        <div class="container-fluid">
          <!-- Navbarbrand -->
          <a class="navbar-brand" href="#">
            <img
              src="img/n-removebg-preview.png"
              alt="Logo Company"
              width="42"
              height="42"
              class="d-inline-block me-2"
            />
            <span class="text-light fs-4 fw-bolder">Andhika Fariz Irwanto</span>
          </a>
          <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
            aria-controls="navbarNav"
            aria-expanded="false"
            aria-label="Toggle navigation"
          >
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse py-3 py-lg-1" id="navbarNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link mx-3" href="website.php">Home</a>
              </li>
              <li class="nav-item dropdown">
                <!-- Activity -->
                <a class="nav-link dropdown-toggle" href="#" id="activityDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Activity
                </a>
                <ul class="dropdown-menu" aria-labelledby="activityDropdown">
                  <li><a class="dropdown-item" href="Experiences.php">Experiences</a></li>
                  <li><a class="dropdown-item" href="training.html">Non Formal Education(Training)</a></li>
                </ul>
              </li>
              <!-- about -->
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="aboutDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  About
                </a>
                <ul class="dropdown-menu" aria-labelledby="aboutDropdown">
                  <li><a class="dropdown-item" href="Cisco.php">Cisco Certificates</a></li>
                  <li><a class="dropdown-item" href="Project.html">Other Certificates</a></li>
                </ul>
              </li>
            </ul>
            <!-- Sosmed -->
            <div class="social-media d-flex mt-3 ms-3 mt-md-0 ms-md-0">
              <a href="" class="btn btn-social-media me-3"
                ><i class="bi bi-facebook"></i
              ></a>
              <a
                href="https://www.instagram.com/p/DFhsPdKStCX/?utm_source=ig_web_copy_link&igsh=MzRlODBiNWFlZA=="
                class="btn btn-social-media me-3"
                ><i class="bi bi-instagram"></i
              ></a>
              <a
                href="www.linkedin.com/in/andhikaprofil-4896b6294"
                class="btn btn-social-media me-3"
                ><i class="bi bi-linkedin"></i
              ></a>
              <button type="button" class="btn btn-outline-info" onclick="window.location.href='login.php'">
                LOGIN
              </button>
            </div>
          </div>
        </div>
      </nav>
    </header>
    <main>
      <div class="container col-lg-xxl-8 px py-5">
        <div class="row flex-lg-row-reverse align-items-center g-5">
          <div class="col-lg-5">
            <img src="img/Desain tanpa judul.png" class="rounded-circle" alt="portofolio">
          </div>
          <div class="col-lg-7">
            <h1 class="fw-bold 1h-2 mb-4" style="color: darkblue;">
              Portfolio of Andhika Fariz Irwanto
            </h1>
            <p>
              I am a graduate of Informatics Engineering from Bhayangkara
              University, Jakarta Raya with a strong interest in IT. With
              in-depth knowledge of network management and solid technical
              skills, I also have several IT certificates such as Cisco, I am
              ready to contribute effectively to a dynamic and innovative IT
              team.
            </p>
          </div>
        </div>
      </div>
      <div id="services" class="container text-center py-5">
        <div class="row">
          <div class="col-lg-8 mx-auto">
            <h3 class="fw-bold 1h-2 mb-3" style="color: darkblue;">            
              EDUCATIONAL JOURNEY
            </h3>
            <p class="lead">
              "I strive to maintain a balance between studying the ever-evolving science of technology and religious knowledge, which is the foundation of my life. Through both, I've gained valuable experiences that not only broaden my knowledge but also shape my character and perspective on the future."
            </p>
          </div>
          <div class="row py-4">
            <div class="col-lg-4 mb-4 mb-lg-10">
              <div class="card border-0 rounded-4 shadow-sm">
                <div class="card-body p-3 p-sm-5">
                  <div class="feature-icon-1 bg-info bg-gradient mb-4">
                    <i class="bi bi-book"></i>
                  </div>
                  <h3 class="fs-4">SMP Madinatul Quran</h3>
                  <p>
                    A boarding school where I studied Islamic religious
                    knowledge and al-quran Knowledge, and have memorized
                    approximately 12 Juz. (2015-2018)
                  </p>
                  <p>
                    <a class="btn btn-primary" href="SMP.html" role="button">
                      More
                    </a>
                  </p>
                </div>
              </div>
            </div>
            <div class="col-lg-4 mb-4 mb-lg-10">
              <div class="card border-0 rounded-4 shadow-sm">
                <div class="card-body p-3 p-sm-5">
                  <div class="feature-icon-1 bg-primary bg-gradient mb-4">
                    <i class="bi bi-book-half"></i>
                  </div>
                  <h3 class="fs-4">SMK Telekomunikasi Telesandi</h3>
                  <p>
                    I study science related to the world of networks and
                    cybersecurity.(2018-2020)
                  </p>
                  <p>
                    <a class="btn btn-primary" href="SMK.html" role="button">
                      More
                    </a>
                  </p>
                </div>
              </div>
            </div>
            <div class="col-lg-4 mb-4 mb-lg-10">
              <div class="card border-0 rounded-4 shadow-sm">
                <div class="card-body p-3 p-sm-5">
                  <div class="feature-icon-1 bg-info bg-gradient mb-4">
                    <i class="bi bi-building-gear"></i>
                  </div>
                  <h3 class="fs-5">Bhayangkara University of Jakarta Raya</h3>
                  <p>
                    Mempelajari Pemrograman, Networking (Cybersecurity,
                    Switching, Routing, Server Management) Cisco Dan Mikrotik.
                    Mengikuti Program SIB Cloud Computing di Chairos
                    Academy.(2020-2024)
                  </p>
                  <p>
                    <a class="btn btn-primary" href="S1.html" role="button">
                      More
                    </a>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div id="about" class="container text-center py-5">
        <div class="row">
        <hr>
        </div>
        <div class="row align-items-center text-start g-5 py-4">
          <div class="col-lg-5">
            <img src="img/Otak.png" class="rounded-pill" alt="company">
          </div>
          <div class="col-lg-7">
            <h4 class="fw-bold 1h-2 mb-3">
              Company Creative With AI For Your Bussiness
            </h4>
            <p>
                Below are the intermediate and basic skills that I have based on what I learned from my lectures and the training that I attended.
            </p>
            <ul>
              <li>
                Networking : CCNA Skill, CCNP Skills, MTCNA Skill, Network
                Troubleshooting, Network Monitoring, Server, Cyber Security
              </li>
              <li>
                Programming : HTML&CSS, Cloud Computing, Javascript, SQL, PHP,
                And Laravel
              </li>
              <li>
                Other Skills : English Languange, Computer, Microsoft Office
              </li>
            </ul>
            <p>
              Below are the intermediate and basic skills that I have based on what I learned from my lectures and the training that I attended.
            </p>
          </div>
          <hr>
        </div>
      </div>
      <!-- Portofolio -->
      <!-- <div id="portofolio" class="container text-center py-5">
        <div class="row">
          <div class="col-lg-8 mx-auto">
            <h3 class="fw-bold 1h-2 mb-3">My Certificates</h3>
            <p>
              I have taken many certifications starting from taking Cisco
              certifications opened by lecturers, and many more.
            </p>
          </div>
        </div> -->
        <!-- Disini portofolio -->
      </div>
      <div class="row py-4 d-flex justify-content-center">
  <div class="col-lg-4 mb-4 mb-lg-10">
    <div class="card border-0 rounded-4 shadow-sm text-center">
      <div class="card-body p-3 p-sm-5">
        <div
          class="mb-4 mx-auto"
          style="width: 6rem"
        >
          <img
            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS2pTtnLnJRoLfqDfm2zY8yTHJ1KBAgZ2q0nQ&s"
            class="img-fluid"
            alt=""
          />
        </div>
        <h3>“My Achievements & Journey”</h3>
        <p>
          Lorem ipsum dolor sit amet consectetur, adipisicing elit. Libero
          ducimus dignissimos numquam dolor esse, distinctio ullam ea aliquam,
          deserunt suscipit accusamus! Maiores inventore iusto tempora officiis.
        </p>
        <p>
          <a class="btn btn-primary" href="index.php" role="button">
            More
          </a>
        </p>
      </div>
    </div>
  </div>
</div>

          </div>
        </div>
      </div>
      <div id="contact" class="container text-center pt-4 pb-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h3 class="fw-bold lh-2 mb-3">CONTACT US</h3>
        </div>
    </div>

    <div class="row align-items-start text-start g-5 pt-4 pb-5">
        <div class="col-lg-7">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.340282103034!2d107.03840447502323!3d-6.218159460840654!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e699adab3013cf3%3A0x36a7c0ed0f06b889!2sPerumahan%20Puri%20Cendana%2C%20Tambun%20Selatan%2C%20Kabupaten%20Bekasi%2C%20Jawa%20Barat!5e0!3m2!1sid!2sid!4v1720263583099!5m2!1sid!2sid"
                class="rounded-4 shadow-sm" width="100%" height="410" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <div class="col-lg-5">
            <div class="card h-100 border-0 rounded-4 shadow-sm">
                <div class="card-body p-4 pb-0">
                    <div class="d-flex py-2">
                        <div class="flex-shrink-0">
                            <i class="bi bi-geo-alt text-primary fs-3"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mb-1">Address</h5>
                            <p>Perumahan Puri Cendana, Tambun Selatan, Bekasi, Jawa Barat</p>
                        </div>
                    </div>
                    <hr class="hr-dotted mt-0">
                    <div class="d-flex py-2">
                        <div class="flex-shrink-0">
                            <i class="bi bi-whatsapp text-primary fs-4"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mb-1">WhatsApp</h5>
                            <p>+62 821-1202-2624</p>
                        </div>
                    </div>
                    <hr class="hr-dotted mt-0">
                    <div class="d-flex py-2">
                        <div class="flex-shrink-0">
                            <i class="bi bi-envelope text-primary fs-4"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mb-1">Email</h5>
                            <p>andhikafariz16@gmail.com</p>
                        </div>
                    </div>
                    <hr class="hr-dotted mt-0">
                    <div class="d-flex py-2">
                        <div class="flex-shrink-0">
                            <i class="bi bi-clock text-primary fs-4"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mb-1">Working Hours</h5>
                            <p>Monday - Saturday, 09.00 AM - 16.00 PM</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    </footer>

    <!-- Popper and Bootstrap JS -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script> -->
</body>

</html>
    </main>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
