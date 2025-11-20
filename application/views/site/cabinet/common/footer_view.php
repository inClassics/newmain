					</div>
				</div>
				<div class="clear"></div>
			</div>
			<div class="clear"></div>
		</div>
	</div>
	
	<a href="#" data-target="sidenav" class="content_left_menu_button top-nav sidenav-trigger hide-on-large-only btn-floating btn-large waves-effect waves-dark"><i class="material-icons">menu</i></a>
	
	<div class="alerts alerts_js"></div>
	
	<script src="/assets/libs/jquery/jquery-3.6.0.min.js"></script>
	<script src="/assets/libs/materialize/js/materialize.min.js"></script>
	
	<link href="/assets/libs/swiper/swiper-bundle.min.css" rel="stylesheet">
	<script src="/assets/libs/swiper/swiper-bundle.min.js"></script>
	
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	
	<script src="/assets/site/js/scripts.js"></script>
	<script>
		
		$(window).on('load', function() {
			$('#sidenav').sidenav({});
		    var swiper = new Swiper('#cabinet_top_slider', {
		        slidesPerView		: 'auto',
		        freeMode			: true,
		        watchSlidesProgress	: true,
		        preloadImages		: false,
				pagination			: {
					el		: '.swiper-pagination',
					type	: 'bullets',
					clickable: true,
				},
		        lazy				: {loadPrevNext: true,loadPrevNextAmount: 3,},
		        on					: {lazyImageReady: (swiper) => {swiper.update()}},
		    });
			
			$('.cabinet_top_slider_wrapper_js .swiper-button-prev').click(function(e){
				e.preventDefault();
				swiper.slidePrev();
			});
			$('.cabinet_top_slider_wrapper_js .swiper-button-next').click(function(e){
				e.preventDefault();
				swiper.slideNext();
			});
			
			$('.select_2_js').each(function(){
				$(this).select2({});
			});
		});
	</script>
</body>
</html>