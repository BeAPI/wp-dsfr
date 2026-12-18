[![EN](https://img.shields.io/badge/lang-en-red.svg)](https://github.com/BeAPI/dsfr/blob/develop/wp-dsfr-theme/README.EN.md)

# 🇫🇷 Thème WordPress DSFR

## Principaux outils :

* [Webpack 5](https://webpack.js.org/) : JS, CSS et assets sont construits avec Webpack.
* [Esbuild Loader](https://github.com/privatenumber/esbuild-loader) : pour la transpilation ESNext et TypeScript.
* [Eslint](https://eslint.org/) : pour le style de code JS.
* [Stylelint](https://stylelint.io/) : pour le style de code CSS.
* [CSSNano](https://cssnano.co/) : pour l'optimisation CSS.
* [PostCSS Preset Env](https://github.com/csstools/postcss-preset-env) : pour la compatibilité avec les propriétés CSS modernes.
* [PostCSS PX to REM](https://github.com/cuth/postcss-pxtorem) : pour convertir automatiquement les unités px en rem.
* [PostCSS Sort Media Queries](https://github.com/solversgroup/postcss-sort-media-queries) : pour combiner plusieurs déclarations de media queries similaires.
* [SVGO](https://github.com/svg/svgo) : pour l'optimisation SVG.
* [Image Webpack Loader](https://github.com/tcoopman/image-webpack-loader) : pour l'optimisation des images.
* [Browser Sync](https://browsersync.io/) : pour tester votre projet sur différents appareils.

## Prérequis

### Node

Consultez le fichier `wp-dsfr-theme/package.json` pour connaître la version actuelle de Node.

## Installation

Téléchargez et extrayez l'archive zip dans le dossier `/themes` de votre installation WordPress.

```bash
|____wp-admin
|____wp-content
| |____plugins
| |____themes
| | |____wp-dsfr-theme
| |____uploads
|____wp-includes
```

Se placer ensuite dans le dossier du thème

```bash
$ cd wp-content/themes/wp-dsfr-theme
```

Accepter les modalités d'utilisation du DSFR

Depuis la version 1.15, le paquet `@gouvfr/dsfr` refuse de s'installer tant que ses [modalités d'utilisation](https://www.systeme-de-design.gouv.fr/version-courante/fr/a-propos/conditions-generales-d-utilisation) n'ont pas été acceptées. Après les avoir lues, remplacez `0` par la version des CGU acceptée dans le fichier `.dsfr.yml` du thème :

```yaml
accept-license: 1.0.1
```

Ne commitez pas cette modification : chaque développeur accepte les modalités pour lui-même. Si `npm install` affiche `[UPDATE-x->y]`, de nouvelles CGU sont parues : relisez-les et indiquez la version `y`. En intégration continue, définissez la variable d'environnement `DSFR_ACCEPT_LICENSE=1` à la place.

Installation des modules node

```bash
$ npm install
```

## Configuration

Les fichiers de configuration se trouvent dans le répertoire `config`

### Webpack

Vous pouvez trouver le fichier de configuration commun de Webpack dans `webpack.common.js`. Pour le mode développement, vous pouvez modifier le fichier `webpack.dev.js` et pour le mode production, vous pouvez modifier le fichier `webpack.prod.js`.
Vous avez également les loaders dans le fichier `loaders.js` et les plugins de Webpack dans le fichier `plugins.js`.

### Eslint

Vous pouvez trouver un fichier `.eslintrc` pour modifier la configuration d'Eslint.

Exécutez la commande suivante depuis le thème :

```bash
$ npm start
```

### Build

```bash
$ npm run build
```

### Rapport de bundle

Vous pouvez lancer un rapport de bundle avec la commande suivante :

```bash
$ npm run bundle-report
```

## Montée de version du DSFR

La version du DSFR et la liste des icônes sont écrites en dur dans le thème : elles se mettent à jour une seule fois, à chaque montée de version.

1. Lire la [note de version](https://www.systeme-de-design.gouv.fr/version-courante/fr/a-propos/notes-de-versions) de chaque version intermédiaire, et relever les changements de markup, de classes et d'icônes.

2. Installer la nouvelle version, avec une version exacte :

```bash
$ npm install @gouvfr/dsfr@<version> --save-exact
```

Si l'installation affiche `[UPDATE-x->y]`, de nouvelles modalités d'utilisation sont parues : relisez-les et indiquez la version `y` dans votre `.dsfr.yml`, sans la commiter.

3. Copier les fichiers du DSFR dans `dist-dsfr/` (`npm run build` le fait aussi) :

```bash
$ npm run dsfr
```

4. Reporter la version dans `get_dsfr_version()` de `inc/Services/Assets.php`. Elle sert au cache navigateur des fichiers du DSFR.

5. Comparer la liste des icônes de `get_dsfr_icons_by_category()` (`inc/Helpers/DSFR.php`) avec les classes du DSFR :

```bash
$ diff <(grep -o "'fr-icon-[a-z0-9-]*'" inc/Helpers/DSFR.php | tr -d "'" | sort) <(grep -o '\.fr-icon-[a-z0-9-]*::before' dist-dsfr/utility/utility.css | sed -e 's/^\.//' -e 's/::before$//' | sort -u)
```

Les lignes `>` sont à ajouter, les lignes `<` à retirer. La catégorie d'une icône est le dossier de son SVG :

```bash
$ grep -A2 '^\.fr-icon-<nom>::before' dist-dsfr/utility/utility.css
```

6. Contrôler que le thème reste conforme à la nouvelle version :
   - le CSS du DSFR dupliqué dans `src/scss/` ;
   - le markup des composants (`components/`), des patterns (`patterns/`) et des gabarits ;
   - les blocs du plugin `wp-dsfr-blocks`.

7. Ajouter la montée de version au `CHANGELOG.md`.
