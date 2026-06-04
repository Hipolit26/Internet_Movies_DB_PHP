<?php require "../functions/sessiontimeout.php";
$duree = $timeoutduration;
$remaining = timeout($duree);
?>

<header>
    <div id="cinoche">
        <a href="Index.php" id="acceuil">
            <img src="../image_html/logo.png" alt="logo du site">
        </a>
        <h1>Filmérama</h1>
    </div>

    <div id="barre">
        <a href="search.php" id="loupe">
            <img src="../image_html/rechercher.png" alt="loupe">
        </a>
        <a href="cart.php" id="panier">
            <img src="../image_html/panier.png" alt="panier">
        </a>
        <a href="profil.php" id="profil">
            <img src="../image_html/profil_logo.png" alt="profil">
        </a>
    </div>
</header>

<style>
html, body {
    margin: 0;
    padding: 0;
}

header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.2em 2em;
    background-color: #7991d3;
}

#cinoche {
    display: flex;
    align-items: center;
    gap: 1em;
}

#acceuil {
    display: flex;
    align-items: center;
}

#acceuil img {
    height: 12vh;
    max-height: 90px;
    width: auto;
    display: block;
}

#cinoche h1 {
    margin: 0;
}
#barre {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
#loupe {
    display: flex;
    align-items: center;
    margin: 0em 2em 0em 0em;
}

#loupe img {
    height: 25vh;
    max-height: 50px;
    width: auto;
    display: block;
}

#panier {
    display: flex;
    align-items: center;
    margin: 0em 2em 0em 0em;
}

#panier img {
    height: 25vh;
    max-height: 50px;
    width: auto;
    display: block;
}

#profil {
    display: flex;
    align-items: center;
}

#profil img {
    height: 25vh;
    max-height: 50px;
    width: auto;
    display: block;
}

.page-login #loupe {
    display: none;
}

.page-login #profil {
    display: none;
}
.page-login #panier {
    display: none;
}
.page-login #acceuil {
    display: none;
}
.page-profil #profil {
    display: none;
}
.page-search #loupe {
    display: none;
}
.page-register #loupe{
    display: none;
}
.page-register #profil {
    display: none;
}
.page-cart #panier {
    display: none;
}
.page-register #panier {
    display: none;
}

</style>

<script>
let timeleft = <?= (int)$remaining ?> * 1000;

if (timeleft > 0) {
    setTimeout(function(){
        window.location.href = "login.php?reason=timeout";
    }, timeleft);
}
</script>