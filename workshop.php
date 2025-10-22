<?php
// ==========================================================================
// VERSALLES RPG - A OFICINA DE CRIAÇÃO (Workshop) (v2)
// ==========================================================================

// --- 1. BOOTSTRAP E CONFIGURAÇÃO DA PÁGINA ---
$pageTitle = 'Oficina de Criação';
require_once 'core/header.php'; // Carrega o header, que executa o auth_guard

// --- 2. LÓGICA DE DADOS (PLACEHOLDER) ---
// No futuro, isso será uma consulta SQL: "SELECT * FROM workshop_items WHERE status = 'approved' ORDER BY created_at DESC"
// Vamos usar dados de placeholder.
$workshopItems = [
    [
        'id' => 1,
        'title' => 'Bestiário Expandido de Corvus',
        'author' => 'Mestre_Caligo',
        'type' => 'Bestiário',
        'system' => 'Versalles',
        'image' => 'https://placehold.co/600x400/0a0f1e/E8C468?text=Bestiário',
        'rating' => 4.9,
        'downloads' => 1204,
    ],
    [
        'id' => 2,
        'title' => 'Pacote de Mapas: Tavernas Sombrias',
        'author' => 'Aria_Aventureira',
        'type' => 'Mapas',
        'system' => 'D&D 5e',
        'image' => 'https://placehold.co/600x400/4a5568/E8C468?text=Tavernas',
        'rating' => 4.7,
        'downloads' => 876,
    ],
    [
        'id' => 3,
        'title' => 'Aventura: O Culto do Olho Cego',
        'author' => 'Rogue_Shadow',
        'type' => 'Aventura',
        'system' => 'Chamado de Cthulhu',
        'image' => 'https://placehold.co/600x400/E8C468/0a0f1e?text=Culto',
        'rating' => 4.8,
        'downloads' => 932,
    ],
];

?>

<div class="workshop-container">
    <header class="page-header">
        <h1 class="page-title">Oficina de Criação</h1>
        <p class="page-subtitle">Explore criações, mods e ferramentas forjadas pela comunidade.</p>
    </header>

    <div class="workshop-action-bar">
        <div class="workshop-filters">
            <div class="select-group">
                <select id="filter-system" name="system">
                    <option value="">Todos os Sistemas</option>
                    <option value="versalles">Versalles</option>
                    <option value="dnd5e">D&D 5e</option>
                    <option value="cthulhu">Chamado de Cthulhu</option>
                </select>
            </div>
            <div class="select-group">
                <select id="filter-type" name="type">
                    <option value="">Todos os Tipos</option>
                    <option value="aventura">Aventuras</option>
                    <option value="bestiario">Bestiários</option>
                    <option value="mapas">Mapas</option>
                    <option value="tokens">Tokens</option>
                </select>
            </div>
            <div class="form-group search-group">
                <input type="text" id="workshop-search" name="search" required placeholder=" ">
                <label for="workshop-search">Buscar na oficina...</label>
            </div>
        </div>
        <a href="workshop-upload.php" class="workshop-upload-button">Publicar Criação</a>
    </div>

    <div class="workshop-grid">
        <?php if (empty($workshopItems)): ?>
            <p class="workshop-empty-message">A oficina está silenciosa. Seja o primeiro a forjar uma nova criação!</p>
        <?php else: ?>
            <?php foreach ($workshopItems as $item): ?>
                <a href="workshop-item.php?id=<?= $item['id'] ?>" class="workshop-card">
                    <div class="workshop-card-banner" style="background-image: url('<?= $item['image'] ?>');">
                        <span class="workshop-item-type"><?= sanitize($item['type']) ?></span>
                    </div>
                    <div class="workshop-card-content">
                        <h3 class="workshop-card-title"><?= sanitize($item['title']) ?></h3>
                        <p class="workshop-card-author">Por: <strong>@<?= sanitize($item['author']) ?></strong></p>
                    </div>
                    <div class="workshop-card-footer">
                        <span class="workshop-stats">
                            <span class="icon-star">★</span> <?= $item['rating'] ?>
                        </span>
                        <span class="workshop-stats">
                            <span class="icon-download">↓</span> <?= $item['downloads'] ?>
                        </span>
                        <span class="workshop-system-tag"><?= sanitize($item['system']) ?></span>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php
// --- 4. INCLUIR O FOOTER ---
require_once 'core/footer.php';
?>