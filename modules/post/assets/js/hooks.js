/**
 * Filter available options depending on post type features
 */
wp.hooks.addFilter('airwpsync.isOptionAvailable', 'wpconnect/airwpsync/isOptionAvailable', function (available, value, airWpSync) {
    if (airWpSync.config.module === 'post') {
        var featuresByPostType = window.airWpSync.post.extraConfig.featuresByPostType || {};

        var postType = airWpSync.config.post_type || '';

        var group = value.substring(0, value.indexOf('::'));
        var feature = value.substring(value.indexOf('::') + 2);

        // Check if feature is available for post type
        if (featuresByPostType.hasOwnProperty(postType) && featuresByPostType[postType].hasOwnProperty(group) && Array.isArray(featuresByPostType[postType][group])) {
            available = featuresByPostType[postType][group].indexOf(feature) > -1;
        }
    }
    return available;
});
