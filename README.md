# Air WP Sync Pro+

## Generate pot file
`wp i18n make-pot ./ languages/air-wp-sync.pot --headers='{"Report-Msgid-Bugs-To":"https://wpconnect.freshdesk.com/"}' --exclude=assets/src`

## Package
`wp dist-archive ./ --plugin-dirname=air-wp-sync-pro-plus`

## Folder Name

If you're using the main branch, the plugin folder name should be `air-wp-sync-pro-plus`.
