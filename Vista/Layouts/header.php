<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Bloqueo de seguridad: Si no está logueado, va para afuera
if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
    header("Location: ../Vista/Login.php");
    exit();
}

// Anti-Flechas: Obliga al navegador a pedir la página real al servidor
header("Cache-Control: no-cache, no-store, must-revalidate"); 
header("Pragma: no-cache");                                   
header("Expires: 0");                                         
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Aristiguieta Badaracco</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
<style>
/* Definimos la animación de entrada */
@keyframes efectoEntrada {
    from {
        opacity: 0;
        transform: translateY(20px); /* Empieza 20 píxeles más abajo */
    }
    to {
        opacity: 1;
        transform: translateY(0);    /* Termina en su posición original */
    }
}

/* Creamos la clase que aplicará el efecto */
.animacion-entrada {
    animation: efectoEntrada 0.8s ease-out forwards;
}

/* Opcional: Un pequeño retraso para la barra lateral para que jueguen juntos */
.animacion-sidebar {
    animation: efectoEntrada 0.5s ease-out forwards;
}
</style>

    <style>

      /* Asegurar que el cuerpo de la página controle el scroll de forma limpia */
body {
    overflow-x: hidden;
    background-color: #ffffff; /* Ese gris claro profesional que ya usas */
}

/* Si tu contenedor tiene clases como 'overflow-auto' o 'overflow-scroll', elimínalas */
main, .content-wrapper {
    height: auto !important; /* Permite que crezca según el contenido */
    overflow: visible !important; /* Elimina la barra de scroll interna */
}

/* Si usas tarjetas (cards), dales un respiro para que no se peguen abajo */
.card {
    margin-bottom: 2rem;
    border: none;
}

        :root { 
            --rojo: #d32f2f; 
            --negro: #1a1a1a; 
            --ancho: 280px; 
            --blanco-fondo: #ffffff;
        }

        body { background-color: var(--blanco-fondo); font-family: 'Segoe UI', sans-serif; margin: 0; overflow-x: hidden; }

        /* Estructura de empuje */
        #wrapper { display: flex; width: 100%; align-items: stretch; transition: all 0.3s; }
        
        #sidebarMenu { 
            min-width: var(--ancho); 
            max-width: var(--ancho); 
            min-height: 92vh; 
            background: var(--negro); 
            color: white; 
            transition: all 0.3s; 
            z-index: 1000;
        }

        #sidebarMenu.active { margin-left: calc(-1 * var(--ancho)); }

        #content { width: 100%; padding: 20px; transition: all 0.3s; }

        /* Estilos visuales */
        .navbar-institucional { background-color: var(--negro); border-bottom: 3px solid var(--rojo); }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-top: 4px solid var(--rojo); }
    </style>
</head>
<body>

<script>
window.addEventListener('pageshow', function(event) {
    if (event.persisted || (typeof window.performance != "undefined" && window.performance.navigation.type === 2)) {
        window.location.href = '../Vista/Login.php';
    }
});
</script>

  <nav class="navbar navbar-dark navbar-institucional">
    <div class="container-fluid">
      <button class="navbar-toggler" type="button" id="sidebarCollapse">
        <span class="navbar-toggler-icon"></span>
      </button>
      <a class="navbar-brand ms-2" href="../Controlador/MenuControlador.php">Sistema Escolar</a>
    </div>
  </nav>
  <div id="wrapper">
</body>