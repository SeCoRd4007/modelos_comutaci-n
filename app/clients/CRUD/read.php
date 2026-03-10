<?php
// Lectura de clientes para pintar la tabla por AJAX.
// Aquí también se agregó el enlace directo a servicios para conectar ambos módulos.
include("../config/connectdb.php");
$sql=$myPDO->prepare("select * from client");
$sql->execute();
$clientlist = $sql->fetchALL(PDO::FETCH_ASSOC);?>
<?php if (!empty($clientlist)) : ?>
        <?php foreach ($clientlist as $client) : ?>
            <tr class="align-middle">
                <td><?= $client['id'] ?></td>
                <td><?= $client['name'] ?></td>
                <td><?= $client['last_name'] ?></td>
                <td><?= $client['phone'] ?></td>
                <td><?= $client['email'] ?></td>
                <td><?= $client['address'] ?></td>
                <td>
                    <div class="acciones">
                        <button
                        type="button"
                        class="btn btn-outline-warning btn-edit"
                        data-bs-toggle="modal"
                        data-bs-target="#editModal"
                        data-id="<?= $client['id'] ?>"
                        data-name="<?= htmlspecialchars($client['name']) ?>"
                        data-last_name="<?= htmlspecialchars($client['last_name']) ?>"
                        data-phone="<?= htmlspecialchars($client['phone']) ?>"
                        data-email="<?= htmlspecialchars($client['email']) ?>"
                        data-address="<?= htmlspecialchars($client['address']) ?>"
                        ><i class="fa-solid fa-pencil"></i></button>

                        <a
                        href="../services/index.php?client_id=<?= urlencode($client['id']) ?>"
                        class="btn btn-outline-primary"
                        title="Ver servicios del cliente"
                        <?php /* Este enlace abre la tabla de servicios filtrada por el cliente actual.
                                  Así se conectó la vista de clientes con la de servicios. */ ?>
                        ><i class="fa-solid fa-screwdriver-wrench"></i></a>

                        <button
                        type="button"
                        class="btn btn-outline-danger btn-delete"
                        data-id="<?= $client['id'] ?>"
                        ><i class="fa-regular fa-trash-can"></i></button>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else : ?>
    <tr>
        <td colspan="7">No hay registros</td>
    </tr>
<?php endif; ?>
