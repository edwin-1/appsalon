<h1 class="nombre-pagina">Olvide Password</h1>
<p class="descripcion-pagina">Olvidaste tu constraseña, lo puedes recuperar</p>

<?php
    require_once __DIR__ . '/../templates/alertas.php'
?>

<form action="/olvide" method="POST" class="formulario">
    <div class="campo">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Tu Email">
    </div>

    <input type="submit" class="boton" value="Enviar Instrucciones">
</form>

<div class="acciones">
    <a href="/crear-cuenta">¿Aun no tienes cuenta? Crea una</a>
    <a href="/">¿Ya tienes cuenta? Inicia Sesion</a>
</div>