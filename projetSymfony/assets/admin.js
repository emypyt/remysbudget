document.addEventListener('DOMContentLoaded', () => {

    const boutons = document.querySelectorAll('.bouton');
    const parties = {
        articles: document.querySelector('.partieArticles'),
        categories: document.querySelector('.partieCategories'),
        magasins: document.querySelector('.partieMagasins')
    };

    boutons.forEach(bouton => {
        bouton.addEventListener('click', () => {

            boutons.forEach(b => b.classList.remove('actif'));

            Object.values(parties).forEach(p => p.classList.remove('active'));

            bouton.classList.add('actif');

            const tab = bouton.dataset.tab;
            parties[tab].classList.add('active');
        });
    });

});