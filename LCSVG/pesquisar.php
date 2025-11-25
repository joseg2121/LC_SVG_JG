<?php
session_start();
include('includes/conexao.php');
include('includes/empresa_utils.php');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesquisar Empresas e Viagens - Portal de Viagens</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include('includes/header.php'); ?>

<main>
    <section class="welcome-section">
        <h2>Pesquisar Empresas e Viagens</h2>
        <p>Encontre a empresa e destino perfeito com filtros avançados</p>
    </section>

    <!-- Filtros de Pesquisa -->
    <section class="companies-section">
        <h3>Filtros de Busca</h3>
        
        <form method="GET" action="pesquisar.php" class="search-form">
            <div class="filter-grid">
                <!-- Campo: Empresa -->
                <div class="filter-group">
                    <label for="empresa">Empresa:</label>
                    <select name="empresa" id="empresa">
                        <option value="">-- Todas as empresas --</option>
                        <?php
                        $result = $con->query("SELECT id, nome FROM empresas ORDER BY nome ASC");
                        if($result && $result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                $selected = (isset($_GET['empresa']) && $_GET['empresa'] == $row['id']) ? 'selected' : '';
                                echo "<option value='" . $row['id'] . "' $selected>" . htmlspecialchars($row['nome']) . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>

                <!-- Campo: Destino -->
                <div class="filter-group">
                    <label for="destino">Destino:</label>
                    <input type="text" name="destino" id="destino" placeholder="Ex: Rio de Janeiro" 
                           value="<?php echo isset($_GET['destino']) ? htmlspecialchars($_GET['destino']) : ''; ?>">
                </div>

                <!-- Campo: Preço Mínimo -->
                <div class="filter-group">
                    <label for="preco_min">Preço Mínimo (R$):</label>
                    <input type="number" name="preco_min" id="preco_min" placeholder="0.00" step="0.01"
                           value="<?php echo isset($_GET['preco_min']) ? htmlspecialchars($_GET['preco_min']) : ''; ?>">
                </div>

                <!-- Campo: Preço Máximo -->
                <div class="filter-group">
                    <label for="preco_max">Preço Máximo (R$):</label>
                    <input type="number" name="preco_max" id="preco_max" placeholder="9999.99" step="0.01"
                           value="<?php echo isset($_GET['preco_max']) ? htmlspecialchars($_GET['preco_max']) : ''; ?>">
                </div>

                <!-- Campo: Ordenar Por -->
                <div class="filter-group">
                    <label for="ordem">Ordenar por:</label>
                    <select name="ordem" id="ordem">
                        <option value="clientes" <?php echo (isset($_GET['ordem']) && $_GET['ordem'] == 'clientes') ? 'selected' : ''; ?>>
                            Clientes (decrescente)
                        </option>
                        <option value="preco_asc" <?php echo (isset($_GET['ordem']) && $_GET['ordem'] == 'preco_asc') ? 'selected' : ''; ?>>
                            Preço (crescente)
                        </option>
                        <option value="preco_desc" <?php echo (isset($_GET['ordem']) && $_GET['ordem'] == 'preco_desc') ? 'selected' : ''; ?>>
                            Preço (decrescente)
                        </option>
                        <option value="nome" <?php echo (isset($_GET['ordem']) && $_GET['ordem'] == 'nome') ? 'selected' : ''; ?>>
                            Nome (A-Z)
                        </option>
                    </select>
                </div>

                <!-- Botão Limpar -->
                <div class="filter-group">
                    <label>&nbsp;</label>
                    <a href="pesquisar.php" class="btn-reset">Limpar Filtros</a>
                </div>
            </div>

            <button type="submit" class="btn-search">Pesquisar</button>
        </form>
    </section>

    <!-- Resultados da Pesquisa -->
    <section class="prices-section">
    <h3>Resultados da Pesquisa</h3>

        <?php
        // Construir query dinamicamente
        $query = "SELECT * FROM empresas WHERE 1=1";
        $params = array();
        $types = "";

        // Filtro: Empresa
        if(isset($_GET['empresa']) && !empty($_GET['empresa'])) {
            $empresa_id = intval($_GET['empresa']);
            $query .= " AND id = ?";
            $params[] = $empresa_id;
            $types .= "i";
        }

        // Filtro: Destino
        if(isset($_GET['destino']) && !empty($_GET['destino'])) {
            $destino = $con->real_escape_string($_GET['destino']);
            $query .= " AND cidade LIKE ?";
            $params[] = "%$destino%";
            $types .= "s";
        }

        // Filtro: Preço Mínimo
        if(isset($_GET['preco_min']) && $_GET['preco_min'] !== '') {
            $preco_min = floatval($_GET['preco_min']);
            $query .= " AND preco_base >= ?";
            $params[] = $preco_min;
            $types .= "d";
        }

        // Filtro: Preço Máximo
        if(isset($_GET['preco_max']) && $_GET['preco_max'] !== '') {
            $preco_max = floatval($_GET['preco_max']);
            $query .= " AND preco_base <= ?";
            $params[] = $preco_max;
            $types .= "d";
        }

        // Ordenação
        $ordem = isset($_GET['ordem']) ? $_GET['ordem'] : 'clientes';
        switch($ordem) {
            case 'preco_asc':
                $query .= " ORDER BY preco_base ASC";
                break;
            case 'preco_desc':
                $query .= " ORDER BY preco_base DESC";
                break;
            case 'nome':
                $query .= " ORDER BY nome ASC";
                break;
            case 'clientes':
            default:
                $query .= " ORDER BY clientes DESC";
                break;
        }

        // Executar query com prepared statement
        $stmt = $con->prepare($query);
        
        if(!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        // Exibir resultados
        if($result && $result->num_rows > 0) {
            $total_results = $result->num_rows;
            echo "<p style='color: #666; margin-bottom: 20px;'><strong>$total_results</strong> empresa(s) encontrada(s)</p>";
            
            // Exibir em cards (grid)
            echo "<div class='companies-grid'>";
            
            $rank = 1;
                while($row = $result->fetch_assoc()) {
                echo "<div class='company-card'>";
                echo "<div class='badge'>#" . $rank . " Resultado</div>";
                echo "<h4>" . htmlspecialchars($row['nome']) . "</h4>";
                echo "<p style='color: #999; margin-bottom: 10px;'>" . htmlspecialchars($row['cidade']) . "</p>";
                echo "<div class='customers'>" . number_format($row['clientes']) . " clientes</div>";
                echo "<div class='price'>R$ " . number_format($row['preco_base'], 2, ',', '.') . "</div>";
                
                if(!empty($row['descricao'])) {
                    echo "<p>" . htmlspecialchars(substr($row['descricao'], 0, 100)) . "...</p>";
                }
                
                echo "<p><a class='btn' href='redirect_company.php?id=" . intval($row['id']) . "' target='_blank' rel='noopener'>Visitar Site Oficial</a></p>";
                echo "</div>";
                $rank++;
            }
            
            echo "</div>";
        } else {
            echo "<div style='background: #fff3cd; color: #856404; padding: 20px; border-radius: 8px; border-left: 4px solid #ffc107;'>";
            echo "Nenhuma empresa encontrada com os filtros selecionados.";
            echo "</div>";
        }
        ?>
    </section>

    <!-- Dicas de Pesquisa -->
    <section class="companies-section">
        <h3>Dicas de Pesquisa</h3>
        <ul style="color: #666; line-height: 1.8;">
            <li><strong>Busca por Destino:</strong> Digite parcialmente o nome da cidade (ex: "Rio" encontra "Rio de Janeiro")</li>
            <li><strong>Filtro de Preço:</strong> Use apenas preço mínimo, máximo ou ambos para refinar sua busca</li>
            <li><strong>Ordenação:</strong> Mude a ordenação para ver as empresas por clientes, preço ou nome</li>
            <li><strong>Múltiplos Filtros:</strong> Combine empresa + destino + preço para busca mais precisa</li>
            <li><strong>Limpar Filtros:</strong> Clique em "Limpar Filtros" para resetar todos os campos</li>
        </ul>
    </section>

</main>

<footer>
    <p>&copy; 2025 Portal Premium de Viagens - Busca avançada de empresas e destinos</p>
</footer>

</body>
</html>

