<section class="card auth">
    <h1>Entrar</h1>
    <p class="muted">Acesse sua lista pessoal de tarefas.</p>

    <form method="post">
        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">

        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" required>

        <label for="password">Senha</label>
        <input id="password" name="password" type="password" required>

        <p>
            <button type="submit">Entrar</button>
        </p>
    </form>

    <p>
        Não possui conta?
        <a href="<?= $base ?>/cadastro">Cadastre-se</a>
    </p>
</section>
