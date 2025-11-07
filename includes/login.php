<?php
    if (isset($_SESSION['logado']) && $_SESSION['logado'] === true && isset($_SESSION['usuario'])) {
        echo '<span class="nav-link text-light">Olá, ' . htmlspecialchars($_SESSION['usuario']) . '</span>';
    } else {
        echo '<a class="nav-link text-danger" href="index.php">Olá, visitante</a>';
    }
?>