var config = {
	map: {
		'*': {
			'conlabz/note': 'Conlabz_Bannerslider/js/jquery/slider/jquery-ads-note',
			'conlabz/impress': 'Conlabz_Bannerslider/js/report/impress',
			'conlabz/clickbanner': 'Conlabz_Bannerslider/js/report/clickbanner',
		},
	},
	paths: {
		'conlabz/flexslider': 'Conlabz_Bannerslider/js/jquery/slider/jquery-flexslider-min',
		'conlabz/evolutionslider': 'Conlabz_Bannerslider/js/jquery/slider/jquery-slider-min',
		'conlabz/popup': 'Conlabz_Bannerslider/js/jquery.bpopup.min',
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
