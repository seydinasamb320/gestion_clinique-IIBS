
<form  action ="#" method="POST">
    <input type="text" name="id" value="<?= $user['id']  ?>"  hidden><br>
    <label for="">Libelle</label>
    <input type="text" name="libelle" value="<?= $user['libelle']  ?>"> <br>


    <button type="submit" name="submit">Edit</button>
</form>