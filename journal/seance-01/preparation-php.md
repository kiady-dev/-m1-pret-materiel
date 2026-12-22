# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | ETU003290 |
| **Système** | Windows 11 64 bits |
| **Méthode d'installation** | PHP déjà installé, vérification et configuration du fichier php.ini |
| **Durée de l'installation** | |

## Résultats des tests

**Test 1, `php -v` :**

```text
PHP 8.2.12 (cli) (built: Oct 24 2023 21:15:15) (ZTS Visual C++ 2019 x64)
Copyright (c) The PHP Group
Zend Engine v4.2.12
```

**Test 2, extensions :**

```text
mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**

```text
PHP 8.2.12 fonctionne
SQLite OK : Aina
```

**Test 4, serveur intégré :**

Fonctionne : oui.

Le serveur PHP a démarré sur `http://localhost:8000` et la page affichE « Bonjour depuis PHP 8.2.12 » s'est correctement ouverte dans le navigateur.

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| Aucun message d'erreur | L'extension sqlite3 n'était pas activée initialement. | Modification du fichier php.ini pour activer extension=sqlite3. |

## Usage de l'IA

J'ai utilisé une IA pour m'accompagner dans la vérification et la configuration de PHP.

- **Prompt envoyé :** Comment vérifier les extensions PHP et activer sqlite3 sous Windows ?
- **Réponse retenue :** Vérifier les extensions avec php -m, localiser le fichier php.ini avec php --ini et activer sqlite3.
- **Vérification effectuée :** Exécution de php -m, du script test.php et du serveur intégré PHP.
- **Apprentissage :** J ai appris a vérifier la version de PHP; a activer ses extensions et a utiliser PDO SQLite pour manipuler une base de données.