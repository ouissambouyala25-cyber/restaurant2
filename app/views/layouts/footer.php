<?php
/**
 * D01 (Bouyala) : Pied de page commun et chargement des scripts JavaScript.
 */
$appName = config('app.name', 'Maison Sève');
?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <h3><?= e($appName) ?></h3>
                <p>Une table gastronomique contemporaine célébrant les produits de saison, les producteurs locaux et l'art de recevoir avec justesse.</p>
            </div>
            <div>
                <h4>Navigation</h4>
                <ul class="footer-links">
                    <li><a href="<?= e(url('accueil')) ?>">Accueil</a></li>
                    <li><a href="<?= e(url('menu')) ?>">La Carte &amp; commande</a></li>
                    <li><a href="<?= e(url('reservation')) ?>">Réserver une table</a></li>
                    <li><a href="<?= e(url('suivi-commande')) ?>">Suivre une commande</a></li>
                    <li><a href="<?= e(url('annuler-reservation')) ?>">Consulter / annuler une réservation</a></li>
                </ul>
            </div>
            <div>
                <h4>Nous trouver</h4>
                <ul class="footer-links">
                    <li><?= e(config('app.address', '18 Rue des Lilas, 69002 Lyon')) ?></li>
                    <li><?= e(config('app.phone', '+33 4 00 00 00 00')) ?></li>
                    <li><?= e(config('app.email', 'contact@maisonseve.exemple')) ?></li>
                </ul>
            </div>
            <div>
                <h4>Horaires</h4>
                <ul class="footer-links">
                    <li>Lun : Fermé</li>
                    <li>Mar – Jeu : 12h00–14h30 · 19h00–22h30</li>
                    <li>Ven – Sam : 12h00–15h00 · 19h00–23h00</li>
                    <li>Dim : 12h00–15h00</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> <?= e($appName) ?> — Projet académique Bouyala &amp; Benchinech.</span>
            <span>Paiement sur place ou à la réception · Données protégées</span>
        </div>
    </div>
</footer>

<script src="<?= e(asset('assets/js/app.js')) ?>" defer></script>
<?php foreach ($extraJs ?? [] as $jsFile): ?>
    <script src="<?= e(asset($jsFile)) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
