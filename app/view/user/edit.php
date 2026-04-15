

<form  action ="?action=updateUser" method="POST">
    <input type="text" name="id" value="<?= $user['id']  ?>"  hidden><br>
    <label for="">Nom</label>
    <input type="text" name="nom" value="<?= $user['nom']  ?>"> <br>
    <label for="">Prenom</label>
    <input type="text" name="prenom" value="<?= $user['prenom']  ?>"> <br>
    <label for="">Telephone</label>
    <input type="text" name="tel" value="<?= $user['tel']  ?>"> <br>
    <label for="">Email</label>
    <input type="text" name="email" value="<?= $user['email']  ?>"> <br>
     <label for="">Role</label>
    <select name="id_role" id="">
        <?php while($r = mysqli_fetch_assoc($roles ) ) { ?>
            <option <?= ($r['id'] == $user['id_role']) ? 'selected' : ''  ?> value="<?= $r['id']?>"><?= $r['libelle']?></option>
        <?php  } ?>
    </select><br>

    <button type="submit" name="submit">Edit</button>
</form>