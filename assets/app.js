/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
import './styles/app.css';

console.log('This log comes from assets/app.js - welcome to AssetMapper! 🎉');

document.querySelectorAll('.galerie img').forEach(image => {
    image.addEventListener('click', () => {
        document.querySelector('#image-principale').src = image.src;
    });
});

const galerie = document.querySelector('#annnonces_galerie');
const boutonAjouter = document.querySelector('#ajouter-photo');

if (galerie && boutonAjouter) {

    let index = galerie.children.length;

    boutonAjouter.addEventListener('click', () => {

        const champ = document.createElement('div');

        champ.classList.add('champ-photo');

        champ.innerHTML = galerie.dataset.prototype
            .replace(/__name__/g, index);

        const boutonSupprimer = document.createElement('button');

        boutonSupprimer.type = 'button';
        boutonSupprimer.textContent = '×';
        boutonSupprimer.classList.add('supprimer-photo');
        boutonSupprimer.setAttribute('aria-label', 'Supprimer la photo');

        boutonSupprimer.addEventListener('click', () => {
            champ.remove();
        });

        champ.appendChild(boutonSupprimer);

        galerie.appendChild(champ);

        index++;
    });
}
