<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifie si l'utilisateur est connecté
$isLoggedIn = isset($_SESSION['user_id']);
$username = $isLoggedIn ? htmlspecialchars($_SESSION['username'] ?? $_SESSION['user_email'] ?? 'Utilisateur') : '';
$userRole = $isLoggedIn ? htmlspecialchars($_SESSION['user_role'] ?? 'membre') : '';

// Détermine la page active
$currentPage = basename($_SERVER['PHP_SELF']);

// Déterminer le chemin de base pour les liens (adapter selon qu'on est dans view/ ou non)
$basePath = dirname($_SERVER['PHP_SELF']);
$isInViewFolder = strpos($basePath, '/view') !== false;
$linkPrefix = $isInViewFolder ? '' : 'view/';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - Club de Lecture' : 'Club de Lecture'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $isLoggedIn ? '../style.css' : 'style.css'; ?>">
    <style>
        :root {
            --primary-color: #8B4513;
            --secondary-color: #D2B48C;
            --accent-color: #DAA520;
            --dark-color: #3E2723;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        header {
            background: linear-gradient(135deg, var(--dark-color) 0%, var(--primary-color) 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
            color: white;
        }

        .logo-section:hover {
            color: var(--accent-color);
        }

        .logo-icon {
            font-size: 2rem;
            color: var(--accent-color);
        }

        .logo-text h1 {
            margin: 0;
            font-size: 1.8rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .logo-text p {
            margin: 0;
            font-size: 0.85rem;
            color: var(--secondary-color);
            font-style: italic;
        }

        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
            align-items: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        nav a:hover {
            background-color: var(--accent-color);
            color: var(--dark-color);
            transform: translateY(-2px);
        }

        nav a.active {
            background-color: var(--accent-color);
            color: var(--dark-color);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: var(--secondary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: var(--dark-color);
            font-size: 1rem;
        }

        .dropdown {
            position: relative;
        }

        .dropdown-toggle {
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 0.5rem 0;
            min-width: 200px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            display: none;
            z-index: 1000;
        }

        .dropdown:hover .dropdown-menu {
            display: block;
        }

        .dropdown-menu a {
            color: var(--dark-color);
            padding: 0.75rem 1.5rem;
            display: block;
            text-decoration: none;
            font-weight: 400;
            border: none;
            background: none;
            text-align: left;
            width: 100%;
            font-size: 0.95rem;
        }

        .dropdown-menu a:hover {
            background-color: #f0f0f0;
            padding-left: 2rem;
        }

        .dropdown-menu a.logout {
            color: #dc3545;
            border-top: 1px solid #ddd;
        }

        .role-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            margin-left: 0.5rem;
        }

        .role-badge.admin {
            background-color: #dc3545;
            color: white;
        }

        .role-badge.moderator {
            background-color: #ffc107;
            color: var(--dark-color);
        }

        .role-badge.member {
            background-color: #28a745;
            color: white;
        }

        @media (max-width: 768px) {
            .header-container {
                padding: 0 1rem;
            }

            .logo-text h1 {
                font-size: 1.3rem;
            }

            nav ul {
                gap: 1rem;
                font-size: 0.9rem;
            }

            nav a {
                padding: 0.4rem 0.7rem;
            }

            .user-info {
                display: none;
            }

            .user-avatar {
                width: 30px;
                height: 30px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <a href="<?php echo $isLoggedIn ? ($isInViewFolder ? '../index.php' : 'index.php') : ($isInViewFolder ? 'login.php' : 'view/login.php'); ?>" class="logo-section">
                <i class="fas fa-book-open logo-icon"></i>
                <div class="logo-text">
                    <h1>Club de Lecture</h1>
                    <p>Partage ta passion pour les livres</p>
                </div>
            </a>

            <nav>
                <ul>
                    <?php if ($isLoggedIn): ?>
                        <li>
                            <a href="<?php echo $isInViewFolder ? '../index.php' : 'index.php'; ?>" class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>">
                                <i class="fas fa-home"></i> Accueil
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo $isInViewFolder ? 'livres.php' : 'view/livres.php'; ?>" class="<?php echo $currentPage === 'livres.php' ? 'active' : ''; ?>">
                                <i class="fas fa-book"></i> Livres
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo $isInViewFolder ? 'avis.php' : 'view/avis.php'; ?>" class="<?php echo $currentPage === 'avis.php' ? 'active' : ''; ?>">
                                <i class="fas fa-star"></i> Avis
                            </a>
                        </li>
                        <?php if ($userRole === 'administrateur'): ?>
                            <li>
                                <a href="<?php echo $isInViewFolder ? 'gestion_utilisateurs.php' : 'view/gestion_utilisateurs.php'; ?>" class="<?php echo $currentPage === 'gestion_utilisateurs.php' ? 'active' : ''; ?>">
                                    <i class="fas fa-users"></i> Gestion
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="user-menu">
                            <div class="user-info">
                                <span><?php echo $username; ?></span>
                                <span class="role-badge <?php echo strtolower($userRole); ?>"><?php echo strtoupper($userRole); ?></span>
                            </div>
                            <div class="dropdown">
                                <div class="dropdown-toggle">
                                    <div class="user-avatar"><?php echo strtoupper(substr($username, 0, 1)); ?></div>
                                </div>
                                <div class="dropdown-menu">
                                    <a href="profil.php">
                                        <i class="fas fa-user"></i> Mon Profil
                                    </a>
                                    <a href="parametres.php">
                                        <i class="fas fa-cog"></i> Paramètres
                                    </a>
                                    <a href="<?php echo $isInViewFolder ? '../traitement/logout.php' : 'traitement/logout.php'; ?>" class="logout">
                                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                                    </a>
                                </div>
                            </div>
                        </li>
                    <?php else: ?>
                        <li>
                            <a href="<?php echo $isInViewFolder ? 'login.php' : 'view/login.php'; ?>" class="<?php echo $currentPage === 'login.php' ? 'active' : ''; ?>">
                                <i class="fas fa-sign-in-alt"></i> Connexion
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo $isInViewFolder ? 'sign_in.php' : 'view/sign_in.php'; ?>" class="<?php echo $currentPage === 'sign_in.php' ? 'active' : ''; ?>">
                                <i class="fas fa-user-plus"></i> Inscription
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
