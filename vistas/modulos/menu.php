
<style>

/* Sidebar izquierdo */
.left-header {
    width: 230px;
    position: fixed;
    top: 0;
    left: 0;
    height: 100%;
    background: #1A252F;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding-top: 15px;
    z-index: 999;
}

.left-header img {
    width: 120px;
    margin-bottom: 20px;
}

/* Ajuste del contenido */
.content-wrapper,
.content,
.content-header,
.main-header {
    margin-left: 230px !important;
}

.content-wrapper {
    padding-top: 100px !important;
}

/* Navbar superior */
.top-menu {
    margin-left: 230px;
    position: fixed;
    top: 0;
    width: calc(100% - 230px);
    background: rgb(17,129,240);
    padding: 12px 20px;
    z-index: 998;

    display: flex;
    align-items: center;
    justify-content: space-between; /* 👈 separa menú y botón cerrar sesión */
}

/* Lista menú izquierda */
.top-menu ul {
    list-style: none;
    display: flex;
    gap: 25px;
    padding: 0;
    margin: 0;
}

/* Enlaces del menú */
.top-menu a {
    color: white;
    font-weight: bold;
    font-size: 15px;
}

/* 🔥 Botón Cerrar Sesión a la derecha */
.logout-btn {
    background: red;
    color: white !important;
    padding: 8px 14px;
    border-radius: 6px;
    font-weight: bold;
    text-decoration: none;
    border: 1px solid #a80000;
}
</style>

<nav class="top-menu">

    <!-- Menú izquierdo -->
    <ul>
        <?php
        if($_SESSION["perfil"] == "Administrador"){
            echo '
            <li><a href="inicio">INICIO</a></li>
            <li><a href="usuarios">USUARIOS</a></li>';
        }

        if($_SESSION["perfil"] == "Administrador" || $_SESSION["perfil"] == "Especial"){
            echo '
            <li><a href="categorias">CATEGORIAS</a></li>
            <li><a href="productos">PRODUCTOS</a></li>';
        }

        if($_SESSION["perfil"] == "Administrador" || $_SESSION["perfil"] == "Vendedor"){
            echo '
            <li><a href="clientes">CLIENTES</a></li>
            <li><a href="ventas">VENTAS</a></li>
            <li><a href="crear-venta">CREAR VENTA</a></li>';

            if($_SESSION["perfil"] == "Administrador"){
                echo '<li><a href="reportes">REPORTES</a></li>';
            }
        }
        ?>
    </ul>

    <!-- Botón Cerrar Sesión a la derecha -->
    <a href="cerrar-sesion" class="logout-btn">CERRAR SESIÓN</a>

</nav>
