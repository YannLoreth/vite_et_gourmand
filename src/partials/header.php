  <!DOCTYPE html>
  <html lang="fr">

  <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title><?= $titre_page ?> - Vite & Gourmand</title>
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
      <link rel="stylesheet" href="css/style.css">
  </head>

  <body class="d-flex flex-column min-vh-100">
      <nav class="navbar navbar-expand-lg shadow-sm">
          <div class="container-fluid">
              <a class="navbar-brand fw-bold" href="#">Vite et Gourmand</a>
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                  <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse" id="navbarNav">
                  <ul class="navbar-nav ms-auto">
                      <li class="nav-item">
                          <a class="nav-link" href="index.php">Accueil</a>
                      </li>
                      <li class="nav-item">
                          <a class="nav-link" href="#">Nos Menus</a>
                      </li>
                      <li class="nav-item">
                          <a class="nav-link" href="#">Contact</a>
                      </li>
                      <?php if (isset($_SESSION['utilisateur_id'])): ?>
                          <li class="nav-item">
                              <a class="nav-link" href="mon_espace.php">Mon espace</a>
                          </li>
                          <li class="nav-item">
                              <a class="nav-link" href="deconnexion.php">Déconnexion</a>
                          </li>
                      <?php else: ?>
                          <li class="nav-item">
                              <a class="nav-link" href="connexion.php">Connexion</a>
                          </li>
                      <?php endif ?>

                  </ul>
              </div>
          </div>
      </nav>

     <?php require __DIR__ . '/toasts.php'; ?>