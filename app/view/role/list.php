
<button><a href="?action=addRole">Ajouter</a></button>
<table>
    <tr>
        <td>Id</td>
        <td>Libelle</td>
        
        <td>Options</td>
    </tr>
    <?php while($u = mysqli_fetch_assoc($result) ) { ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= $u['libelle'] ?></td>
            
            <td>
                <button><a href="?action=deleteRole&&id=<?= $u['id'] ?>">Supprimer</a></button>
                <button><a href="?action=editRole&&id=<?= $u['id']?>">Modifier</a></button>
            </td>
        </tr>
    <?php }?>
    

</table>