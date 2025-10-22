<?php
// ==========================================================================
// VERSALLES RPG - O CORAÇÃO DO UNIVERSO (HOME) (v2)
// ==========================================================================

// Define o título que o header.php usará
$pageTitle = 'Bem-vindo ao Versalles';

// Carrega o header. Isso já cuida da segurança e dos dados do usuário ($currentUser)
require_once 'core/header.php';

// ==========================================================================
// CONTEÚDO DA PÁGINA
// ==========================================================================
?>

<div class="home-container">

    <section class="home-hero">
        <h1 class="hero-title">
            Bem-vindo de volta,
            <span class="hero-username"><?= sanitize($currentUser['username']) ?></span>.
        </h1>
        <p class="hero-subtitle">Sua próxima lenda o aguarda. O que você deseja forjar hoje?</p>
    </section>

    <section class="quick-access-grid">
        <a href="campaigns.php" class="quick-card card-campaigns">
            <h2>Suas Crônicas</h2>
            <p>Ver suas campanhas ativas</p>
        </a>
        <a href="store.php" class="quick-card card-store">
            <h2>O Mercado</h2>
            <p>Descobrir novos sistemas</p>
        </a>
        <a href="profile.php?user=<?= sanitize($currentUser['username']) ?>" class="quick-card card-profile">
            <h2>Seu Perfil</h2>
            <p>Editar sua identidade</p>
        </a>
        <a href="lfg.php" class="quick-card card-lfg">
            <h2>A Taverna</h2>
            <p>Encontrar um novo grupo</p>
        </a>
    </section>

    <section class="news-feed">
        <div class="section-header">
            <h2>Notícias do Universo</h2>
        </div>
        
        <div class="news-grid">
            <div class="news-card">
                <div class="news-image-container">
                    <img src="assets/img/news-placeholder-1.jpg" alt="Novo Sistema Lançado">
                </div>
                <div class="news-content">
                    <span class="news-tag">Novo Sistema</span>
                    <h3>A Sombra do Trono de Cinzas</h3>
                    <p>Mergulhe no novo sistema de horror gótico de Versalles, onde cada sombra esconde um segredo mortal...</p>
                </div>
            </div>

            <div class="news-card">
                <div class="news-image-container">
                    <img src="assets/img/news-placeholder-2.jpg" alt="Atualização da Oficina">
                </div>
                <div class="news-content">
                    <span class="news-tag">Atualização</span>
                    <h3>Oficina de Criação Aberta!</h3>
                    <p>A Oficina agora aceita uploads de mapas e tokens customizados. Mostre ao mundo suas criações...</p>
                </div>
            </div>
        </div>
    </section>

</div>

<?php
// Carrega o footer (que inclui todos os nossos scripts JS)
require_once 'core/footer.php';
?>