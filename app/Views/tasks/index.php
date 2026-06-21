<section class="card">
    <div class="toolbar">
        <div>
            <h1>Dashboard</h1>
            <p class="muted">Suas tarefas cadastradas.</p>
        </div>

        <a class="button" href="<?= $base ?>/tarefas/criar">
            Adicionar tarefa
        </a>
    </div>

    <?php if ($tasks === []): ?>
        <p>Nenhuma tarefa cadastrada.</p>
    <?php endif; ?>

    <?php foreach ($tasks as $task): ?>
        <?php $isCompleted = $task->status === 'concluida'; ?>

        <article class="task">
            <div>
                <h3>
                    <?= escape($task->title) ?>
                    <span class="status <?= $isCompleted ? 'done' : '' ?>">
                        <?= $isCompleted ? 'Concluída' : 'Pendente' ?>
                    </span>
                </h3>

                <p class="muted">
                    <?= nl2br(escape($task->description)) ?>
                </p>
            </div>

            <div class="task-actions">
                <a class="button" href="<?= $base ?>/tarefas/editar?id=<?= $task->id ?>">
                    Editar
                </a>

                <form
                    method="post"
                    action="<?= $base ?>/tarefas/excluir"
                    onsubmit="return confirm('Excluir esta tarefa?')"
                >
                    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                    <input type="hidden" name="id" value="<?= $task->id ?>">
                    <button type="submit" class="danger">Excluir</button>
                </form>
            </div>
        </article>
    <?php endforeach; ?>
</section>
