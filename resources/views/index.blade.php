<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>LinuxMagicWood - Menuiserie Cameroun</title>

  <!-- Bootstrap CSS -->
  <link href="{{asset('https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css')}}" rel="stylesheet">

  <!-- Font Awesome (icônes sociales) -->
  <link rel="stylesheet" href="{{asset('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css')}}" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- Custom CSS -->
  <link rel="stylesheet" href="{{asset('css/accueil.css')}}">

  <style>
    .hero {
            background-image: url("{{asset('image/gallery-image-1.jpg')}}");
            background-size: cover;
            background-position: center;
            height: 95vh;
            display: flex;
            align-items: center;
            color: white;
        }

        
  </style>
</head>
<body class="bg-light">

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow" style="background:#222;">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">LinuxMagicWood</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
              aria-controls="mainNavbar" aria-expanded="false" aria-label="Basculer la navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">
        <ul class="navbar-nav align-items-lg-center">
          <li class="nav-item"><a class="nav-link" href="#hero">Accueil</a></li>
          <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="#realisations">Réalisations</a></li>
          <li class="nav-item"><a class="nav-link" href="#propos">À propos</a></li>
          <li class="nav-item"><a class="nav-link" href="#temoignages">Avis</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- HERO -->
  <header id="hero" class="hero">
    <div class="overlay d-flex align-items-center">
      <div class="container text-white">
        <div class="row">
          <div class="col-lg-8">
            <h1 class="display-4 fw-bold">L'Art du Bois, la Passion du Détail </h1>
            <p class="lead">Fabrication, conception et installation de meubles modernes, élégants et durables au Cameroun.</p>
            <a href="#realisations" class="btn btn-dark btn-lg me-2">Voir nos réalisations</a>
            <a href="#contact" class="btn btn-outline-light btn-lg">Demander un devis</a>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- STATISTIQUES -->
  <section class="container py-5 mt-5">
    <div class="row text-center g-4">
      <div class="col-6 col-md-3">
        <div class="stat-box shadow-sm p-4 rounded">
          <h2 class="fw-bold mb-0">10+</h2>
          <p class="mb-0">Années d'expérience</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-box shadow-sm p-4 rounded">
          <h2 class="fw-bold mb-0">350+</h2>
          <p class="mb-0">Clients satisfaits</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-box shadow-sm p-4 rounded">
          <h2 class="fw-bold mb-0">1200+</h2>
          <p class="mb-0">Projets réalisés</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-box shadow-sm p-4 rounded">
          <h2 class="fw-bold mb-0">10</h2>
          <p class="mb-0">Artisans experts</p>
        </div>
      </div>
    </div>
  </section>

  <!-- SERVICES -->
  <section id="services" class="container py-5">
    <h2 class="mb-4 fw-bold">Nos Services</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <article class="card service-card h-100 border-0 shadow-sm">
          <img src="image/gallery-image-1.jpg" class="card-img-top img-fluid" alt="Meubles sur mesure">
          <div class="card-body">
            <h5 class="card-title">Meubles sur mesure</h5>
            <p class="card-text">Création de meubles uniques pour salons, chambres et bureaux, adaptés à vos contraintes.</p>
          </div>
        </article>
      </div>

      <div class="col-md-4">
        <article class="card service-card h-100 border-0 shadow-sm">
          <img src="image/gallery-image-2.jpg" class="card-img-top img-fluid" alt="Pose de portes">
          <div class="card-body">
            <h5 class="card-title">Pose de portes</h5>
            <p class="card-text">Installation professionnelle de portes intérieures, vitrées ou blindées.</p>
          </div>
        </article>
      </div>

      <div class="col-md-4">
        <article class="card service-card h-100 border-0 shadow-sm">
          <img src="image/gallery-image-3.jpg" class="card-img-top img-fluid" alt="Cuisines sur mesure">
          <div class="card-body">
            <h5 class="card-title">Cuisines sur mesure</h5>
            <p class="card-text">Conception ergonomique et design moderne pour votre cuisine.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- REALISATIONS -->
  <section id="realisations" class="container py-5">
    <h2 class="mb-4 fw-bold">Nos Réalisations</h2>
    <div class="row g-3">
      <div class="col-6 col-md-3"><img src="{{'image/gallery-image-1.jpg'}}" class="img-fluid rounded" alt=""></div>
      <div class="col-6 col-md-3"><img src="{{'image/gallery-image-2.jpg'}}" class="img-fluid rounded" alt=""></div>
      <div class="col-6 col-md-3"><img src="{{'image/gallery-image-3.jpg'}}" class="img-fluid rounded" alt=""></div>
      <div class="col-6 col-md-3"><img src="{{'image/gallery-image-4.jpg'}}" class="img-fluid rounded" alt=""></div>
    </div>

  </section>

  <!-- A PROPOS -->
  <section id="propos" class="py-5 bg-white">
    <div class="container">
      <h2 class="mb-4 fw-bold">À propos de nous</h2>
      <div class="row align-items-center g-4">
        <div class="col-lg-5">
          <img src="{{'image/gallery-image-4.jpg'}}" class="img-fluid rounded shadow-sm" alt="Atelier LinuxMagicWood">
        </div>
        <div class="col-lg-7">
          <p class="lead"><strong>LinuxMagicWood</strong> est une société camerounaise spécialisée dans la menuiserie artisanale et industrielle. Nous combinons savoir-faire traditionnel et outils modernes pour produire des meubles durables et esthétiques.</p>
          <ul class="list-unstyled">
            <li><i class="fa fa-check me-2" aria-hidden="true"></i>Conception sur mesure et conseils personnalisés</li>
            <li><i class="fa fa-check me-2" aria-hidden="true"></i>Matériaux de qualité et finitions soignées</li>
            <li><i class="fa fa-check me-2" aria-hidden="true"></i>Pose et installation par nos équipes</li>
          </ul>
          <p>Nous travaillons pour des particuliers, des architectes et des entreprises. Notre équipe veille à respecter les délais et la propreté du chantier.</p>
          <a href="#contact" class="btn btn-primary">Demander un devis</a>
        </div>
      </div>
    </div>
  </section>


  <!-- EQUIPE / MEMBRES -->
<section id="membres" class="py-5 bg-white">
  <div class="container">
    <h2 class="mb-4 fw-bold">Notre équipe</h2>

    <div id="teamCarousel" class="carousel slide" data-bs-ride="false" data-bs-interval="false">
      <div class="carousel-inner">

        <!-- slide 1 : membres 1,2,3 -->
        <div class="carousel-item active">
          <div class="row gx-3">

            <div class="col-12 col-md-4">
              <div class="card border-0 text-center team-card p-3">
                <img src="{{'image/website_web_12218.webp'}}" class="rounded-circle mx-auto d-block team-photo" alt="Membre 1">
                <div class="card-body p-2">
                  <h5 class="mb-1 fw-bold">Emmanuel T.</h5>
                  <p class="text-muted mb-2 small">Chef d'atelier</p>
                  <div class="team-social">
                    <a href="#" aria-label="Facebook Emmanuel"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter Emmanuel"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="LinkedIn Emmanuel"><i class="fab fa-linkedin-in"></i></a>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12 col-md-4">
              <div class="card border-0 text-center team-card p-3">
                <img src="{{'image/website_web_12218.webp'}}" class="rounded-circle mx-auto d-block team-photo" alt="Membre 2">
                <div class="card-body p-2">
                  <h5 class="mb-1 fw-bold">Amina B.</h5>
                  <p class="text-muted mb-2 small">Designer produit</p>
                  <div class="team-social">
                    <a href="#" aria-label="Facebook Amina"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram Amina"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="LinkedIn Amina"><i class="fab fa-linkedin-in"></i></a>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12 col-md-4">
              <div class="card border-0 text-center team-card p-3">
                <img src="image/website_web_12218.webp" class="rounded-circle mx-auto d-block team-photo" alt="Membre 3">
                <div class="card-body p-2">
                  <h5 class="mb-1 fw-bold">Paul N.</h5>
                  <p class="text-muted mb-2 small">Menuisier senior</p>
                  <div class="team-social">
                    <a href="#" aria-label="Facebook Paul"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter Paul"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="LinkedIn Paul"><i class="fab fa-linkedin-in"></i></a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- slide 2 : membres 4,5,6 -->
        <div class="carousel-item">
          <div class="row gx-3">
            <div class="col-12 col-md-4">
              <div class="card border-0 text-center team-card p-3">
                <img src="image/website_web_12218.webp" class="rounded-circle mx-auto d-block team-photo" alt="Membre 4">
                <div class="card-body p-2">
                  <h5 class="mb-1 fw-bold">Sophie K.</h5>
                  <p class="text-muted mb-2 small">Responsable qualité</p>
                  <div class="team-social">
                    <a href="#" aria-label="Facebook Sophie"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram Sophie"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="LinkedIn Sophie"><i class="fab fa-linkedin-in"></i></a>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12 col-md-4">
              <div class="card border-0 text-center team-card p-3">
                <img src="image/website_web_12218.webp" class="rounded-circle mx-auto d-block team-photo" alt="Membre 5">
                <div class="card-body p-2">
                  <h5 class="mb-1 fw-bold">Marc L.</h5>
                  <p class="text-muted mb-2 small">Chargé logistique</p>
                  <div class="team-social">
                    <a href="#" aria-label="Facebook Marc"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter Marc"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="LinkedIn Marc"><i class="fab fa-linkedin-in"></i></a>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12 col-md-4">
              <div class="card border-0 text-center team-card p-3">
                <img src="image/website_web_12218.webp" class="rounded-circle mx-auto d-block team-photo" alt="Membre 6">
                <div class="card-body p-2">
                  <h5 class="mb-1 fw-bold">Rita D.</h5>
                  <p class="text-muted mb-2 small">Relation client</p>
                  <div class="team-social">
                    <a href="#" aria-label="Facebook Rita"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram Rita"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="LinkedIn Rita"><i class="fab fa-linkedin-in"></i></a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#teamCarousel" data-bs-slide="prev" aria-label="Précédent">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#teamCarousel" data-bs-slide="next" aria-label="Suivant">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
      </button>
    </div>
  </div>
</section>
<!-- FIN EQUIPE / MEMBRES -->


  <!-- TEMOIGNAGES -->
  <section id="temoignages" class="py-5">
    <div class="container">
      <h2 class="mb-4 fw-bold">Avis Clients</h2>
      <div class="row g-3">
        <div class="col-md-4">
          <div class="card shadow-sm p-3">
            <div class="d-flex align-items-center">
              <img src="image/website_web_12218.webp" alt="Jean" class="rounded-circle me-3 client-avatar">
              <div>
                <strong>Jean Dupont</strong>
                <p class="mb-0">“Travail de grande qualité, livraison rapide. Je recommande fortement !”</p>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card shadow-sm p-3">
            <div class="d-flex align-items-center">
              <img src="image/website_web_12218.webp" alt="Amina" class="rounded-circle me-3 client-avatar">
              <div>
                <strong>Amina B.</strong>
                <p class="mb-0">“Très bonne écoute et produit conforme à mes attentes.”</p>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card shadow-sm p-3">
            <div class="d-flex align-items-center">
              <img src="image/website_web_12218.webp" alt="Paul" class="rounded-circle me-3 client-avatar">
              <div>
                <strong>Paul N.</strong>
                <p class="mb-0">“Finition impeccable et excellent service après-vente.”</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CONTACT -->
  <section id="contact" class="container py-5">
    <h2 class="mb-4 fw-bold">Contactez-nous</h2>
    <div class="row g-4">
      <div class="col-lg-6">
        <form class="p-4 bg-white shadow rounded" novalidate>
          <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea class="form-control" rows="5" required></textarea>
          </div>
          <button type="submit" class="btn btn-dark">Envoyer</button>
        </form>
      </div>

      <aside class="col-lg-6">
        <div class="p-4 rounded shadow" style="background:#71a5b4; color:#fff; height:440px;">
          <div class="mb-3">
            <h5 class="fw-bold">Adresse</h5>
            <p>Douala, Cameroun</p>
          </div>

          <div class="mb-3">
          <h5 class="fw-bold">Téléphone</h5>
          <p>+237 6XX XXX XXX</p>
          </div>
          
          <div class="mb-3">
          <h5 class="fw-bold">Email</h5>
          <p>contact@linuxmagicwood.com</p>
          </div>
             
        </div>
      </aside>
    </div>
  </section>


  <!-- INFO SECTION (footer-like) -->
  <section class="info_section mt-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <h4>Contact</h4>
          <p><i class="fa fa-map-marker-alt me-2"></i>Douala, Cameroun</p>
          <p><i class="fa fa-phone me-2"></i>+237 6XX XXX XXX</p>
          <p><i class="fa fa-envelope me-2"></i>contact@linuxmagicwood.com</p>
          <div class="info_social mt-2">
            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
            <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <h4>Info</h4>
          <p>Nous fournissons des solutions de menuiserie adaptées à vos projets, du particulier au professionnel.</p>
        </div>

        <div class="col-md-6 col-lg-3 mx-auto">
          <h4>Liens utiles</h4>
          <nav class="d-flex flex-column">
            <a href="#hero">Accueil</a>
            <a href="#services">Services</a>
            <a href="#realisations">Réalisations</a>
            <a href="#propos">À propos</a>
          </nav>
        </div>

        <div class="col-md-6 col-lg-3">
          <h4>Newsletter</h4>
          <form>
            <input type="email" class="form-control mb-2" placeholder="Entrer votre email">
            <button class="btn btn-info w-100">S'abonner</button>
          </form>
        </div>
      </div>
      <hr class="mt-4" />
      <div class="text-center pb-3">
        <small>&copy; <span id="displayYear"></span> LinuxMagicWood — Tous droits réservés.</small>
      </div>
    </div>
  </section>

  <!-- Bootstrap JS (avec Popper) -->
  <script src="{{asset('https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js')}}"></script>

  <script>
    // affiche l'année courante dans le footer
    document.getElementById('displayYear').textContent = new Date().getFullYear();

    <script>
document.querySelectorAll('.carousel').forEach(carousel => {
    let startX = 0;
    let endX = 0;

    carousel.addEventListener('touchstart', e => {
        startX = e.touches[0].clientX;
    });

    carousel.addEventListener('touchmove', e => {
        endX = e.touches[0].clientX;
    });

    carousel.addEventListener('touchend', () => {
        if (startX - endX > 50) {
            bootstrap.Carousel.getInstance(carousel).next(); // swipe gauche
        }
        if (endX - startX > 50) {
            bootstrap.Carousel.getInstance(carousel).prev(); // swipe droit
        }
    });
});
</script>

  </script>
</body>
</html>
