<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
</head>
<body>
    <div >

</div>



<style>
.damier {
    display: flex;
    width: 500;
    background-color: black;
}

.noir {
    background-color: black;
}

.blanc {
    background-color: white;
}

</style>

<?php
$blanc = 0;
$noir = 1;
$colonne = 9;
$ligne = 9;
for ($ligne=9; $ligne < 9; $ligne++) { 
    # code...
}

for ($colonne=9; $colonne < ; $colonne++) { 
    if (($ligne+$colonne) % 2 == 0) {
       echo $black;
    } else {
        echo $blanc;
    }

}



?>

</body>
</html>