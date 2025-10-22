<?php
// ==========================================================================
// VERSALLES RPG - O GRIMÓRIO (Minhas Crônicas) (v2)
// ==========================================================================

// --- 1. BOOTSTRAP E CONFIGURAÇÃO DA PÁGINA ---
$pageTitle = 'Minhas Crônicas';
require_once 'core/header.php'; // Carrega o header, que executa o auth_guard e nos dá $currentUser

// --- 2. LÓGICA DE DADOS (PLACEHOLDER) ---
// No futuro, isso será uma consulta SQL: "SELECT * FROM campaigns 
// JOIN campaign_members ON campaigns.id = campaign_members.campaign_id 
// WHERE campaign_members.user_id = $currentUser['id']"

// Vamos usar dados de placeholder para construir o design.
$myCampaigns = [
    [
        'id' => 2,
        'title' => 'As Areias do Tempo de Zarthus',
        'role' => 'Jogador',
        'system' => 'Dungeons & Dragons 5e',
        'gm' => 'Aria_Aventureira',
        'next_session' => 'Sábado, 25/10 @ 15:00',
        'image' => 'https://placehold.co/600x400/4a5568/E8C468?text=Fantasia+Medieval',
    ],
    [
        'id' => 3,
        'title' => 'Neon e Sombras',
        'role' => 'Mestre',
        'system' => 'Cyberpunk RED',
        'gm' => $currentUser['username'], // O usuário logado é o mestre
        'next_session' => 'Terça, 28/10 @ 20:00',
        'image' => 'https://placehold.co/600x400/E8C468/0a0f1e?text=Sci-Fi+Urbano',
    ],
    [
        'id' => 1,
        'title' => 'A Noite Eterna de Corvus',
        'role' => 'Jogador',
        'system' => 'Chamado de Cthulhu',
        'gm' => 'Mestre_Caligo',
        'next_session' => 'Pausada',
        'image' => 'https://placehold.co/600x400/0a0f1e/E8C468?text=Aventura+de+Horror',
    ],
];

?>

<div class="campaign-container">
    <header class="page-header">
        <h1 class="page-title">Minhas Crônicas</h1>
        <p class="page-subtitle">Todas as aventuras que você joga ou mestra em um só lugar.</p>
    </header>

    <div class="campaign-action-bar">
        <a href="campaign-create.php" class="create-campaign-button">Criar Nova Crônica</a>
    </div>

    <div class="campaign-grid">
        <?php if (empty($myCampaigns)): ?>
            <p class="campaign-empty-message">Seu grimório está vazio. <a href="lfg.php">Encontre uma aventura na Taverna</a> ou crie a sua!</p>
        <?php else: ?>
            <?php foreach ($myCampaigns as $campaign): ?>
                <div class="campaign-card">
                    <div class="campaign-card-banner" style="background-image: url('<?= $campaign['image'] ?>');">
                        <span class="campaign-role <?= strtolower($campaign['role']) ?>"><?= $campaign['role'] ?></span>
                    </div>
                    <div class="campaign-card-content">
                        <h3 class="campaign-title"><?= sanitize($campaign['title']) ?></h3>
                        <p class="campaign-system">Sistema: <?= sanitize($campaign['system']) ?></p>
                        <p class="campaign-master">
                            <?= $campaign['role'] === 'Mestre' ? 'Você é o Mestre' : 'Mestre: <strong>@' . sanitize($campaign['gm']) . '</strong>' ?>
                        </p>
                    </div>
                    <div class="campaign-card-footer">
                        <span class="campaign-next-session"><?= sanitize($campaign['next_session']) ?></span>
                        <a href="campaign-hub.php?id=<?= $campaign['id'] ?>" class="campaign-continue-button">Abrir Crônica</a>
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