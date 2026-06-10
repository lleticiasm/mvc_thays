<h1>Editar Produto</h1>

<form method="POST">

  <div>
    <label>Nome:</label>
    <input
      type="text"
      name="nome"
      value="<?= $product["nome"] ?>"
    >
  </div>

  <div>
    <label>Descrição:</label>
    <textarea name="descricao"><?= $product["descricao"] ?></textarea>
  </div>

  <div>
    <label>Preço:</label>
    <input
      type="number"
      step="0.01"
      name="preco"
      value="<?= $product["preco"] ?>"
    >
  </div>

  <div>
    <label>Estoque:</label>
    <input
      type="number"
      name="estoque"
      value="<?= $product["estoque"] ?>"
    >
  </div>

  <div>
    <label>ID da Categoria:</label>
    <input
      type="number"
      name="categoria_id"
      value="<?= $product["categoria_id"] ?>"
    >
  </div>

  <button type="submit">
    Salvar
  </button>

</form>
