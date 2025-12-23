<?php
require_once 'Model.php';

class Controller {
    public function start() {
        $model = new Model();
        $msg = "";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['register'])) {
                // Inscription
                $date = $_POST['year'].'-'.$_POST['month'].'-'.$_POST['day'];
                if ($model->saveUser($_POST['firstname'], $_POST['lastname'], $_POST['email'], $_POST['pass'], $_POST['gender'], $date)) {
                    $msg = "<span style='color:green'>Inscription réussie !</span>";
                }
            } elseif (isset($_POST['login'])) {
                // Connexion
                if ($model->checkUser($_POST['login_email'], $_POST['login_pass'])) {
                    $msg = "<span style='color:green'>Connecté !</span>";
                } else {
                    $msg = "<span style='color:red'>Erreur login.</span>";
                }
            }
        }
        // On charge la vue à la fin
        include 'view.php';
    }
}
?>