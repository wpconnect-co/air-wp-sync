# Air WP Sync

## Generate pot file
`wp i18n make-pot ./ languages/air-wp-sync.pot --headers='{"Report-Msgid-Bugs-To":"https://wordpress.org/support/plugin/air-wp-sync/"}' --exclude=assets/src`

## Package
`wp dist-archive ./ --plugin-dirname=air-wp-sync`
