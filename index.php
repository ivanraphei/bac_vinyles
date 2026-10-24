<?php
// Ci dessous, je déclare la session ouverte
session_start();

// Les chemins vers mes "tables"
const FICHIER_VINYLES = __DIR__ . "/data/vinyles.php";
const FICHIER_UTILISATEURS = __DIR__ . "/data/utilisateurs.php";

// J'importe le fichier AltoRouter.php
require __DIR__ . "/AltoRouter.php";

$router = new AltoRouter();

$router->map('GET', '/', 'accueil');

// Mission 1 : Les Routes et les Pages
// Ajout des routes manquantes pour les pages du site:

$router->map('GET', '/catalogue', 'catalogue');
$router->map('GET', '/vinyle/[i:id]', 'vinyle');
$router->map('GET', '/connexion', 'connexion');
$router->map('GET', '/inscription', 'inscription');
$router->map('GET', '/panier', 'panier');
$router->map('GET', '/admin', 'admin');
/*
$router->map('GET', '/deconnexion', 'deconnexion');
$router->map('GET', '/admin/vinyle', 'admin_vinyle');
$router->map('GET', '/admin/utilisateur', 'admin_utilisateur');
*/

$match = $router->match();
if ($match !== false && is_callable($match['target'])) {
    call_user_func_array($match['target'], $match['params']);
} else {
    http_response_code(404);
    erreur();
}

// =====================================================================
//  PAGES
// =====================================================================

function accueil() {
    // Mission 2 : Accueil dynamique
    $vinyles = require_once(FICHIER_VINYLES);
    // Ici j'imagine que FICHIER_VINYLES est un fichier PHP qui retourne toutes information contenues dans: /data/vinyles.php
    // Calcul du stock total de tous les vinyles
    $totalStock = 0;
    foreach ($vinyles as $vinyle) {
        $totalStock += $vinyle['stock'];
    }

    require_once(__DIR__ . "/views/accueil.php");
}

function erreur() {
    require_once(__DIR__ . "/views/404.php");
}

// TODO : les autres fonctions (une par route)

// Mission 1 : Les Routes et les Pages
// Ajout des fonctions manquantes pour les pages du site:

function catalogue() {
    $vinyles = require_once(FICHIER_VINYLES);// or __DIR__ . "/data/vinyles.php" (les deux fonctionnent)

    //Mission 3 : Filtre par genre et recherche
    $genre = isset($_GET["genre"]) ? $_GET["genre"] : "";
    $recherche = isset($_GET["recherche"]) ? $_GET["recherche"] : "";

    $resultats = [];
    foreach ($vinyles as $vinyle) {
        $genreOk = ($genre == "" || $vinyle["genre"] == $genre);
        $rechercheOk = ($recherche == "" || stripos($vinyle['titre'] . " " . $vinyle['artiste'], $recherche) !== false);

        if ($genreOk && $rechercheOk) {
            $resultats[] = $vinyle;
        }
    }

    require_once(__DIR__ . "/views/catalogue.php");
}

function vinyle($id) {
    $vinyles = require_once(FICHIER_VINYLES);
    
    $vinyle = null;
    // Ici j'utilise $viny et vinyle parce qu'en testant, $vinyle outrepasse touta les élements étant déja dan vinile et remplace à chaque fois le suivant alors que viny change à chaque pass.
    foreach ($vinyles as $viny) {
        if ($viny["id"] == $id) {
            $vinyle = $viny;
        }
    }
    
    if ($vinyle == null) {
        http_response_code(404);
        erreur();
        return;
    }
    
    require_once(__DIR__ . "/views/vinyle.php");
}

function connexion() {
    require_once(__DIR__ . "/views/connexion.php");
}

function inscription() {
    require_once(__DIR__ . "/views/inscription.php");
}

function panier() {
    require_once(__DIR__ . "/views/panier.php");
}

function admin() {
    require_once(__DIR__ . "/views/admin.php");
}

// =====================================================================
//  OUTILS (fourni)
// =====================================================================

// Réécrit entièrement un fichier de data/ avec le tableau $lignes
// Exemple : ecrireTable(FICHIER_UTILISATEURS, $users);
function ecrireTable(string $fichier, array $lignes): void
{
    $contenu = "<?php\n\nreturn " . var_export(array_values($lignes), true) . ";\n";
    file_put_contents($fichier, $contenu, LOCK_EX);

    // PHP garde les fichiers en cache (OPcache) : on lui dit que celui-ci a changé,
    // sinon le prochain require_once pourrait relire l'ANCIENNE version pendant 2 secondes.
    if (function_exists('opcache_invalidate')) {
        opcache_invalidate($fichier, true);
    }
}
