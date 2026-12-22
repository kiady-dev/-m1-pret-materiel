# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003290 |
| **Nom et prénom** | RAHAMELOSON Kiady Ifaliana |
| **Date** | 21/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/kiady-dev/-m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | 22/12/2026 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☑ |
| Formulaire HTML | ☐ | ☐ | ☑ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☑ | ☐ |
| Grille Bootstrap | ☐ | ☑ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☑ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 15:03| 1 | Configuration pour la seance 01| Aucune | |
| 15:40| 1 | Mise en place des pages html demandées avec remplissage des trous| Aucune | |
| 16:00 | 2 | Remplissage du formulaire de pret | Aucune | |
| 16:19 | 3 | Mise en place de bootstrap avec realisation des cahiers de charges | A eu du mal a trouvé les bonnes classes pour le CDC numero 3 | Demande a l'IA |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : <meta name="viewport"> indique au navigateur comment adapter la largeur de la page à l’écran. Dans votre exemple, width=device-width utilise la largeur réelle de l’appareil et initial-scale=1 définit le zoom initial. Sans cette balise, une page peut apparaître trop petite ou nécessiter un zoom sur mobile.

<thead> et <tbody> séparent les lignes d’en-tête du tableau de ses données. Ici, <thead> contient les titres des colonnes et <tbody> les équipements. Cette structure rend le tableau plus clair et facilite son ciblage en CSS ou en JavaScript.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : L'attribut name est celui qui servira à PHP en séance 2 pour récupérer les données du formulaire.

Différences entre id et name


Critère	id	name
Rôle principal	Identifie uniquement un élément dans la page HTML (côté navigateur).	Identifie la donnée envoyée au serveur lors de la soumission.
Utilité directe	Relier un <label for="..."> au champ, cibler en CSS (#...) ou en JavaScript.	Créer la clé dans les tableaux superglobaux PHP ($_POST ou $_GET).
Unicité	Doit être strictement unique sur toute la page.	Peut être partagé par plusieurs champs (ex : boutons radio d'un même choix).

Différences entre id et nameExporter vers Sheets

Concrètement pour la séance 2 (PHP + SQLite)

Lorsque l'utilisateur valide le formulaire en method="post", PHP ignore totalement les id et lit uniquement les name pour remplir le tableau $_POST :
php
// PHP récupère les valeurs grâce aux attributs name="..."
$emprunteur = $_POST['emprunteur'];
$email      = $_POST['email'];
$equipement = $_POST['equipement'];
Utilisez le code avec précaution.
(Sans attribut name, la valeur d'un champ n'est tout simplement pas transmise à PHP).

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigation se replie lorsque la largeur de l'écran est inférieure à 992 px. À partir de 992 px, elle s'affiche normalement. Le seuil est commandé par la classe Bootstrap navbar-expand-lg, qui définit le breakpoint lg.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 3 / 2
- **Essai seul avant le prompt** (durée, résultat) : je n ai pas trop compris ce qu on veut en venir avec le cahier des charges numero 3
 - **Réponse retenue** (résumé) : explication de ce qu'est une ligne rayée sur un tableau, ce qu'est le hover et l'etat affiché en pastille
- **Réponse rejetée ou modifiée**, avec la raison : 
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : verification dans la documentation officielle de bootstrap, test sur navigateur
- **Apprentissage** (une phrase, avec vos mots) : j'ai appris l'utilisation de class associé a une table et quels effets ou rendu ca a donné sur l'affichage

### Échange n° 2

- **Partie / niveau** : 6 / 3
- **Essai seul avant le prompt** : choix charte ITU 
- **Prompt envoyé** : que me propose tu par rapport défis suivants
- **Réponse retenue** : Pour ta partie 6, je te recommande le défi B : Charte ITU.
- **Réponse rejetée ou modifiée** : 
- **Vérification effectuée** : 
- **Apprentissage** : J'ai appris qu'on pouvait modifier les couleurs ou le style d'une balise ou d'un composant juste a partir de la variable bootstrap dans le fichier style.css, nous ne sommes pas donc obligé de se contenter des styles originaux de bootstrap

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Utilisation de form dans la partie detail | il ne fallait pas faire ca (legere incomprehension sur le sujet) | ajout de href pour la redirection vers le formulaire | bien lire le sujet avant de commencer quoi que ce soit |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : apprension a l'aide de l'IA, notamment sur ce qu'il fallait faire
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** : aucune

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

>  header : en tete de la page, contient notamment la barre de navigation / main : encadrer le contenu principal de la page, body : contient tout le contenu visible de la page, / footer : contient les elements du pied de la page

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> ameliore la lisibilité du formulaire

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> permet une largeur de responsive a 500px

**4. Différence entre `container` et `container-fluid`**

> container permet de se disposer au centre par rapport a la taille de l ecran tandis que container fluid permet d occuper toute la largeur de l ecran peu importe sa taille

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> cela depend de l ecriture c est a dire du niveau de priorite que l on donne a un composant ou une balise par exemple

**6. Intérêt et coût d'un framework CSS**

> c est important pour faciliter l amelioration du style ou du contenu d une page ou d une application web, et ca ne coute rien en general; malgre tout ca necessite un peu d apprentissage et de l habitude 

---

## 7. Bilan

- **Une notion maintenant claire** : la classe container de bootstrap permet de centrer du contenu peu importe la taille de l ecran
- **Une notion encore floue** : les class bootstrap avec certaines valeurs comme mb-4 ou my-3 etc ne me sont pas encore tres clair surtout avec la notion de pixel que ca integre
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Afficher la navigation">
- **Part du travail assistée par l'IA** (estimation en %) : 30 %
- **Question à poser en début de séance 2** : quelle est la difference entre ecrire du code css et utiliser bootstrap

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☑ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☑ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☑ | ☐ |
| Grille Bootstrap | ☐ | ☑ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☑ |

---

## 8. Liste de contrôle avant rendu

- ☑ Pages validées sans erreur
- ☑ Numéro ETU renseigné en tête de journal
- ☑ Journal placé dans `journal/seance-01/` du dépôt public
- ☑ Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- ☑ Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
