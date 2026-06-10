<h1>Editar Cliente</h1>

<form method="POST">

    <div>
        <label>Nome:</label>
        <input
            type="text"
            name="nome"
            value="<?= $cliente["nome"] ?>"
            required
        >
    </div>

    <div>
        <label>Email:</label>
        <input
            type="email"
            name="email"
            value="<?= $cliente["email"] ?>"
            required
        >
    </div>

    <div>
        <label>CPF:</label>
        <input
            type="text"
            name="cpf"
            value="<?= $cliente["cpf"] ?>"
            required
        >
    </div>

    <button type="submit">
        Salvar
    </button>

</form>
