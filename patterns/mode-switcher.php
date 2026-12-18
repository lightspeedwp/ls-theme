<?php
/**
 * Title: Mode Switcher
 * Slug: ls-theme/mode-switcher
 * Description: Light/dark mode toggle (ls-plugin/style-switcher block), shared between the header, footer and mobile menu so they stay in sync. Styled by the .ls-mode-switcher class in src/scss/structural/_mode-switcher.scss.
 * Inserter: false
 *
 * @package ls-theme
 */

?>

<!-- wp:ls-plugin/style-switcher {"className":"ls-mode-switcher"} -->
<div class="wp-block-ls-plugin-style-switcher is-small ls-mode-switcher" data-style-variation="dark" data-icon-behavior="current"><label class="wp-block-ls-plugin-style-switcher__label" for="ls-plugin-style-switcher-input"><input id="ls-plugin-style-switcher-input" type="checkbox" class="wp-block-ls-plugin-style-switcher__input" data-style-variation="dark" data-icon-behavior="current" role="switch" aria-label="<?php echo esc_attr__( 'Switch to dark mode, currently light', 'ls-theme' ); ?>"/><span class="wp-block-ls-plugin-style-switcher__track"><span class="wp-block-ls-plugin-style-switcher__selector"><span class="wp-block-ls-plugin-style-switcher__icon wp-block-ls-plugin-style-switcher__icon--light" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M13 2a1 1 0 1 0-2 0v1a1 1 0 1 0 2 0V2Zm0 19a1 1 0 1 0-2 0v1a1 1 0 1 0 2 0v-1Zm6.777-16.777a1 1 0 0 1 0 1.414l-.71.71a1 1 0 1 1-1.414-1.414l.71-.71a1 1 0 0 1 1.414 0ZM6.347 19.067a1 1 0 1 0-1.414-1.414l-.71.71a1 1 0 1 0 1.414 1.414l.71-.71ZM20 12a1 1 0 0 1 1-1h1a1 1 0 1 1 0 2h-1a1 1 0 0 1-1-1ZM2 11a1 1 0 1 0 0 2h1a1 1 0 1 0 0-2H2Zm15.653 6.653a1 1 0 0 1 1.414 0l.71.71a1 1 0 0 1-1.414 1.414l-.71-.71a1 1 0 0 1 0-1.414ZM5.637 4.223a1 1 0 1 0-1.414 1.414l.71.71a1 1 0 0 0 1.414-1.414l-.71-.71Zm2.12 3.534a6 6 0 1 1 8.486 8.486 6 6 0 0 1-8.486-8.486Z"></path></svg></span><span class="wp-block-ls-plugin-style-switcher__icon wp-block-ls-plugin-style-switcher__icon--dark" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12.056 3.6a1 1 0 0 0-.908-1.564c-5.123.434-9.144 4.728-9.144 9.962 0 5.522 4.476 9.998 9.998 9.998 5.234 0 9.528-4.021 9.962-9.144a1 1 0 0 0-1.564-.908A6 6 0 0 1 12.055 3.6Z"></path></svg></span></span></span></label></div>
<!-- /wp:ls-plugin/style-switcher -->
