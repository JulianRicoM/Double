define([
    'uiComponent',
    'mage/url',
    'mage/storage'
], function (Component, urlBuilder, storage) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'Test_Blog/blog-list',
            comment: ""
        },

        initialize: function () {
            this._super();
        },

        saveComment: function (post_id) {
            console.log(this.comment)

            const savePostUrl = urlBuilder.build('blog/index/savecomment');
            const payload = {
                post_id: post_id,
                content: this.comment
            }
            
            storage.post(
                savePostUrl,
                JSON.stringify(payload)
            ).done(function (response) {
                console.log('Response:', response);
            }).fail(function (error) {
                console.error('Error:', error);
            });
        }
    })
})
