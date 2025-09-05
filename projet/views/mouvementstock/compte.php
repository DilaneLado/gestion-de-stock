<?php
$compte = $operationdb->Compte(); 
$c = $compte[0];
?>

<div style="max-width: 600px; margin: 2rem auto; padding: 20px; background: rgba(30,41,59,0.8); color: #bfdbfe; border-radius: 10px; font-family: Arial, sans-serif;">
  <h1 style="text-align: center;">Gestion du Compte</h1>

  <?php if ($compte): ?>
    <p><strong>Devise :</strong> <?= htmlspecialchars($c->devise) ?></p>
    <p><strong>Solde actuel :</strong> <?= number_format($c->solde, 0, ',', ' ') ?> FCFA</p>
    <p><strong>Date de création :</strong> <?= htmlspecialchars($c->date_creation) ?></p>
    <p><strong>Statut :</strong> <?= htmlspecialchars($c->statut) ?></p>
  <?php else: ?>
    <p>Aucun compte trouvé.</p>
  <?php endif; ?>
</div>
