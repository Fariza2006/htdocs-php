<?php

$db=mysqli_connect("localhost","root","123456","ferize");
if (mysqli_connect_errno()){
    echo "Baza ile elaqe yaranmadi";
    die();
}
if (isset($_GET['sil'])) {
    $id = (int)$_GET['sil'];
    mysqli_query($db, "DELETE FROM users2 WHERE id = $id");
    header("Location: php_oyren.php.php");  // Siləndən sonra səhifəni yenidən yüklə
    exit;
}

if($_POST){
    $mehsul=@$_POST['Məhsul'];
    $qiymet=@$_POST['Qiymət'];
    $tarix=@$_POST['Tarix'];
$insert=mysqli_query($db,"insert into users2 set Məhsul = '$mehsul', Qiymət='$qiymet', Tarix='$tarix'");


}else {
    echo '<center><form method="post" action="">
    Məhsulun adı: <br/>
    <input type="text" name="Məhsul"><br/>
    Qiymət: <br/>
    <input type="text" name="Qiymət"><br/>
    Tarix:<br/>
    <input type="text" name="Tarix"><br/><br/>
    <input type="submit" value="Əlavə et"> 
    </form><center/>';
}
?>

<hr>
<h3><center>Əlavə olunmuş məhsullar:</center></h3>
<ul>
<?php

$netice = mysqli_query($db, "select * from users2 order by id DESC");
while ($row = mysqli_fetch_assoc($netice)) {
    echo "<li>";
    echo "<strong>" . htmlspecialchars($row['Məhsul']) . "</strong> — ";
    echo htmlspecialchars($row['Qiymət']) . " ₼, ";
    echo "Tarix: " . htmlspecialchars($row['Tarix']) . " ";
    echo "[ <a href='?redakte={$row['id']}'> Redaktə</a> | ";
    echo "<a href='?sil={$row['id']}' onclick=\"return confirm('Silmək istədiyinizə əminsiniz?');\"> Sil</a> ]";
    echo "</li>";
}

?>
</ul>