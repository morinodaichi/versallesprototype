<?php
// ==========================================================================
// VERSALLES RPG - HEADER MESTRE E NÚCLEO DA APLICAÇÃO (v2)
// FILOSOFIA: "A FUNDAÇÃO DE TODA EXPERIÊNCIA"
// ==========================================================================

// --- 1. CARREGAMENTO DO NÚCLEO E SEGURANÇA ---
// A ordem é crucial. O guardião vem primeiro, sempre.
// require_once __DIR__ . '/bootstrap.php'; // Já carregado pelo index.php ou home.php // Carrega todas as dependências essenciais, incluindo auth_guard e db_connect
// require_once __DIR__ . '/i18n.php';        // (Descomente quando for implementar os idiomas)

// --- 2. PREPARAÇÃO DOS DADOS DA PÁGINA E DO USUÁRIO ---
// Busca os dados do usuário logado para personalizar a interface.
$currentUser = getUserData($pdo, $_SESSION['user_id']);

// Medida de segurança: se o usuário da sessão não existe mais no DB, força o logout.
if (!$currentUser) {
    redirect('logout.php');
}

// Define o avatar a ser exibido, usando um padrão se necessário.
$avatarUrl = !empty($currentUser['avatar_url'])
    ? 'uploads/avatars/' . sanitize($currentUser['avatar_url'])
    : 'assets/img/default-avatar.png';

// Variáveis dinâmicas que podem ser definidas ANTES de incluir o header nas páginas.
// Isso permite que cada página tenha seu próprio título e classes de corpo.
$pageTitle = $pageTitle ?? 'Versalles RPG'; // Título padrão
$bodyClasses = $bodyClasses ?? ''; // Classes de corpo extras

// Pega o nome do arquivo atual (ex: 'profile') para lógicas condicionais.
$currentPage = basename($_SERVER['PHP_SELF'], '.php');

// ==========================================================================
// 3. RENDERIZAÇÃO DO HTML
// ==========================================================================
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assets/img/favicon.png" type="image/png">
    <title><?= sanitize($pageTitle) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&family=Cinzel:wght@700&family=Poppins:wght@200;400;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
    <?php
    // Carrega um CSS específico para a página, se ele existir.
    // Ex: Carregará 'profile.css' na página 'profile.php'.
    if (file_exists("assets/css/{$currentPage}.css")) {
        echo "<link rel='stylesheet' href='assets/css/{$currentPage}.css'>";
    }
    // Incluir CSS para as novas páginas
    if ($currentPage === 'ogl') {
        echo "<link rel='stylesheet' href='assets/css/ogl.css'>";
    } elseif ($currentPage === 'updates') {
        echo "<link rel='stylesheet' href='assets/css/updates.css'>";
    } elseif ($currentPage === 'library') {
        echo "<link rel='stylesheet' href='assets/css/official-library.css'>";
    }
    ?>
</head>
<body class="<?= sanitize($currentPage) ?>-page <?= sanitize($bodyClasses) ?>">

    <header id="main-header">
        <div class="header-container">
            <a href="home.php" class="header-logo">
                V
            </a>

            <nav id="main-nav" class="main-navigation">
                <a href="campaigns.php">Crônicas</a>
                <a href="ogl.php">Jogo Aberto OGL</a>
                <a href="updates.php">Updates</a>
                <a href="library.php">Biblioteca Oficial</a>
                <a href="my_library.php">Minha Estante</a>
                <a href="store.php">Mercado</a>
                <a href="workshop.php">Oficina</a>
                <a href="lfg.php">Taverna</a>
            </nav>

            <div class="header-user-menu">
                <button id="user-menu-button" class="user-avatar-button">
                    <img src="<?= $avatarUrl ?>" alt="Avatar de <?= sanitize($currentUser['username']) ?>">
                </button>

                <div id="user-menu-dropdown" class="user-dropdown-menu">
                    <div class="dropdown-user-info">
                        <strong><?= sanitize($currentUser['username']) ?></strong>
                        <span>Nível 1 Aventureiro</span>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a href="profile.php?user=<?= sanitize($currentUser['username']) ?>">Meu Perfil</a>
                    <a href="settings.php">Configurações</a>
                    <div class="dropdown-divider"></div>
                    <a href="logout.php" class="logout-link">Sair do Universo</a>
                </div>
            </div>
            
            <button id="mobile-menu-button" class="mobile-menu-toggle">☰</button>
        </div>
    </header>

    <main class="site-content">
        ```

### **Como Usar e Personalizar:**

* **Título da Página:** Em qualquer página (ex: `store.php`), defina a variável `$pageTitle` **antes** de chamar o header.
    ```php
    <?php
    $pageTitle = 'Mercado de Maravilhas';
    require_once 'core/header.php';
    ?>
    ```
* **Fundo do Perfil:** Na `profile.php`, você fará algo semelhante para o `<body>`:
    ```php
    <?php
    $pageTitle = 'Perfil de ' . $profileUser['username'];
    // Injeta a classe e o estilo do fundo dinamicamente
    $bodyClasses = 'profile-background-active';
    $bodyStyle = "style=\"background-image: url('uploads/profile_backgrounds/{$profileUser['background_url']}')\"";
    
    // E então o header.php usaria essas variáveis.
    // (A implementação exata do $bodyStyle seria ajustada no header)
    require_once 'core/header.php';
    ?>
    ```

Este `header.php` é a base sólida e inteligente para toda a sua aplicação. O próximo passo lógico é criar o `footer.php` para fechar a estrutura. Vamos para ele?