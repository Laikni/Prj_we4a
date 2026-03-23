<section class="auth-container">
    <h2>Créer un compte</h2>
    <form id="registrationForm" action="traitement_inscription.php" method="POST">
        <div class="form-group">
            <label>Nom complet</label>
            <input type="text" name="nom" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Confirmer le mot de passe</label>
            <input type="password" id="confirm_password" required>
            <span id="error-msg" style="color: red; display: none;">Les mots de passe ne correspondent pas.</span>
        </div>
        <button type="submit" class="btn-add">S'inscrire</button>
    </form>
</section>
