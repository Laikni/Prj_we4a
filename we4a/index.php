<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameStore - Accueil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <nav class="navbar">
            <div class="logo">Site<span>Web</span></div>
            <ul class="nav-links">
                <li><a href="#">Accueil</a></li>
                <li><a href="#">Boutique</a></li>
                <li><a href="#">Contact</a></li>
                <li><a href="#" class="btn-login">Connexion</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero">
            <h1>Découvrez les dernières nouveautés</h1>
            <p>Le meilleur du gaming au meilleur prix.</p>
        </section>

        <section class="filters">
            <input type="text" id="search" placeholder="Rechercher un jeu...">
            <select id="sort">
                <option value="asc">Prix croissant</option>
                <option value="desc">Prix décroissant</option>
            </select>
        </section>

        <section class="game-container">
            <article class="game-card">
                <div class="badge">Nouveau</div>
                <img src="https://image.api.playstation.com/vulcan/img/rnd/202111/0506/hcFeWRVGHYK72uOw6Mn6f4Ms.jpg" alt="Jeu Vidéo">
                <div class="game-info">
                    <h3>Elden Ring</h3>
                    <p class="category">Action / RPG</p>
                    <p class="price">59.99€</p>
                    <button class="btn-add">Ajouter au panier</button>
                </div>
            </article>

            <article class="game-card">
                <img src="https://gaming-cdn.com/images/products/14769/orig/cyberpunk-2077-ultimate-edition-ultimate-edition-pc-jeu-gog-com-cover.jpg?v=1748447646" alt="Jeu Vidéo">
                <div class="game-info">
                    <h3>Cyberpunk 2077</h3>
                    <p class="category">FPS / RPG</p>
                    <p class="price">29.99€</p>
                    <button class="btn-add">Ajouter au panier</button>
                </div>
            </article>
        </section>
    </main>

    <footer>
        <p>&copy; 2024 GameStore - Projet WE4X/SI40</p>
    </footer>

</body>
</html>