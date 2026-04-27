<?php
/** @var array<string, mixed> $site */
$phoneClean = $site['phone_clean'] ?? preg_replace('/\s+/', '', $site['phone']);
?>
</main>

<footer class="site-footer">
    <div class="footer-newsletter">
        <div class="container newsletter-grid">
            <div class="newsletter-text">
                <h3>Restez à l'écoute.</h3>
                <p>Inscrivez-vous pour recevoir nos dernières réalisations.</p>
            </div>
            <form class="newsletter-form">
                <input type="email" placeholder="Votre email" aria-label="Email">
                <button type="submit" class="btn btn-primary">S'inscrire</button>
            </form>
        </div>
    </div>

    <div class="container footer-main">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="brand">
                    <span class="brand-mark">L</span>
                    <span class="brand-name"><?= e($site['name']) ?></span>
                </div>
                <p class="footer-desc">
                    Expert en location de matériel pour événements professionnels au Maroc.
                </p>
                <div class="social-links">
                    <a href="<?= e($site['social']['facebook']) ?>"><i class="lucide lucide-facebook"></i></a>
                    <a href="<?= e($site['social']['instagram']) ?>"><i class="lucide lucide-instagram"></i></a>
                    <a href="<?= e($site['social']['whatsapp']) ?>"><i class="lucide lucide-message-circle"></i></a>
                </div>
            </div>

            <div class="footer-nav">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="<?= e(url('/')) ?>">Accueil</a></li>
                    <li><a href="<?= e(url('/realisations')) ?>">Réalisations</a></li>
                    <li><a href="<?= e(url('/blog')) ?>">Blog</a></li>
                    <li><a href="<?= e(url('/contact')) ?>">Contact</a></li>
                </ul>
            </div>

            <div class="footer-nav">
                <h4>Catalogue</h4>
                <ul>
                    <li><a href="<?= e(url('/meuble-de-bureau')) ?>">Mobilier</a></li>
                    <li><a href="<?= e(url('/informatique')) ?>">Informatique</a></li>
                    <li><a href="<?= e(url('/sonorisation')) ?>">Sonorisation</a></li>
                </ul>
            </div>

            <div class="footer-contact">
                <h4>Contact</h4>
                <p><?= e($site['address']) ?></p>
                <a href="tel:<?= e($phoneClean) ?>" class="footer-phone"><?= e($site['phone']) ?></a>
                <a href="mailto:<?= e($site['email']) ?>" class="footer-email"><?= e($site['email']) ?></a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <div class="bottom-flex">
                <p>© <?= date('Y') ?> <?= e($site['name']) ?> | Tous droits réservés.</p>
                <div class="legal-links">
                    <a href="#">Mentions Légales</a>
                    <a href="#">Confidentialité</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<a href="tel:<?= e($phoneClean) ?>" class="floating-call" aria-label="Appeler maintenant">
    <i class="lucide lucide-phone"></i>
</a>

<a href="#" class="back-to-top" id="backToTop" aria-label="Retour en haut">
    <i class="lucide lucide-arrow-up"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
</body>
</html>
