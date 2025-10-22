<?php
// ==========================================================================
// VERSALLES RPG - A ESTANTE (Minha Biblioteca) (v2)
// ==========================================================================

// --- 1. BOOTSTRAP E CONFIGURAÇÃO DA PÁGINA ---
$pageTitle = 'Minha Estante';
require_once 'core/header.php'; // Carrega o header, que executa o auth_guard e nos dá $currentUser

// --- 2. LÓGICA DE DADOS (PLACEHOLDER) ---
// No futuro, isso será uma consulta SQL: "SELECT p.* FROM products p 
// JOIN user_purchases up ON p.id = up.product_id 
// WHERE up.user_id = $currentUser['id']"

// Vamos usar dados de placeholder para construir o design.
$myLibraryItems = [
    [
        'id' => 1,
        'title' => 'Versalles: Livro Básico de Regras',
        'image' => 'https://placehold.co/300x400/0a0f1e/E8C468?text=Versalles+Core',
        'download_link' => '#',
        'store_link' => 'product.php?slug=versalles-core'
    ],
    [
        'id' => 2,
        'title' => 'A Noite Eterna de Corvus',
        'image' => 'https://placehold.co/300x400/0a0f1e/E8C468?text=Aventura+de+Horror',
        'download_link' => '#',
        'store_link' => 'product.php?slug=noite-eterna-corvus'
    ],
    [
        'id' => 3,
        'title' => 'Pacote de Mapas: Cidades Medievais',
        'image' => 'https://placehold.co/300x400/4a5568/E8C468?text=Map+Pack',
        'download_link' => '#',
        'store_link' => 'product.php?slug=map-pack-medieval'
    ],
    [
        'id' => 4,
        'title' => 'Trilha Sonora: Ecos de Zarthus',
        'image' => 'https://placehold.co/300x400/E8C468/0a0f1e?text=Soundtrack',
        'download_link' => '#',
        'store_link' => 'product.php?slug=ecos-de-zarthus-ost'
    ],
];

?>

<div class="library-container">
    <header class="page-header">
        <h1 class="page-title">Minha Estante</h1>
        <p class="page-subtitle">Sua coleção pessoal de crônicas, regras e ferramentas.</p>
    </header>

    <div class="library-action-bar">
        <div class="library-filters">
            <div class="select-group">
                <select id="filter-type" name="type">
                    <option value="">Todos os Itens</option>
                    <option value="rules">Livros de Regras</option>
                    <option value="adventures">Aventuras</option>
                    <option value="assets">Assets (Mapas, Tokens)</option>
                    <option value="audio">Áudio</option>
                </select>
            </div>
            <div class="form-group search-group">
                <input type="text" id="library-search" name="search" required placeholder=" ">
                <label for="library-search">Buscar na estante...</label>
            </div>
        </div>
    </div>

    <div class="library-grid">
        <?php if (empty($myLibraryItems)): ?>
            <p class="library-empty-message">Sua estante está vazia. <a href="store.php">Visite o Mercado</a> para encontrar sua próxima grande história.</p>
        <?php else: ?>
            <?php foreach ($myLibraryItems as $item): ?>
                <div class="library-card">
                    <a href="<?= $item['store_link'] ?>" class="library-card-image-link">
                        <img src="<?= $item['image'] ?>" alt="Capa de <?= sanitize($item['title']) ?>" class="library-card-image">
                    </a>
                    <div class="library-card-content">
                        <h3 class="library-card-title"><?= sanitize($item['title']) ?></h3>
                    </div>
                    <div class="library-card-footer">
                        <a href="<?= $item['download_link'] ?>" class="library-download-button">Baixar</a>
                        <a href="<?= $item['store_link'] ?>" class="library-store-button">Ver na Loja</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php
// --- 4. INCLUIR O FOOTER ---
require_once 'core/footer.php';
?>