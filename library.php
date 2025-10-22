<?php
require_once __DIR__ . '/core/auth_guard.php'; // Protege a página, redirecionando se não estiver logado
require_once __DIR__ . '/core/bootstrap.php';
require_once __DIR__ . '/core/header.php';

// Dados dos sistemas (você pode carregar isso de um banco de dados no futuro)
$systems = [
    [
        'name' => 'Versalles RPG: Edição Fundadores',
        'description' => 'O sistema carro-chefe da Versalles, focado em alta fantasia medieval com elementos de intriga política e magia sombria.',
        'image' => 'versalles_rpg.png', // Nome do arquivo da imagem na pasta assets/img/systems/
        'page' => 'system_versalles.php', // Página PHP dedicada a este sistema
        'features' => [
            'Livro Básico de Regras (PDF)',
            'Fichas de Personagem Editáveis',
            'Aventura Introdutória: O Legado do Rei Louco'
        ]
    ],
    [
        'name' => 'Chronos: Viajantes do Tempo',
        'description' => 'Um sistema de ficção científica que permite aos jogadores explorar diferentes eras históricas e futuros distópicos.',
        'image' => 'chronos_viajantes.png',
        'page' => 'system_chronos.php',
        'features' => [
            'Livro de Regras do Viajante (PDF)',
            'Gerador de Linhas Temporais',
            'Aventura: O Paradoxo do Faraó'
        ]
    ],
    [
        'name' => 'Outro Sistema Incrível',
        'description' => 'Uma descrição cativante para o seu novo sistema, com detalhes que farão os jogadores quererem explorar.',
        'image' => 'outro_sistema.png',
        'page' => 'system_outro.php',
        'features' => [
            'Regras Simplificadas',
            'Mundo Aberto',
            'Campanhas Épicas'
        ]
    ]
];

?>

<main class="container">
    <section class="official-library-section">
        <h1>Biblioteca de Sistemas Oficiais</h1>
        <p>Explore aqui os sistemas de RPG oficiais desenvolvidos pela Versalles. Cada sistema oferece um universo único, regras robustas e infinitas possibilidades para suas aventuras.</p>
        
        <div class="systems-grid">
            <?php foreach ($systems as $system): ?>
                <article class="system-card">
                    <a href="<?php echo htmlspecialchars($system['page']); ?>">
                        <img src="assets/img/systems/<?php echo htmlspecialchars($system['image']); ?>" alt="Capa do Sistema <?php echo htmlspecialchars($system['name']); ?>">
                        <h2><?php echo htmlspecialchars($system['name']); ?></h2>
                    </a>
                    <p><?php echo htmlspecialchars($system['description']); ?></p>
                    <ul>
                        <?php foreach ($system['features'] as $feature): ?>
                            <li><?php echo htmlspecialchars($feature); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="<?php echo htmlspecialchars($system['page']); ?>" class="button">Ver Detalhes</a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/core/footer.php';
?>
