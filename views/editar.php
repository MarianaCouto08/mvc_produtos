<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Produto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="views/css/style.css">
</head>
<body>

<nav class="navbar navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">🛒 Gerenciador de Produtos</a>
  </div>
</nav>

<div class="container mt-5">
    <div class="card shadow-sm p-4">
        <h3 class="text-warning mb-4">✏️ Editar Produto</h3>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nome</label>
                <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($produto['nome']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Preço (R$)</label>
                <input type="number" step="0.01" name="preco" class="form-control" value="<?= htmlspecialchars($produto['preco']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Categoria</label>
                <input type="text" name="categoria" class="form-control" value="<?= htmlspecialchars($produto['categoria']) ?>" required>
            </div>

            <button type="submit" class="btn btn-warning w-100">Salvar Alterações</button>
        </form>
        <div class="mt-3">
            <a href="index.php" class="btn btn-outline-secondary w-100">⬅ Voltar</a>
        </div>
    </div>
</div>

</body>
</html>
