<?php

$prenoms = [''];
$premier_prenom = $prenoms[0] ?? 'Anonyme';
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Test PHP</title>
  <style>
    body{font-family:Arial;margin:0;padding:20px}
    .page{min-height:200vh;border:6px solid #d9a400;padding:12px}
    header{background:#ffd966;padding:10px}
    nav{background:#1f78b4;color:#fff;padding:8px;text-align:center}
    main{background:#9be39b;padding:12px;margin-top:12px}
    footer{background:#ffc4d0;padding:12px;margin-top:12px;text-align:center}
    .message{display:none;margin-top:10px;padding:8px;border-radius:6px}
    .success{background:#e6fff0}
    .error{background:#ffecec}
  </style>
</head>
<body>
  <div class="page">
    <header><nav><a href="#s1" style="color:white;margin:0 8px">Accueil</a><a href="#s2" style="color:white;margin:0 8px">Contactez-moi</a></nav></header>
    <main>
      <section id="s1"><h2>section2</h2><div>Contenu section 1</div></section>
      <section id="s2" style="margin-top:12px">
        <h2</h2>
        <form id="f" novalidate>
          <label>Nom<input id="nom" type="text"></label><br><br>
          <label>Email<input id="email" type="email"></label><br><br>
          <button type="submit">Validez</button>
          <div id="msg" class="message"></div>
        </form>
      </section>
    </main>
    <footer>Page web faite par &lt;<strong>< AHOUNOU EVRARD strong></footer>
  
  </div>
  <script>
    document.getElementById('f').addEventListener('submit', function(e) {
      e.preventDefault();
      const nom = document.getElementById('nom').value.trim();
      const email = document.getElementById('email').value.trim();
      const msgDiv = document.getElementById('msg');
      msgDiv.style.display = 'none';
      msgDiv.className = 'message';

      if (!nom || !email) {
        msgDiv.textContent = 'Veuillez remplir tous les champs.';
        msgDiv.classList.add('error');
        msgDiv.style.display = 'block';
        return;
      }

      const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
      if (!emailPattern.test(email)) {
        msgDiv.textContent = 'Veuillez entrer une adresse email valide.';
        msgDiv.classList.add('error');
        msgDiv.style.display = 'block';
        return;
      }

      msgDiv.textContent = 'Merci ' + nom + ', votre formulaire a été soumis avec succès !';
      msgDiv.classList.add('success');
      msgDiv.style.display = 'block';
      this.reset();
    });
  </script>
</body>
</html>
