(function() {

    //youtube

    tinymce.create('tinymce.plugins.youryoutube', {
        init : function(ed, url) {
            ed.addButton('youryoutube', {
                title : 'Youtube Video',
                image : url+'/buttons/youtube.png',
                onclick : function() {
					idPattern = /(?:(?:[^v]+)+v.)?([^&=]{11})(?=&|$)/;
					var vidId = prompt("YouTube Video", "Enter the id or url for your video");
					var m = idPattern.exec(vidId);
					if (m != null && m != 'undefined')
						ed.execCommand('mceInsertContent', false, ' [youtube id="'+m[1]+'"]');
				}
            });
        },
        createControl : function(n, cm) {
            return null;
        },
    });
    tinymce.PluginManager.add('youryoutube', tinymce.plugins.youryoutube);

    //buttons

    tinymce.create('tinymce.plugins.one', {
        init : function(ed, url) {
            ed.addButton('one', {
                title : 'One Column',
                image : url+'/buttons/one.gif',
                onclick : function() {
                     ed.selection.setContent('[tab "one"]' + ed.selection.getContent() + ' [/tab]');

                }
            });
        },
        createControl : function(n, cm) {
            return null;
        },
    });
    tinymce.PluginManager.add('one', tinymce.plugins.one);

    tinymce.create('tinymce.plugins.onehalf', {
        init : function(ed, url) {
            ed.addButton('onehalf', {
                title : 'One Half Column',
                image : url+'/buttons/half.gif',
                onclick : function() {
                     ed.selection.setContent('[tab "one_half"]' + ed.selection.getContent() + '[/tab]');

                }
            });
        },
        createControl : function(n, cm) {
            return null;
        },
    });
    tinymce.PluginManager.add('onehalf', tinymce.plugins.onehalf);

	////////////////////

    tinymce.create('tinymce.plugins.onethird', {
        init : function(ed, url) {
            ed.addButton('onethird', {
                title : 'One Third Column',
                image : url+'/buttons/onethird.gif',
                onclick : function() {
                     ed.selection.setContent('[tab "one_third"]' + ed.selection.getContent() + '[/tab]');

                }
            });
        },
        createControl : function(n, cm) {
            return null;
        },
    });
    tinymce.PluginManager.add('onethird', tinymce.plugins.onethird);

	////////////////////

    tinymce.create('tinymce.plugins.twothird', {
        init : function(ed, url) {
            ed.addButton('twothird', {
                title : 'Two Thirds Column',
                image : url+'/buttons/twothird.gif',
                onclick : function() {
                     ed.selection.setContent('[tab "two_third"]' + ed.selection.getContent() + ' [/tab]');

                }
            });
        },
        createControl : function(n, cm) {
            return null;
        },
    });
    tinymce.PluginManager.add('twothird', tinymce.plugins.twothird);

    ////////////////////

    tinymce.create('tinymce.plugins.onefourth', {
        init : function(ed, url) {
            ed.addButton('onefourth', {
                title : 'One fourth Column',
                image : url+'/buttons/onefourth.gif',
                onclick : function() {
                     ed.selection.setContent('[tab "one_fourth"]' + ed.selection.getContent() + '[/tab]');

                }
            });
        },
        createControl : function(n, cm) {
            return null;
        },
    });
    tinymce.PluginManager.add('onefourth', tinymce.plugins.onefourth);

    ////////////////////

    tinymce.create('tinymce.plugins.threefourth', {
        init : function(ed, url) {
            ed.addButton('threefourth', {
                title : 'Three fourth Column',
                image : url+'/buttons/threefourth.gif',
                onclick : function() {
                     ed.selection.setContent('[tab "three_fourth"]' + ed.selection.getContent() + '[/tab]');

                }
            });
        },
        createControl : function(n, cm) {
            return null;
        },
    });
    tinymce.PluginManager.add('threefourth', tinymce.plugins.threefourth);

})();

