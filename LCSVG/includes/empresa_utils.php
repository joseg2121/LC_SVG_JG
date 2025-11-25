<?php
/**
 * Funções utilitárias para gerenciamento de empresas
 */

/**
 * Busca empresas ordenadas por número de clientes
 */
function getCompaniesByCustomers($con, $limit = 10) {
    $result = $con->query("SELECT * FROM empresas ORDER BY clientes DESC LIMIT $limit");
    $companies = array();
    
    if($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $companies[] = $row;
        }
    }
    
    return $companies;
}

/**
 * Busca empresas ordenadas por preço
 */
function getCompaniesByPrice($con, $limit = 10) {
    $result = $con->query("SELECT * FROM empresas ORDER BY preco_base ASC LIMIT $limit");
    $companies = array();
    
    if($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $companies[] = $row;
        }
    }
    
    return $companies;
}

/**
 * Atualiza preço da empresa
 */
function updateCompanyPrice($con, $empresa_id, $new_price) {
    $new_price = floatval($new_price);
    $empresa_id = intval($empresa_id);
    
    $stmt = $con->prepare("UPDATE empresas SET preco_base = ? WHERE id = ?");
    $stmt->bind_param("di", $new_price, $empresa_id);
    
    return $stmt->execute();
}

/**
 * Incrementa número de clientes
 */
function addCustomer($con, $empresa_id) {
    $empresa_id = intval($empresa_id);
    $result = $con->query("UPDATE empresas SET clientes = clientes + 1 WHERE id = $empresa_id");
    return $result;
}

/**
 * Busca melhor preço para um destino
 */
function getBestPrice($con, $destination) {
    $destination = $con->real_escape_string($destination);
    $result = $con->query("SELECT * FROM empresas WHERE cidade = '$destination' ORDER BY preco_base ASC LIMIT 1");
    
    if($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

/**
 * Registra uma compra/transação
 */
function recordTransaction($con, $usuario_id, $empresa_id, $valor) {
    $usuario_id = intval($usuario_id);
    $empresa_id = intval($empresa_id);
    $valor = floatval($valor);
    
    $stmt = $con->prepare("INSERT INTO transacoes (usuario_id, empresa_id, valor, data_transacao) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iid", $usuario_id, $empresa_id, $valor);
    
    if($stmt->execute()) {
        // Incrementa clientes da empresa
        addCustomer($con, $empresa_id);
        return true;
    }
    
    return false;
}

/**
 * Busca ranking de empresas
 */
function getCompanyRanking($con, $limit = 10) {
    $query = "SELECT 
                e.*,
                COUNT(t.id) as total_vendas,
                AVG(t.valor) as preco_medio,
                ROW_NUMBER() OVER (ORDER BY e.clientes DESC) as ranking
              FROM empresas e
              LEFT JOIN transacoes t ON e.id = t.empresa_id
              GROUP BY e.id
              ORDER BY e.clientes DESC
              LIMIT $limit";
    
    $result = $con->query($query);
    $ranking = array();
    
    if($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $ranking[] = $row;
        }
    }
    
    return $ranking;
}
?>
