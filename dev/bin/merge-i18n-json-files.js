/**
 * This script allows to merge multiple json language files into one or more json grouped by js component file / locale.
 *
 * It allows to keep translations source reference from the js source files in the pot file but serve only one json per js file to WordPress.
 *
 * @version 1.0.0
 * @TODO:
 * - add mapping conf to set script handles?
 */
const path = require('path');
const fs = require('fs/promises');

if (process.argv.length < 3) {
    console.error('Domain parameter is missing, usage: `merge-i18n-json-files.js domain-name`')
    process.exit();
}
const DOMAIN = process.argv[2];
const LANGUAGES_DIR = path.join(__dirname, '..', '..', 'languages');

(async function () {
    const files = await fs.readdir(LANGUAGES_DIR);

    const allJsonFiles = [];
    let defaultMeta = false;

    // Go through all files in LANGUAGES_DIR and keep/load only json files.
    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        if (file.endsWith('.json')) {
            allJsonFiles.push({
                file,
                config: JSON.parse(await fs.readFile(path.join(LANGUAGES_DIR, file)))
            });
        }
    }
    const localeRegExp = new RegExp(DOMAIN + '-([a-z]{2}\\_[A-Z]{2})')
    const finalComponentBasedJson = {};
    const COMPONENT_BASED_JSON_TEMPLATE = {
        name: '',
        originalJsonFiles: [],
    };

    // Go through all json config file, extract translations and group them by component + locale.
    allJsonFiles.forEach(({ file, config }) => {
        const searchComponent = config.source.match(/src\/(.*)\/src/);
        const searchLocale = file.match(localeRegExp);
        if (!searchComponent || !searchLocale) {
            return;
        }
        if (!defaultMeta) {
            defaultMeta = {
                'translation-revision-date': config['translation-revision-date'],
                'generator': config.generator,
                'domain': config.domain
            };
        }
        const componentName = searchComponent[1];
        const locale = searchLocale[1];
        if (!finalComponentBasedJson[componentName]) {
            finalComponentBasedJson[componentName] = { ...COMPONENT_BASED_JSON_TEMPLATE };
            finalComponentBasedJson[componentName].name = componentName;
            finalComponentBasedJson[componentName].source = config.source.split('assets/src')[0] + 'assets/js/' + componentName + '/main.js';
            finalComponentBasedJson[componentName].locales = {};
        }
        finalComponentBasedJson[componentName].originalJsonFiles.push(file)

        finalComponentBasedJson[componentName].locales[locale] = {
            ...finalComponentBasedJson[componentName].locales[locale],
            ...config.locale_data.messages
        };
    });


    // For each component, generate a json file per locale.
    for (const component in finalComponentBasedJson) {
        const { source, locales, originalJsonFiles } = finalComponentBasedJson[component];
        for (const locale in locales) {
            const componentConf = {
                ...defaultMeta,
                source,
                locale_data: {
                    messages: locales[locale],
                }
            };
            const scriptHandle = DOMAIN + '-admin-' + component;
            const jsonFileName = `${DOMAIN}-${locale}-${scriptHandle}.json`;
            await fs.writeFile(
                path.join(LANGUAGES_DIR, jsonFileName),
                JSON.stringify(componentConf)
            );
        }

        for (let i = 0; i < originalJsonFiles.length; i++) {
            await fs.unlink(path.join(LANGUAGES_DIR, originalJsonFiles[i]));
        }

        console.log(`JSON file created for ${component}`)
    }

})();