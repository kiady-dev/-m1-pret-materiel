# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003290 |
| **Nom et prénom** | RAHAMELOSON Kiady Ifaliana |
| **Date** | 22/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/kiady-dev/-m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☑ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☑ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☑ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☑ | ☐ | ☐ |
| Échappement et failles XSS | ☑ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 14:00 | 1 | Preparation et remplissage des trous | Je ne savais pas quoi remplir notamment avec les scripts php | J ai du me documenter a l aide de l ia |
| 15:00 | 2 | remplissage trou de la page liste.php et ajout de la pastille de couleur | se documenter sur comment on fait une condtion sur php | recherche sur internet |
| 20:00 | 3 | Realisation des cahiers de charges | je ne savais pas comment faire pour la preselection | j ai du demander a l ia |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : le comportement reste le meme, meme si on lance plusieurs fois car le script schema.sql efface les donnees avant de les inserer
PDO::ERRMODE_EXCEPTION indique à PDO de déclencher une exception lorsqu'une erreur SQL ou une erreur de connexion survient.

Cela permet de détecter les problèmes, de les intercepter avec try/catch et d'éviter que les erreurs passent inaperçues.

Par exemple, si une requête SQL est incorrecte, PHP déclenche une exception qui peut être affichée ou traitée.

En résumé : ce mode facilite la détection et la gestion des erreurs de base de données.
2. Pourquoi le fichier .sqlite n'est-il pas versionné ?
Le fichier .sqlite contient les données de la base de données, et non le code source de l'application.

On ne le versionne généralement pas avec Git parce que :
- Il contient des données locales qui peuvent changer pendant les tests.
- Il peut être recréé automatiquement à partir du fichier schema.sql.
- Il peut contenir des données personnelles ou confidentielles.
- Le versionner provoquerait des modifications inutiles dans l'historique Git.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : Les deux permettent d'afficher une valeur en PHP. La différence est simplement la syntaxe utilisée.
- <?= ... ?> est une syntaxe courte qui équivaut à <?php echo ... ?>.
- <?php echo ... ?> est la syntaxe classique pour afficher une valeur.
(int) permet de convertir une valeur en nombre entier (integer).

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Rien ne se passe a l actualisation apres un enregistrement; ca actualise seulement la page de liste. Non le resultat ne sera pas le meme sans redirection   

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : environ 9 lignes identiques pour l en tete, environ 19 lignes pour la navigation et 6 lignes pour le footer soit un total de 34 lignes identiques entre mes pages. 
include et require servent à inclure un fichier PHP. La différence est que include génère un avertissement si le fichier est introuvable, tandis que require arrête l'exécution du programme. Le partage de variables entre fichiers est fragile car le fichier inclus dépend des variables définies dans le fichier principal. Un oubli ou un changement de nom peut provoquer un affichage incorrect. 

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Une requête préparée protège les requêtes SQL contre les injections SQL en séparant les instructions SQL des valeurs fournies par l'utilisateur. L'échappement HTML protège l'affichage des données contre les attaques XSS en transformant les caractères spéciaux pour qu'ils soient interprétés comme du texte.

Ces deux protections ne sont pas interchangeables : elles interviennent à des moments différents et protègent contre des vulnérabilités différentes. Une application sécurisée doit donc utiliser les requêtes préparées pour communiquer avec la base de données et l'échappement HTML pour afficher les données dans une page web.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | | |
| E-mail invalide | | |
| Retour antérieur à la sortie | | |
| Prêt valide : prêt enregistré, état de l'équipement modifié | | |
| Actualisation (F5) après enregistrement | | |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | | |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : $sql = "SELECT * FROM equipements WHERE designation = '$q' ORDER BY reference";
- **Recherche normale** (valeur saisie et résultat) : ordinateur
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : SELECT * FROM equipements
WHERE designation = '' OR '1'='1'
ORDER BY reference;, tous les equiments afficher, '1'='1' est toujours vrai, on a donc reussi a modifier la requete sql
- **Correction appliquée** (copiez la ligne de code) : $stmt = $pdo->prepare("SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference");
- **Résultat après correction** : apres la recherche ' OR '1'='1, aucun equipement ne correspond a ca

### Expérience B : faille XSS

- **Ligne de code sans échappement** : <?= $pret['emprunteur'] ?>
- **Valeur enregistrée** : <script>alert('XSS')</script>
- **Comportement observé dans la page** : une fenetre apparait avec le message xss
- **Explication** : Le navigateur interprete le contenu enregistré comme du code JavaScript 
- **Correction appliquée et résultat** : <?= e($pret['emprunteur']) ?>, le navigateur affiche <script>alert('XSS')</script> comme du texte apres correction

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 1/1
- **Essai seul avant le prompt** (durée, résultat) : 5min, aucun resultat
- **Prompt envoyé** : pourrais tu me donné un cours script de connexion a une base de donnee sqlite en php
- **Réponse retenue** (résumé) : il m a donné le code et j ai pu compparer a partir de ce qu il y avait dans le tp
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : relecture de code, et apprentissage
- **Apprentissage** (une phrase, avec vos mots) : j ai appris a ne pas tout de suite envoyer le code betement a l ia mais trouver une autre alternative pour que moi aussi je puisse comprendre

### Échange n° 2

- **Partie / niveau** : 3/2
- **Essai seul avant le prompt** : 10min, 
- **Prompt envoyé** : quel code me permet d obtenir la preselection dans une selection
- **Réponse retenue** : <?= isset($_GET['equipement']) && $_GET['equipement'] == $eq['id'] ? 'selected' : '' ?>>
- **Réponse rejetée ou modifiée** : 
- **Vérification effectuée** : teste sur navigateur
- **Apprentissage** : j ai appris une autre facon dont on pouvait ecrire une condition et c est plus simple avec la fonction isset de php

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> 

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> 

**4. Pourquoi rediriger après un POST réussi ?**

> 

**5. Différence entre `include` et `require`**

> 

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
