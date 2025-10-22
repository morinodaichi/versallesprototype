<?php
// ==========================================================================
// VERSALLES RPG - A BANCADA DO ARTESÃO (Upload para Oficina) (v2)
// ==========================================================================

// --- 1. BOOTSTRAP E CONFIGURAÇÃO DA PÁGINA ---
$pageTitle = 'Publicar na Oficina';
require_once 'core/header.php'; // Carrega o header, que executa o auth_guard

// --- 2. LÓGICA DE DADOS (PLACEHOLDER) ---
// No futuro, podemos carregar dados de um item existente se for uma edição.
// Ex: if (isset($_GET['edit_id'])) { /* carregar dados */ }

?>

<div class="upload-container">
    <header class="page-header">
        <h1 class="page-title">Forjar uma Criação</h1>
        <p class="page-subtitle">Compartilhe sua visão com o universo de Versalles.</p>
    </header>

    <form id="workshop-upload-form" class="upload-form-grid" enctype="multipart/form-data">
        
        <div class="upload-widget">
            <div class="widget-header"><h2>Arquivos da Criação</h2></div>
            <div class="widget-body">
                
                <div class="form-group upload-group">
                    <label>Imagem de Capa (Preview)</label>
                    <p class="upload-instructions">A primeira impressão da sua obra. Recomendado: 16:9, máx 5MB.</p>
                    <div id="image-preview-container" class="upload-preview-box">
                        <img id="image-preview-element" src="#" alt="Preview da Imagem" style="display: none;">
                        <span class="preview-placeholder-text">Clique para selecionar</span>
                    </div>
                    <input type="file" id="preview-image-input" name="preview_image" class="file-input" accept="image/*" required>
                </div>

                <div class="form-group upload-group">
                    <label>Arquivo Principal (.zip, .pdf)</label>
                    <p class="upload-instructions">O conteúdo da sua criação. Empacote tudo em um único arquivo.</p>
                    <input type="file" id="item-file-input" name="item_file" class="file-input" required>
                    <label for="item-file-input" class="file-input-label">Selecionar Arquivo</label>
                    <span id="file-info" class="file-info-text">Nenhum arquivo selecionado</span>
                </div>

            </div>
        </div>

        <div class="upload-widget">
            <div class="widget-header"><h2>Detalhes da Criação</h2></div>
            <div class="widget-body">

                <div class="form-group">
                    <input type="text" id="title" name="title" required>
                    <label for="title">Título da Criação</label>
                </div>
                
                <div class="form-group">
                    <textarea id="description" name="description" rows="10" placeholder=" " required></textarea>
                    <label for="description">Descrição Detalhada</label>
                </div>

                <div class="select-group">
                    <select id="system" name="system" required>
                        <option value="" disabled selected>Selecione o Sistema</option>
                        <option value="Versalles">Versalles</option>
                        <option value="D&D 5e">D&D 5e</option>
                        <option value="Chamado de Cthulhu">Chamado de Cthulhu</option>
                        <option value="Outro">Outro</option>
                    </select>
                </div>

                <div class="select-group">
                    <select id="type" name="type" required>
                        <option value="" disabled selected>Selecione o Tipo de Conteúdo</option>
                        <option value="Aventura">Aventura</option>
                        <option value="Bestiário">Bestiário</option>
                        <option value="Mapas">Mapas</option>
                        <option value="Tokens">Tokens</option>
                        <option value="Sistema">Sistema de Regras</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="upload-save-bar">
            <button type="submit" class="submit-button">Publicar na Oficina</button>
        </div>
        
    </form>
</div>

<?php
// --- 4. INCLUIR O FOOTER ---
// O footer carregará o 'workshop-upload.js' automaticamente.
require_once 'core/footer.php';
?>