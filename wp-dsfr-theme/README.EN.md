[![FR](https://img.shields.io/badge/lang-fr-blue.svg)](https://github.com/BeAPI/dsfr/blob/develop/wp-dsfr-theme/README.md)

# 🇫🇷 WordPress DSFR theme

## Main tools

* [Webpack 5](https://webpack.js.org/) JS, CSS and assets are built with Webpack.
* [Esbuild Loader](https://github.com/privatenumber/esbuild-loader) for ESNext & TypeScript transpilation.
* [Eslint](https://eslint.org/) for JS code style.
* [Stylelint](https://stylelint.io/) for CSS code style.
* [CSSNano](https://cssnano.co/) for CSS optimization
* [PostCSS Preset Env](https://github.com/csstools/postcss-preset-env) for modern CSS properties compatibility.
* [PostCSS PX to REM](https://github.com/cuth/postcss-pxtorem) to automatically convert px units to rem.
* [PostCSS Sort Media Queries](https://github.com/solversgroup/postcss-sort-media-queries) to combine multiple similar medie queries declarations.
* [SVGO](svgo-loader) for SVG optimization.
* [Image Webpack Loader](image-webpack-loader) for images optimization.
* [Browser Sync](https://browsersync.io/) to test your project on different devices.

## Requirements

### Node

See in `wp-dsfr-theme/package.json` file the current node version.

## Installation

Download and extract the zip archive into your `/themes` WordPress's folder.

```bash
|____wp-admin
|____wp-content
| |____plugins
| |____themes
| | |____wp-dsfr-theme
| |____uploads
|____wp-includes
```

Next, go to your theme folder.

```bash
$ cd wp-content/themes/wp-dsfr-theme
```

Accept the DSFR terms of use

Since version 1.15, the `@gouvfr/dsfr` package refuses to install until its [terms of use](https://www.systeme-de-design.gouv.fr/version-courante/fr/a-propos/conditions-generales-d-utilisation) have been accepted. After reading them, replace `0` with the accepted terms version in the theme's `.dsfr.yml` file:

```yaml
accept-license: 1.0.1
```

Do not commit this change: each developer accepts the terms for themselves. If `npm install` reports `[UPDATE-x->y]`, new terms have been published: read them and set version `y`. In continuous integration, set the `DSFR_ACCEPT_LICENSE=1` environment variable instead.

Install node modules

```bash
$ npm install
```

## Configuration

The configurations files are in `config` directory.

### Webpack
You can find the common Webpack settings file in `webpack.common.js`. For development mode purpose, you can edit `webpack.dev.js` file and for production mode, you can edit `webpack.prod.js`.
You also have the loaders in `loaders.js` file and Webpack's plugin in `plugins.js` file.

### Babel
You can find a `.babelrc` file to modify Babel configuration.

### Eslint
You can find a `.eslintrc` file to modify Eslint configuration.

Run the following command from the theme :

```bash
$ npm start
```

### Build

```bash
$ npm run build
```

### Bundle report

You can launch a bundle report with the following command :

```bash
$ npm run bundle-report
```

## DSFR upgrade

The DSFR version and the icon list are hardcoded in the theme: they are updated once, on each upgrade.

1. Read the [release notes](https://www.systeme-de-design.gouv.fr/version-courante/fr/a-propos/notes-de-versions) of every intermediate version, and list the markup, class and icon changes.

2. Install the new version, with an exact version:

```bash
$ npm install @gouvfr/dsfr@<version> --save-exact
```

If the install shows `[UPDATE-x->y]`, new terms of use were published: read them and set version `y` in your `.dsfr.yml`, without committing it.

3. Copy the DSFR files into `dist-dsfr/` (`npm run build` does it too):

```bash
$ npm run dsfr
```

4. Set the version in `get_dsfr_version()` of `inc/Services/Assets.php`. It busts the browser cache of the DSFR files.

5. Compare the icon list of `get_dsfr_icons_by_category()` (`inc/Helpers/DSFR.php`) with the DSFR classes:

```bash
$ diff <(grep -o "'fr-icon-[a-z0-9-]*'" inc/Helpers/DSFR.php | tr -d "'" | sort) <(grep -o '\.fr-icon-[a-z0-9-]*::before' dist-dsfr/utility/utility.css | sed -e 's/^\.//' -e 's/::before$//' | sort -u)
```

Lines starting with `>` must be added, lines starting with `<` removed. The category of an icon is the folder of its SVG:

```bash
$ grep -A2 '^\.fr-icon-<name>::before' dist-dsfr/utility/utility.css
```

6. Check that the theme still matches the new version:
   - the DSFR CSS duplicated in `src/scss/`;
   - the markup of components (`components/`), patterns (`patterns/`) and templates;
   - the blocks of the `wp-dsfr-blocks` plugin.

7. Add the upgrade to `CHANGELOG.md`.
