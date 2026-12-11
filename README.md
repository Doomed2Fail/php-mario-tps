# Super PHP World : Les 6 TPs PHP

**Réalisé par : ER-RAFIY TAHA AMINE**

**Site en ligne :** https://phpworld.free.je/

Plateforme rétro **Pixel Art / Super Mario** regroupant l'ensemble des **6 TPs PHP**, réalisés **100 % en PHP pur**.

---

## Aperçu de la plateforme

### Vue globale (Menu des niveaux)

![Vue globale Super PHP World](screenshots/01-menu-global.png)

### World 1-1 : TP Formulaire (Remplissage & Succès)

| Remplissage et validation | Formulaire validé avec succès |
| :---: | :---: |
| ![World 1-1 Remplissage](screenshots/02-world1-formulaire-remplissage.png) | ![World 1-1 Succès](screenshots/03-world1-formulaire-succes.png) |

### World 1-2 : TP Session & Cookies

| Formulaire de connexion | Session active (`$_SESSION`) |
| :---: | :---: |
| ![World 1-2 Connexion](screenshots/04-world2-session-connexion.png) | ![World 1-2 Session active](screenshots/05-world2-session-active.png) |

### World 1-3 : TP Upload de Fichiers

| Sélection d'un fichier | Upload réussi (`$_FILES`) |
| :---: | :---: |
| ![World 1-3 Sélection](screenshots/06-world3-upload-selection.png) | ![World 1-3 Succès](screenshots/07-world3-upload-succes.png) |

### World 1-4 : TP CAPTCHA

| Saisie du code CAPTCHA | Code validé avec succès |
| :---: | :---: |
| ![World 1-4 Saisie](screenshots/08-world4-captcha-saisie.png) | ![World 1-4 Succès](screenshots/09-world4-captcha-succes.png) |

### World 1-5 : TP Mini Chat

| Saisie d'un message | Message enregistré dans le fichier |
| :---: | :---: |
| ![World 1-5 Saisie](screenshots/10-world5-chat-saisie.png) | ![World 1-5 Envoyé](screenshots/11-world5-chat-envoye.png) |

### World 1-6 : TP CRUD (PDO MySQL)

| Ajout & Affichage (`INSERT` / `SELECT`) | Modification (`UPDATE`) | Suppression (`DELETE`) |
| :---: | :---: | :---: |
| ![World 1-6 Ajout](screenshots/12-world6-crud-ajout.png) | ![World 1-6 Modifier](screenshots/13-world6-crud-modifier.png) | ![World 1-6 Supprimer](screenshots/14-world6-crud-supprimer.png) |

### Déploiement & Base de données (InfinityFree)

| Fichiers PHP déployés (`htdocs/`) | Base de données MySQL (`if0_43674438_mario`) |
| :---: | :---: |
| ![Déploiement File Manager](screenshots/15-deploiement-filemanager.png) | ![Déploiement MySQL](screenshots/16-deploiement-mysql.jpg) |

---

## Les 6 Niveaux (TPs du cours)

| Niveau | TP | Chapitres du cours | Notions utilisées |
| :--- | :--- | :--- | :--- |
| **World 1-1** | **FORMULAIRE** | Chap. 6, 7 & 9 | `$_POST`, `htmlspecialchars($_SERVER["PHP_SELF"])`, `test_input()`, `preg_match()`, `filter_var()`, conservation des valeurs |
| **World 1-2** | **SESSION & COOKIES** | Chap. 4 | `session_start()`, `$_SESSION`, `setcookie()`, `$_COOKIE`, `session_unset()`, `session_destroy()` |
| **World 1-3** | **UPLOAD** | Chap. 3 | `enctype="multipart/form-data"`, `MAX_FILE_SIZE`, `$_FILES`, `is_uploaded_file()`, `basename()`, `move_uploaded_file()` |
| **World 1-4** | **CAPTCHA** | Chap. 1, 4 & 9 | Génération de code aléatoire en `$_SESSION`, image PHP dynamique (GD PNG avec secours SVG), vérification POST |
| **World 1-5** | **CHAT** | Chap. 3 & 4 | `fopen()`, `fwrite()`, `fclose()`, `file()`, pseudo mémorisé en session, protection XSS |
| **World 1-6** | **CRUD** | Chap. 11 | **PDO** (`try/catch`), requêtes préparées (`prepare`/`execute`), `INSERT`, `SELECT` (`WHERE`, `ORDER BY`, `LIMIT`), `UPDATE`, `DELETE` |

---

## Organisation du dépôt

Le dépôt contient **à la fois** la plateforme complète unifiée et chaque TP séparé de manière autonome :

```text
php-mario-tps/
├── index.php                  # Redirection vers la plateforme complète
├── database.sql               # Script SQL MySQL (table joueurs)
├── Dockerfile                 # Déploiement Docker (Render / Cloud Run)
├── app-complete/              # Plateforme complète style Super Mario (Menu + 6 Niveaux)
│   ├── index.php              # Carte des niveaux (World 1-1 à 1-6)
│   ├── assets/mario.css       # Thème Pixel Art Mario (CSS pur)
│   ├── config/db.php          # Connexion PDO (MySQL + fallback SQLite)
│   ├── includes/              # header.php, footer.php, helpers.php
│   └── levels/                # Les 6 niveaux PHP
├── tp1-formulaire/            # TP 1 autonome
├── tp2-session/               # TP 2 autonome (index.php, profil.php, logout.php)
├── tp3-upload/                # TP 3 autonome
├── tp4-captcha/               # TP 4 autonome
├── tp5-chat/                  # TP 5 autonome
└── tp6-crud/                  # TP 6 autonome (index.php, db.php, database.sql)
```

---

## Lancer en local (XAMPP / WAMP / MAMP)

1. Copie le dossier `php-mario-tps` dans `htdocs` (XAMPP) ou `www` (WAMP).
2. Démarre **Apache** et **MySQL**.
3. *(Optionnel)* Importe `database.sql` dans **phpMyAdmin** (la base et la table sont aussi créées automatiquement au premier lancement).
4. Ouvre dans ton navigateur :
   - Plateforme complète : `http://localhost/php-mario-tps/app-complete/`
   - Ou chaque TP séparément : `http://localhost/php-mario-tps/tp1-formulaire/`, etc.

---

## Déploiement en ligne

- **Alwaysdata / InfinityFree (PHP + MySQL gratuit)** : uploader les fichiers, importer `database.sql` et renseigner les identifiants MySQL dans `config/db.php` (ou variables d'environnement `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`).
- **Render (Docker gratuit)** : connecter le dépôt GitHub et choisir le runtime **Docker** (le `Dockerfile` est déjà prêt).
