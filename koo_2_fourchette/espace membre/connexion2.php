<?php

$connexion = mysqli_connect (localhost, LOGIN, MDP); 
var_dump($connexion); die();
if (!$connexion) {echo "LA CONNEXION AU SERVEUR MYSQL A ECHOUE\n"; exit}
mysqli_select_db ($connexion, BDD); print"Connexion BDD réussie puis"; echo "<br/>";

