document.addEventListener(pimcore.events.pimcoreReady, (e) => {
    const KEY = 'k';

    const openByKey = function(){

        var ret = Ext.MessageBox.prompt(t("Enter object(s) key"), t("Enter object(s) key"), function(btn, sku) {

            sku = Ext.String.trim(sku || '');

            if(btn !== 'ok' || sku === '') {
                return;
            }

            Ext.Ajax.request({
                url: '/bnix/get-by-key',
                method: 'GET',
                params: {key: sku},
                success: function(response) {
                    const res = Ext.decode(response.responseText, true) || {};
                    const items = res.data || [];

                    if(!items.length) {
                        Ext.MessageBox.alert('Error', "No items found");
                        return;
                    }

                    items.forEach(function(item){
                        pimcore.helpers.openObject(item.id, item.type, item.name);;
                    })
                },
                failure: function()
                {
                    pimcore.helpers.showNotification('Error', "Request failed (HTTP " + response.status + ")", "error");
                }
            });
        })
    }

    // pimcore.helpers.keyBindingMapping.openObjectsByKey = openByKey;

    new Ext.util.KeyMap({
        target: document,
        key: KEY,
        fn: openByKey,
        ctrl: true,
        alt: false,
        shift: true,
        stopEvent: true
    })

})