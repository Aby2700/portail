let index = 0; 
const fonctItems = document.querySelectorAll('.fonct');
const totalItems = fonctItems.length;

function changeFonct() {
    // Cache l'élément actuel
    fonctItems.forEach(item => item.classList.remove('active'));

    // Passe à l'élément suivant
    index = (index + 1) % totalItems;

    // Affiche l'élément suivant
    fonctItems[index].classList.add('active');
}

// Initialisation : affiche le premier élément
fonctItems[index].classList.add('active');

// Change l'image toutes les 4 secondes
setInterval(changeFonct, 3000);

