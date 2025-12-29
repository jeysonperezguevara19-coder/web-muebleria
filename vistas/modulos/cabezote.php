<style>
   /* Sidebar izquierdo moderno */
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

    /* 👇 Para que el usuario quede abajo */
    justify-content: space-between;
    padding-bottom: 20px;
}

/* Imágenes superiores */
.left-header img.top-logo {
    width: 120px;
    margin-bottom: 10px;
}

.left-header img.second-img {
    width: 120px;
    margin-bottom: 20px;
}

/* Imagen de usuario */
.left-header .user-photo {
    width: 90px;
    border-radius: 50%;
    border: 3px solid #1ABC9C;
}

.left-header .user-photo-default {
    width: 90px;
    border-radius: 50%;
    border: 3px solid #E74C3C;
}

/* Nombre del usuario */
.left-header .user-name {
    color: white;
    margin-top: 10px;
    text-align: center;
}

/* Ajuste del contenido general */
.content-wrapper {
    margin-left: 230px !important;
    padding-top: 80px !important;
}

/* Navbar superior */
.top-menu {
    margin-left: 230px;
    position: fixed;
    top: 0;
    width: calc(100% - 230px);
    background: rgb(17,129,240);
    padding: 10px;
    z-index: 998;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.top-menu ul {
    list-style: none;
    display: flex;
    gap: 25px;
    margin: 0;
    padding: 0;
}

.top-menu ul li a {
    color: #fff;
    font-size: 15px;
    font-weight: bold;
}
.left-header img.second-img {
    width: 160px;        /* más ancha */
    height: 500px;       /* más larga */
    object-fit: cover;   /* evita deformación */
    border-radius: 6px;  /* opcional */
    margin-bottom: 20px;
}

</style>


<!-- ====================
    HEADER IZQUIERDO
===================== -->
<div class="left-header">

    <!-- Parte superior (logo + imagen extra) -->
    <div style="display:flex; flex-direction:column; align-items:center;">
        <!-- Logo principal -->
        <img src="vistas/img/plantilla/logosinfondo.png" class="top-logo">

        <!-- Nueva imagen estante -->
        <img src="vistas/img/plantilla/estante.jpg" class="second-img">
    </div>

    <!-- Parte inferior: foto + nombre -->
    <div style="display:flex; flex-direction:column; align-items:center; margin-bottom:10px;">
        <!-- Foto usuario -->
        <?php
            if ($_SESSION["foto"] != "") {
                echo '<img src="'.$_SESSION["foto"].'" class="user-photo">';
            } else {
                echo '<img src="vistas/img/usuarios/default/anonymous.png" class="user-photo-default">';
            }
        ?>

        <!-- Nombre del usuario -->
        <p class="user-name">
            <?php echo $_SESSION["nombre"]; ?>
        </p>
    </div>

</div>

