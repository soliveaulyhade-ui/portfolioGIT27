<?php
include ("connect.php") ;


if (isset($_POST['connexion']) && $_POST['connexion'] == 'Connexion') {
if ((isset($_POST['login']) && !empty($_POST[login])) && (isset($_POST['pwd']) && !empty($_POST['pwd']))) {

$connexion = mysqli_connect (SERVEUR, LOGIN, MDP);
if (!$connexion) {echo "LA CONNEXION AU SERVEUR MYSQL A ECHOUE\n"; exit}
mysqli_select_db ($connexion, BDD); print"Connexion BDD réussie puis"; echo "<br/>";


$sql = 'SELECT count (*) From membres Where id="'.mysqli_espace_string($connexion,$_POST['login']).'"
AND md5="'.mysqli_espace_string($connexion,md5($_POST['pwd'])).'"';
$req = mysqli_query($connexion,$sql) or die('Erreur SQL !<br />'.mysqli_error($connexion));
$data = mysqli_fetch_array($req);
mysqli_free_result($req);mysqli_close($connexion);


if($data[0] == 1){
session_start();
$_SESSION['login'] = $_POST['login'];
header('Location: espace-membre.php');
exit();}

elseif ($data[0] == 0) {
$erreur = 'Login ou mot de passe non reconne !';echo $erreur;
echo"<br/><a href=\"accueil.php\">Accueil</a>";exit();}

else {
$erreur = 'Plusieurs membres ont <br/>les memes login et mot de passe !';echo $erreur;
echo"<br/><a href=\"accueil.php\"Accueil</a>";exit()}}


else {
$erreur = 'Erreur de saisie ! <br/> Au moins un des champs est vide !'; echo $erreur;
echo"<br/><a href=\"accueil.php\">Accueil<a/>";exit();}}

?>