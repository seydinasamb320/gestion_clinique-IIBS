
<button><a href="?action=addUser">Ajouter</a></button>
<table>
    <tr>
        <td>Id</td>
        <td>Nom</td>
        <td>Prenom</td>
        <td>Telephone</td>
        <td>Email</td>
        <td>Role</td>
        <td>Options</td>
    </tr>
    <?php while($u = mysqli_fetch_assoc($result) ) { ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= $u['nom'] ?></td>
            <td><?= $u['prenom'] ?></td>
            <td><?= $u['tel'] ?></td>
            <td><?= $u['email'] ?></td>
             <td><?= $u['libelle'] ?></td>
            <td>
                <button><a href="?action=deleteUser&&id=<?= $u['id'] ?>">Supprimer</a></button>
                <button><a href="?action=editUser&&id=<?= $u['id']?>">Modifier</a></button>
            </td>
        </tr>
    <?php }?>
    

</table>