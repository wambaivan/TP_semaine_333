<html lang="fr"> 
<head> 
  <meta charset="UTF-8"> 
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
  <title>NUMERIX-CORP - Liste des membres</title> 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
rel="stylesheet"> 
  <style> 
    .navbar-brand { font-weight: bold; } 
    body { padding-top: 70px; } 
  </style> 
</head> 
<body> 
  
  <nav class="navbar navbar-dark bg-dark fixed-top"> 
    <div class="container"> 
      <a class="navbar-brand" href="#">NUMERIX-CORP</a> 
      <span class="navbar-text text-light">Stage Développement Web Fullstack</span> 
    </div> 
     </nav> 
  
  <div class="container"> 
    <h1 class="mb-4">Liste des membres (PHP + PDO)</h1> 
  
    <!-- Le code PHP/PDO viendra ici (étapes 3 et 4) --> 
    <?php 
try { 
    // Connexion à la base de données via PDO 
    $pdo = new PDO( 
        "mysql:host=localhost;dbname=stage_numerix;charset=utf8mb4", 
        "root", 
        "" 
    ); 
  
    // La suite (étape 4) viendra ici, à l'intérieur du try
     // Lecture de tous les membres 
$resultat = $pdo->query("SELECT * FROM membres"); 
?> 
  
<table class="table table-striped table-bordered"> 
  <thead class="table-dark"> 
    <tr> 
      <th>ID</th> 
      <th>Nom</th> 
      <th>Email</th> 
    </tr> 
  </thead> 
  <tbody> 
    <?php foreach ($resultat as $membre) { ?> 
      <tr> 
        <td><?php echo $membre["id"]; ?></td> 
        <td><?php echo $membre["nom"]; ?></td> 
        <td><?php echo $membre["email"]; ?></td> 
      </tr> 
    <?php } ?> 
  </tbody> 
</table> 
  
<?php 
  
} catch (PDOException $e) { 
    ?> 
    <div class="alert alert-danger"> 
      Erreur de connexion à la base de données : <?php echo $e->getMessage(); ?> 
    </div> 
    <?php 
} 
?>
  </div> 
</body> 
</html> 