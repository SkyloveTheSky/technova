# Technova Compare — Module de comparaison de produits pour PrestaShop

Module PrestaShop permettant aux clients de comparer plusieurs produits côte à côte depuis la boutique.

---

## Fonctionnalités

- Ajout de produits à une liste de comparaison depuis les pages catalogue
- Affichage d'un tableau comparatif des caractéristiques produits
- Barre flottante affichant les produits sélectionnés
- Gestion de la session et des cookies pour la persistance des données
- Interface d'administration pour configurer le module

---

## Prérequis

- PrestaShop 1.7.x ou 8.x
- PHP 7.2 ou supérieur

---

## Installation

### Méthode 1 — Via le back-office (recommandée)

1. Télécharger le repository en `.zip` (bouton **Code > Download ZIP** sur GitHub)
2. Se connecter au back-office PrestaShop
3. Aller dans **Modules > Gestionnaire de modules > Installer un module**
4. Sélectionner le fichier `.zip` téléchargé
5. Cliquer sur **Installer**

### Méthode 2 — Via FTP

1. Extraire le dossier `technova_compare` du `.zip`
2. Le transférer via FTP dans le répertoire `/modules/` de votre PrestaShop
3. Se connecter au back-office
4. Aller dans **Modules > Gestionnaire de modules**
5. Rechercher **Technova Compare** et cliquer sur **Installer**

### Méthode 3 — Via SSH

```bash
cd /var/www/html/prestashop/modules
git clone https://github.com/SkyloveTheSky/compare_product_ps.git technova_compare
```
Puis installer depuis le back-office comme indiqué dans la méthode 2.

---

## Configuration

Après installation, accéder à la configuration via :  
**Modules > Technova Compare > Configurer**

---

## Structure du projet

```
technova_compare/
├── controllers/        # Contrôleurs front et admin
├── models/             # Logique métier (session, cookies, validation)
├── views/              # Templates, CSS et JS
├── sql/                # Scripts d'installation et désinstallation
├── translations/       # Fichiers de traduction (fr, en)
└── technova_compare.php
```

---

## Auteur

Développé par **SkyloveTheSky**
