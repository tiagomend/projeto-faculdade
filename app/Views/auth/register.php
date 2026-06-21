<section class="card auth">
    <h1>Criar conta</h1>

    <form method="post">
        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">

        <label for="name">Nome</label>
        <input id="name" name="name" maxlength="100" required>

        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" required>

        <label for="password">Senha</label>
        <input id="password" name="password" type="password" minlength="6" required>

        <p>
            <button type="submit">Cadastrar</button>
        </p>
    </form>

    <p>
        Já possui conta?
        <a href="<?= $base ?>/login">Entrar</a>
    </p>
</section>
