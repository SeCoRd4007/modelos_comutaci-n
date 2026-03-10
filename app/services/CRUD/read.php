<?php
// Lee todos los servicios desde la tabla services.
// Se dejó separado del frontend para mantener la misma estructura CRUD usada en clientes.
include("../../clients/config/connectdb.php");
$sql = $myPDO->prepare("SELECT * FROM services ORDER BY id_service ASC");
$sql->execute();
$servicelist = $sql->fetchAll(PDO::FETCH_ASSOC);
?>
<?php if (!empty($servicelist)) : ?>
    <?php foreach ($servicelist as $service) : ?>
        <tr class="align-middle" data-id-client="<?= $service['id_client'] ?>">
            <?php /* data-id-client se agregó para que el frontend pueda filtrar servicios
                      por cliente sin hacer otra consulta al servidor. */ ?>
            <td><?= $service['id_service'] ?></td>
            <td><?= $service['id_client'] ?></td>
            <td><?= htmlspecialchars($service['name']) ?></td>
            <td><?= htmlspecialchars($service['description']) ?></td>
            <td>
                <div class="acciones">
                    <button
                        type="button"
                        class="btn btn-outline-warning btn-edit-service"
                        data-bs-toggle="modal"
                        data-bs-target="#editServiceModal"
                        data-id_service="<?= $service['id_service'] ?>"
                        data-id_client="<?= $service['id_client'] ?>"
                        data-name="<?= htmlspecialchars($service['name']) ?>"
                        data-description="<?= htmlspecialchars($service['description']) ?>"
                    ><i class="fa-solid fa-pencil"></i></button>

                    <button
                        type="button"
                        class="btn btn-outline-danger btn-delete-service"
                        data-id_service="<?= $service['id_service'] ?>"
                    ><i class="fa-regular fa-trash-can"></i></button>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else : ?>
    <tr>
        <td colspan="5">No hay registros</td>
    </tr>
<?php endif; ?>
