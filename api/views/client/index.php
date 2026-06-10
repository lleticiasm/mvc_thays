<main>
  <div class="container">
    <div class="row">
      <div class="col-8 offset-2" style="margin-top:100px">
        <h2>Clientes</h2>
        <a href="<?= BASE_URL ?>/client/create" class="btn btn-primary mb-3">Criar Cliente</a>
        <table class="table">
          <thead>
            <tr>
              <th scope="col">ID</th>
              <th scope="col">Nome</th>
              <th scope="col">Email</th>
              <th scope="col">CPF</th>
              <th colspan="2">Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($data['cliente'] as $cliente) { ?>
            <tr>
              <td><?= $cliente['id'] ?></td>
              <td><?= $cliente['nome'] ?></td>
              <td><?= $cliente['email'] ?></td>
              <td><?= $cliente['cpf'] ?></td>
              <td>
                <a href="<?= BASE_URL ?>/client/edit/<?= $cliente['id'] ?>">Editar</a>
              </td>
              <td>
                <a href="<?= BASE_URL ?>/client/delete/<?= $cliente['id'] ?>">Excluir</a>
              </td>
            </tr>
            <?php }?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>
