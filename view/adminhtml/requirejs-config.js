var config = {
    map: {
        '*': {
            'conlabz/note': 'Conlabz_Bannerslider/js/jquery/slider/jquery-ads-note',
        },
    },
    paths: {
        'conlabz/flexslider': 'Conlabz_Bannerslider/js/jquery/slider/jquery-flexslider-min',
        'conlabz/evolutionslider': 'Conlabz_Bannerslider/js/jquery/slider/jquery-slider-min',
        'conlabz/zebra-tooltips': 'Conlabz_Bannerslider/js/jquery/ui/zebra-tooltips',
    },
    shim: {
        'conlabz/flexslider': {
            deps: ['jquery']
        },
        'conlabz/evolutionslider': {
            deps: ['jquery']
        },
        'conlabz/zebra-tooltips': {
            deps: ['jquery']
        },
    }
};
