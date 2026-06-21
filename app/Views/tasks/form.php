<?php

$isEditing = $task !== null;
$formAction = $isEditing ? '/tarefas/atualizar' : '/tarefas';
?>
<section class="card">
    <h1><?= $isEditing ? 'Editar' : 'Adicionar' ?> tarefa</h1>

    <form method="post" action="<?= $base . $formAction ?>">
        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">

        <?php if ($isEditing): ?>
            <input type="hidden" name="id" value="<?= $task->id ?>">
        <?php endif; ?>

        <label for="title">Título</label>
        <input
            id="title"
            name="title"
            maxlength="150"
            value="<?= escape($task?->title ?? '') ?>"
            required
        >

        <label for="description">Descrição</label>
        <textarea id="description" name="description"><?= escape($task?->description ?? '') ?></textarea>

        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="pendente">Pendente</option>
            <option value="concluida" <?= $task?->status === 'concluida' ? 'selected' : '' ?>>
                Concluída
            </option>
        </select>

        <p>
            <button type="submit">Salvar</button>
            <a href="<?= $base ?>/">Cancelar</a>
        </p>
    </form>
</section>
