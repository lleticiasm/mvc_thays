<h1>Editar Categoria</h1>

<form method="POST">

  <div>
    <label>Nome:</label>
    <input
      type="text"
      name="nome"
      value="<?= $category["nome"] ?>"
    >
  </div>

  <button type="submit">
    Salvar
  </button>

</form>
