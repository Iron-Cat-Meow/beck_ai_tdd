import { Controller } from '@hotwired/stimulus';

/*
 * Affiche la part de chacun pendant la saisie. Le calcul est fait par le serveur :
 * aucune règle sur les montants ne doit être écrite ici.
 */
export default class extends Controller {
    static targets = ['resultat'];
    static values = { url: String };

    async actualiser() {
        // Une réponse en retard ne doit pas remplacer une plus récente.
        this.requete?.abort();
        this.requete = new AbortController();

        try {
            const reponse = await fetch(this.urlValue, {
                method: 'POST',
                body: new FormData(this.element),
                signal: this.requete.signal,
            });
            this.resultatTarget.textContent = reponse.ok ? await reponse.text() : '';
        } catch (erreur) {
            if (erreur.name !== 'AbortError') {
                this.resultatTarget.textContent = '';
            }
        }
    }
}
