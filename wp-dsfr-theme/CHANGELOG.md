# 2026.1.0
- Upgrade DSFR to 1.15.4
- Require the DSFR terms of use acceptance: `.dsfr.yml` file, `DSFR_ACCEPT_LICENSE` in release workflows
- Footer category titles become h2, badges and tags in a group use span (DSFR 1.15 markup)
- Fix badges group color and size
- Add `arrow-right-down-circle-fill` and `arrow-right-up-circle-fill` icons
- Inline sanitized SVG attachments from the Svg service
- Search form button type and live region aligned with DSFR 1.15, visible label on the search results page
- Remove the `red-marianne` table color and the unused `checkbox-custom` and `radio-custom` mixins

# 5.1.1
- Add missing <li> tag around links in tags-group.php

# 5.1
- Big update of the SCSS folder content and organization

# 5.0.9
- Add invisible scrollbar SCSS mixin

# 5.0.8
- Fix filename for editor script and editor style

# 5.0.7
- Add hook to load minified CSS for login page

# 5.0.6
- Add some templating helpers ( the_image, the_text, the_link ...)

# 5.0.0
- Add Webpack 5
- Set build configuration files into config directory
- Remove bash scripts
- Frontend image optimization
- Remove static templates
- Make BrowserSync working with Lando
- Replace Babel with Esbuild
- IE11 is not supported anymore

# 4.7.0
 - Handle Editor patterns
 - Handle Editor patterns categories
 - Handle Editor Backend JS
 - Handle Editor frontend/backend CSS
 - PHP 7.2 min version
 - Delete loadFont.php and use regular script enqueuing
 - Add esc_attr on defer/async script