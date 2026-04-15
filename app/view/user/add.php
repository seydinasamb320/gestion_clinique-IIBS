

<form  action ="?action=saveUser" method="POST">
    <label for="">Nom</label>
    <input type="text" name="nom"> <br>
    <label for="">Prenom</label>
    <input type="text" name="prenom"> <br>
    <label for="">Telephone</label>
    <input type="text" name="tel"> <br>
    <label for="">Email</label>
    <input type="text" name="email"> <br>
    <label for="">Role</label>
    <select name="id_role" id="">
        <?php while($r = mysqli_fetch_assoc($roles ) ) { ?>
            <option value="<?= $r['id']?>"><?= $r['libelle']?></option>
        <?php  } ?>
    </select><br>


    <button type="submit" name="submit">Ajouter</button>
</form>