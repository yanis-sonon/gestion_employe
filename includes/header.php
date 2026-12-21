<header>
    <div class="container">
        <div class="logo">
            <a href="/index.php" class="logoName">PeoplePulse</a>
        </div>

        <div class="nav-bar">
            <a href="../index.php" class="lk">Accueil</a>
            <a href="../pages/liste.php" class="lk">Employés</a>
            <a href="../a_propos.php" class="lk">À propos</a>
            <a href="../contact.php" class="lk">Contact</a>
        </div>
            <button class="btn" onclick="window.location.href='../pages/liste.php'">Espace Admin</button>
        </div>
</header>

<script>
    const links = document.querySelectorAll('.nav-bar .lk')
    
    links.forEach(link =>{
        if(link.href === window.location.href){
            link.classList.add('active');
        }
    });
</script>