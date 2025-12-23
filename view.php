<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Uballers - Inscription</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="wrap head-flex">
            <div class="logo">
                <img src="logo.svg" alt="Uballers Logo">
            </div>

            <form method="POST" class="login-box">
                <input type="text" name="login_email" placeholder="Email">
                <input type="password" name="login_pass" placeholder="Mot de passe">
                <button type="submit" name="login">Connexion</button>
            </form>
        </div>
    </div>

    <div class="wrap main">
        <div class="left">
            <h3>Connecte-toi a Uballers et profite de nos services actu basket en direct</h3>
        </div>
        <div class="right">
            <h1>Inscription</h1>
            <h2>C'est gratuit (et ça le restera toujours)</h2>
            
            <?php if(isset($msg)) echo "<h3>$msg</h3>"; ?>

            <form method="POST" id="form">
                <div class="row">
                    <input type="text" name="firstname" placeholder="Prénom" required>
                    <input type="text" name="lastname" placeholder="Nom" required>
                </div>
                <input type="text" name="email" id="email" class="full" placeholder="Email ou mobile" required>
                <input type="text" id="confirm" class="full" placeholder="Confirmer email" required>
                <input type="password" name="pass" class="full" placeholder="Nouveau mot de passe" required>

                <label>Date de naissance</label>
                <div class="dates">
                    <select name="day"><?php for($i=1;$i<=31;$i++) echo "<option value='$i'>$i</option>"; ?></select>
                    <select name="month"><option value="1">Jan</option><option value="2">Fév</option><option value="3">Mar</option><option value="4">Avr</option><option value="5">Mai</option><option value="6">Juin</option><option value="7">Juil</option><option value="8">Août</option><option value="9">Sep</option><option value="10">Oct</option><option value="11">Nov</option><option value="12">Déc</option></select>
                    <select name="year"><?php for($i=2025;$i>=1900;$i--) echo "<option value='$i'>$i</option>"; ?></select>
                </div>

                <div class="gender">
                    <input type="radio" name="gender" value="Femme" required> Femme
                    <input type="radio" name="gender" value="Homme" required> Homme
                </div>

                <button type="submit" name="register" class="btn-green">Inscription</button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('form').onsubmit = function(e) {
            if(document.getElementById('email').value !== document.getElementById('confirm').value) {
                alert('Les emails ne correspondent pas !');
                e.preventDefault();
            }
        };
    </script>
</body>
</html>