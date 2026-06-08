<?php
get_header();

$hero_slides = array(
	array(
		'image'    => get_stylesheet_directory_uri() . '/src/images/hero-gallery-1.svg',
		'title'    => 'Karniz P65',
		'length'   => '2,2 м / 3,2 м',
		'material' => 'Алюминий',
		'label'    => 'NEW',
		'url'      => '#',
	),
	array(
		'image'    => get_stylesheet_directory_uri() . '/src/images/hero-gallery-2.svg',
		'title'    => 'Karniz S40',
		'length'   => '2,5 м / 3,0 м',
		'material' => 'Сталь',
		'label'    => 'HIT',
		'url'      => '#',
	),
	array(
		'image'    => get_stylesheet_directory_uri() . '/src/images/hero-gallery-3.svg',
		'title'    => 'Karniz L80',
		'length'   => '3,2 м',
		'material' => 'Алюминий',
		'label'    => '',
		'url'      => '#',
	),
);

$hero_first_slide = $hero_slides[0];
$hero_has_labels = ! empty(
	array_filter(
		$hero_slides,
		static function ( $slide ) {
			return ! empty( $slide['label'] );
		}
	)
);
?>
<main class="main page-main">
	<div class="hero container grid-12" style="background-image: url('/wp-content/uploads/2026/05/Group-1.jpg');">
		<div class="header-big">
			<div class="header-big__inner">
				<a href="<?= home_url(); ?>" class="header-big__logo">
					<svg width="608" height="127" viewBox="0 0 608 127" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M0 84V0H89.7167C94.1145 0 98.1276 0.777777 101.756 2.33333C105.494 3.88889 108.463 5.98889 110.662 8.63333C112.97 11.2 114.125 14.0778 114.125 17.2667V33.0167C114.125 34.0278 114.015 35 113.795 35.9333C113.685 36.7889 113.41 37.6055 112.97 38.3833C114.62 39.8611 115.994 41.5722 117.093 43.5167C118.193 45.4611 118.743 47.4056 118.743 49.35V66.7333C118.743 69.8444 117.588 72.7222 115.279 75.3667C113.08 78.0111 110.112 80.1111 106.374 81.6667C102.745 83.2222 98.6773 84 94.1695 84H0ZM25.5627 65.8H92.8501V50.4H25.5627V65.8ZM25.5627 32.2H88.2324V18.2H25.5627V32.2Z" fill="white"/>
						<path d="M147.609 84C143.211 84 139.143 83.2222 135.405 81.6667C131.667 80.1111 128.698 78.0111 126.499 75.3667C124.3 72.7222 123.201 69.8444 123.201 66.7333V17.2667C123.201 14.0778 124.3 11.2 126.499 8.63333C128.698 5.98889 131.667 3.88889 135.405 2.33333C139.143 0.777777 143.211 0 147.609 0H217.535C221.933 0 225.946 0.777777 229.574 2.33333C233.312 3.88889 236.281 5.98889 238.48 8.63333C240.789 11.2 241.943 14.0778 241.943 17.2667V66.7333C241.943 69.8444 240.789 72.7222 238.48 75.3667C236.281 78.0111 233.312 80.1111 229.574 81.6667C225.946 83.2222 221.933 84 217.535 84H147.609ZM148.763 65.8H216.051V18.2H148.763V65.8Z" fill="white"/>
						<path d="M339.102 84L304.634 54.95H338.112L365.489 77.8167V84H339.102ZM246.911 84V0H341.081C345.589 0 349.657 0.894442 353.285 2.45C357.023 4.00555 359.992 6.10556 362.191 8.75C364.5 11.3944 365.654 14.2722 365.654 17.3833V39.0833C365.654 42.1944 364.5 45.0722 362.191 47.7167C359.992 50.3611 357.023 52.4611 353.285 54.0167C349.657 55.5722 345.589 56.35 341.081 56.35L272.474 56.4667V84H246.911ZM272.474 38.15H339.762V18.2H272.474V38.15Z" fill="white"/>
						<path d="M370.384 19.5855V0H486.783V19.5855L463.999 42.2176H431.802L454.586 19.5855H370.384Z" fill="white"/>
						<path d="M486.783 64.4145V84H370.384V64.4145L394.027 41.7824H426.224L403.44 64.4145H486.783Z" fill="white"/>
						<path d="M491.601 19.5855V0H608V19.5855L585.216 42.2176H553.019L575.803 19.5855H491.601Z" fill="white"/>
						<path d="M608 64.4145V84H491.601V64.4145L515.244 41.7824H547.441L524.657 64.4145H608Z" fill="white"/>
						<path d="M13.4648 108.305V125.766H10.8398V110.555H2.625V125.766H0V108.305H13.4648Z" fill="white"/>
						<path d="M15.7566 125.766V108.305H21.9909C23.3425 108.305 24.4636 108.555 25.3542 109.055C26.2448 109.547 26.9128 110.223 27.3581 111.082C27.8034 111.934 28.0261 112.895 28.0261 113.965C28.0261 115.035 27.8034 116 27.3581 116.859C26.9128 117.711 26.2409 118.387 25.3425 118.887C24.4519 119.379 23.3269 119.625 21.9675 119.625H17.7019V117.398H21.7214C22.5886 117.398 23.2878 117.25 23.8191 116.953C24.3581 116.656 24.7487 116.25 24.9909 115.734C25.2409 115.211 25.3659 114.621 25.3659 113.965C25.3659 113.301 25.2409 112.715 24.9909 112.207C24.7487 111.691 24.3581 111.289 23.8191 111C23.28 110.711 22.5769 110.566 21.7097 110.566H18.3933V125.766H15.7566Z" fill="white"/>
						<path d="M36.6694 126C35.1694 126 33.8256 125.641 32.6381 124.922C31.4506 124.203 30.5131 123.176 29.8256 121.84C29.1381 120.496 28.7944 118.898 28.7944 117.047C28.7944 115.18 29.1381 113.578 29.8256 112.242C30.5131 110.898 31.4506 109.867 32.6381 109.148C33.8256 108.43 35.1694 108.07 36.6694 108.07C38.185 108.07 39.5327 108.43 40.7123 109.148C41.892 109.867 42.8217 110.898 43.5014 112.242C44.1889 113.578 44.5327 115.18 44.5327 117.047C44.5327 118.906 44.1889 120.504 43.5014 121.84C42.8217 123.176 41.892 124.203 40.7123 124.922C39.5327 125.641 38.185 126 36.6694 126ZM36.6694 123.598C37.6772 123.598 38.5756 123.348 39.3647 122.848C40.1537 122.348 40.7748 121.609 41.228 120.633C41.6889 119.656 41.9194 118.461 41.9194 117.047C41.9194 115.625 41.6889 114.426 41.228 113.449C40.7748 112.465 40.1537 111.723 39.3647 111.223C38.5756 110.723 37.6772 110.473 36.6694 110.473C35.6694 110.473 34.7709 110.723 33.9741 111.223C33.185 111.723 32.56 112.465 32.0991 113.449C31.6381 114.426 31.4077 115.625 31.4077 117.047C31.4077 118.461 31.6381 119.656 32.0991 120.633C32.56 121.609 33.185 122.348 33.9741 122.848C34.7709 123.348 35.6694 123.598 36.6694 123.598Z" fill="white"/>
						<path d="M52.3791 110.32H55.5197C56.8478 110.32 58.0275 110.613 59.0588 111.199C60.09 111.785 60.8986 112.602 61.4845 113.648C62.0783 114.688 62.3752 115.906 62.3752 117.305C62.3752 118.672 62.0783 119.875 61.4845 120.914C60.8986 121.953 60.09 122.766 59.0588 123.352C58.0275 123.93 56.8478 124.219 55.5197 124.219H52.3791C51.0431 124.219 49.8595 123.934 48.8283 123.363C47.797 122.785 46.9845 121.98 46.3908 120.949C45.8048 119.91 45.5119 118.699 45.5119 117.316C45.5119 115.918 45.8088 114.695 46.4025 113.648C46.9963 112.602 47.8088 111.785 48.84 111.199C49.8713 110.613 51.0509 110.32 52.3791 110.32ZM52.3791 112.594C51.4728 112.594 50.6955 112.785 50.047 113.168C49.4064 113.543 48.9181 114.082 48.5822 114.785C48.2463 115.488 48.0744 116.332 48.0666 117.316C48.0744 118.27 48.2463 119.094 48.5822 119.789C48.9259 120.484 49.4181 121.02 50.0588 121.395C50.6994 121.762 51.4728 121.945 52.3791 121.945H55.5314C56.4377 121.945 57.2072 121.762 57.84 121.395C58.4806 121.02 58.9689 120.484 59.3048 119.789C59.6486 119.086 59.8205 118.258 59.8205 117.305C59.8205 116.32 59.6486 115.48 59.3048 114.785C58.9689 114.082 58.4806 113.543 57.84 113.168C57.2072 112.785 56.4377 112.594 55.5314 112.594H52.3791ZM55.2502 108V126.492H52.672V108H55.2502Z" fill="white"/>
						<path d="M63.9169 108.305H66.5536V121.125H66.7059L75.6005 108.305H78.038V125.766H75.4013V112.969H75.2255L66.3778 125.766H63.9169V108.305Z" fill="white"/>
						<path d="M78.8297 125.766V123.48L79.3336 123.469C80.0289 123.445 80.5758 123.207 80.9742 122.754C81.3727 122.301 81.6656 121.57 81.8531 120.562C82.0406 119.547 82.1656 118.199 82.2281 116.52L82.5211 108.305H93.5602V125.766H90.9586V110.543H85.0055L84.7242 117.211C84.6539 119.078 84.4664 120.648 84.1617 121.922C83.8648 123.188 83.357 124.145 82.6383 124.793C81.9195 125.441 80.9 125.766 79.5797 125.766H78.8297Z" fill="white"/>
						<path d="M97.5042 115.348H102.203C103.5 115.348 104.602 115.559 105.508 115.98C106.414 116.395 107.11 116.988 107.594 117.762C108.078 118.527 108.321 119.43 108.321 120.469C108.321 121.516 108.078 122.438 107.594 123.234C107.11 124.023 106.414 124.645 105.508 125.098C104.602 125.543 103.5 125.766 102.203 125.766H95.6644V108.305H98.3011V123.539H102.203C102.961 123.539 103.598 123.395 104.114 123.105C104.637 122.816 105.032 122.434 105.297 121.957C105.571 121.48 105.707 120.977 105.707 120.445C105.707 119.656 105.407 118.98 104.805 118.418C104.203 117.855 103.336 117.574 102.203 117.574H97.5042V115.348Z" fill="white"/>
						<path d="M121.529 126C120.029 126 118.685 125.641 117.498 124.922C116.31 124.203 115.377 123.176 114.697 121.84C114.017 120.496 113.677 118.898 113.677 117.047C113.677 115.18 114.017 113.578 114.697 112.242C115.385 110.898 116.318 109.867 117.498 109.148C118.685 108.43 120.029 108.07 121.529 108.07C122.451 108.07 123.314 108.203 124.119 108.469C124.931 108.734 125.658 109.121 126.299 109.629C126.939 110.137 127.467 110.758 127.881 111.492C128.302 112.227 128.584 113.059 128.724 113.988H126.076C125.974 113.418 125.783 112.918 125.502 112.488C125.228 112.051 124.888 111.684 124.482 111.387C124.084 111.082 123.635 110.855 123.135 110.707C122.642 110.551 122.119 110.473 121.564 110.473C120.564 110.473 119.662 110.727 118.857 111.234C118.06 111.734 117.431 112.477 116.97 113.461C116.517 114.438 116.291 115.633 116.291 117.047C116.291 118.469 116.521 119.668 116.982 120.645C117.443 121.613 118.072 122.348 118.869 122.848C119.666 123.348 120.56 123.598 121.552 123.598C122.107 123.598 122.631 123.523 123.123 123.375C123.615 123.227 124.064 123.004 124.47 122.707C124.877 122.41 125.217 122.051 125.49 121.629C125.771 121.199 125.967 120.703 126.076 120.141H128.724C128.592 121.008 128.322 121.801 127.916 122.52C127.51 123.23 126.99 123.848 126.357 124.371C125.724 124.887 125.002 125.289 124.189 125.578C123.377 125.859 122.49 126 121.529 126Z" fill="white"/>
						<path d="M136.624 108.305L140.796 115.137H140.937L145.12 108.305H148.167L142.73 117.047L148.202 125.766H145.132L140.937 119.027H140.796L136.601 125.766H133.542L139.109 117.047L133.577 108.305H136.624Z" fill="white"/>
						<path d="M150.529 125.766H147.728L154.01 108.305H157.057L163.326 125.766H160.537L155.592 111.48H155.451L150.529 125.766ZM150.998 118.934H160.057V121.137H150.998V118.934Z" fill="white"/>
						<path d="M164.094 125.766V108.305H170.329C171.68 108.305 172.801 108.555 173.692 109.055C174.583 109.547 175.251 110.223 175.696 111.082C176.141 111.934 176.364 112.895 176.364 113.965C176.364 115.035 176.141 116 175.696 116.859C175.251 117.711 174.579 118.387 173.68 118.887C172.79 119.379 171.665 119.625 170.305 119.625H166.04V117.398H170.059C170.926 117.398 171.626 117.25 172.157 116.953C172.696 116.656 173.087 116.25 173.329 115.734C173.579 115.211 173.704 114.621 173.704 113.965C173.704 113.301 173.579 112.715 173.329 112.207C173.087 111.691 172.696 111.289 172.157 111C171.618 110.711 170.915 110.566 170.048 110.566H166.731V125.766H164.094Z" fill="white"/>
						<path d="M177.331 125.766H174.531L180.812 108.305H183.859L190.128 125.766H187.339L182.394 111.48H182.253L177.331 125.766ZM177.8 118.934H186.859V121.137H177.8V118.934Z" fill="white"/>
						<path d="M201.256 125.766L194.963 117.938H193.533V125.766H190.897V108.305H193.533V115.676H194.951L200.998 108.305H204.197L197.225 116.789L204.479 125.766H201.256Z" fill="white"/>
						<path d="M204.333 110.566V108.305H217.856V110.566H212.419V125.766H209.794V110.566H204.333Z" fill="white"/>
						<path d="M219.082 125.766V108.305H230.039V110.566H221.718V115.828H229.453V118.078H221.718V123.504H230.121V125.766H219.082Z" fill="white"/>
						<path d="M231.815 125.766V108.305H238.049C239.401 108.305 240.522 108.555 241.412 109.055C242.303 109.547 242.971 110.223 243.416 111.082C243.862 111.934 244.084 112.895 244.084 113.965C244.084 115.035 243.862 116 243.416 116.859C242.971 117.711 242.299 118.387 241.401 118.887C240.51 119.379 239.385 119.625 238.026 119.625H233.76V117.398H237.78C238.647 117.398 239.346 117.25 239.877 116.953C240.416 116.656 240.807 116.25 241.049 115.734C241.299 115.211 241.424 114.621 241.424 113.965C241.424 113.301 241.299 112.715 241.049 112.207C240.807 111.691 240.416 111.289 239.877 111C239.338 110.711 238.635 110.566 237.768 110.566H234.451V125.766H231.815Z" fill="white"/>
						<path d="M252.727 126C251.227 126 249.884 125.641 248.696 124.922C247.509 124.203 246.571 123.176 245.884 121.84C245.196 120.496 244.852 118.898 244.852 117.047C244.852 115.18 245.196 113.578 245.884 112.242C246.571 110.898 247.509 109.867 248.696 109.148C249.884 108.43 251.227 108.07 252.727 108.07C254.243 108.07 255.591 108.43 256.77 109.148C257.95 109.867 258.88 110.898 259.56 112.242C260.247 113.578 260.591 115.18 260.591 117.047C260.591 118.906 260.247 120.504 259.56 121.84C258.88 123.176 257.95 124.203 256.77 124.922C255.591 125.641 254.243 126 252.727 126ZM252.727 123.598C253.735 123.598 254.634 123.348 255.423 122.848C256.212 122.348 256.833 121.609 257.286 120.633C257.747 119.656 257.977 118.461 257.977 117.047C257.977 115.625 257.747 114.426 257.286 113.449C256.833 112.465 256.212 111.723 255.423 111.223C254.634 110.723 253.735 110.473 252.727 110.473C251.727 110.473 250.829 110.723 250.032 111.223C249.243 111.723 248.618 112.465 248.157 113.449C247.696 114.426 247.466 115.625 247.466 117.047C247.466 118.461 247.696 119.656 248.157 120.633C248.618 121.609 249.243 122.348 250.032 122.848C250.829 123.348 251.727 123.598 252.727 123.598Z" fill="white"/>
						<path d="M262.133 108.305H265.343L270.898 121.875H271.097L276.664 108.305H279.922V125.766H277.343V113.133H277.179L272.011 125.742H269.925L264.816 113.121H264.652V125.766H262.133V108.305Z" fill="white"/>
					</svg>
				</a>
				<div class="header-big__navigation">
					<a href="#" class="header-big__navigation__item p2">Продукция</a>
					<a href="#" class="header-big__navigation__item p2">Сотрудничество</a>
					<a href="#" class="header-big__navigation__item p2">Где купить</a>
					<a href="#" class="header-big__navigation__item p2">Полезные материалы</a>
					<a href="#" class="header-big__navigation__item p2">Обучение</a>
					<a href="#" class="header-big__navigation__item p2">Новости</a>
					<a href="#" class="header-big__navigation__item p2">Контакты</a>
				</div>
			</div>
			<div class="header-big__social">
				<a href="#" class="header-big__social__item">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<g clip-path="url(#clip0_789_473)">
							<path d="M13.9564 13.0701H7.66722V10.5292H13.9564C14.3238 10.5292 14.5792 10.5946 14.7074 10.7087C14.8356 10.8229 14.915 11.0346 14.915 11.344V12.2563C14.915 12.5822 14.8356 12.794 14.7074 12.9082C14.5792 13.0223 14.3238 13.0711 13.9564 13.0711V13.0701ZM14.3879 8.13363H5V19H7.66722V15.4647H12.5826L14.915 19H17.9018L15.3302 15.4481C16.2783 15.3047 16.704 15.0081 17.0551 14.5192C17.4062 14.0303 17.5823 13.2487 17.5823 12.2056V11.3908C17.5823 10.7722 17.5182 10.2833 17.4062 9.90859C17.2943 9.53388 17.103 9.20797 16.8313 8.91524C16.5443 8.63811 16.2247 8.44295 15.8411 8.31219C15.4575 8.19802 14.9782 8.13265 14.3879 8.13265V8.13363Z" fill="white"/>
							<path d="M19.9515 8.13265C21.0832 8.13265 22.0006 7.20752 22.0006 6.06633C22.0006 4.92513 21.0832 4 19.9515 4C18.8198 4 17.9023 4.92513 17.9023 6.06633C17.9023 7.20752 18.8198 8.13265 19.9515 8.13265Z" fill="white"/>
						</g>
						<defs>
							<clipPath id="clip0_789_473">
								<rect width="17" height="15" fill="white" transform="translate(5 4)"/>
							</clipPath>
						</defs>
					</svg>
				</a>
				<a href="#" class="header-big__social__item">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path fill-rule="evenodd" clip-rule="evenodd" d="M5.89368 11.7354C9.38334 10.1831 11.7103 9.15967 12.8746 8.66521C16.199 7.25343 16.8897 7.00818 17.34 7.00009C17.439 6.99831 17.6604 7.02336 17.8038 7.14219C17.9249 7.24252 17.9583 7.37805 17.9742 7.47318C17.9901 7.56831 18.01 7.785 17.9942 7.95433C17.8141 9.88695 17.0346 14.5769 16.638 16.7415C16.4702 17.6574 16.1398 17.9645 15.8199 17.9945C15.1248 18.0599 14.5969 17.5255 13.9236 17.0749C12.8701 16.3697 12.2749 15.9308 11.2522 15.2427C10.0703 14.4475 10.8365 14.0104 11.51 13.2961C11.6863 13.1092 14.7492 10.2647 14.8084 10.0067C14.8159 9.9744 14.8227 9.85411 14.7527 9.79059C14.6828 9.72707 14.5794 9.74879 14.5049 9.76606C14.3992 9.79055 12.7162 10.9264 9.45566 13.1736C8.97792 13.5085 8.54521 13.6717 8.1575 13.6632C7.73009 13.6538 6.90793 13.4164 6.29673 13.2136C5.54708 12.9648 4.95127 12.8332 5.00315 12.4107C5.03017 12.1906 5.32702 11.9655 5.89368 11.7354Z" fill="white"/>
					</svg>
				</a>
				<a href="#" class="header-big__social__item">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path fill-rule="evenodd" clip-rule="evenodd" d="M6.35055 7H4.60015C4.10003 7 4 7.22301 4 7.46885C4 7.90801 4.59343 10.086 6.7631 12.9665C8.20955 14.9336 10.2474 16 12.1019 16C13.2145 16 13.3522 15.7632 13.3522 15.3552V13.8684C13.3522 13.3947 13.4576 13.3002 13.8099 13.3002C14.0695 13.3002 14.5146 13.4232 15.5531 14.3716C16.7399 15.4957 16.9356 16 17.6031 16H19.3535C19.8537 16 20.1037 15.7632 19.9595 15.2958C19.8016 14.83 19.235 14.1541 18.4831 13.3529C18.0751 12.8962 17.4631 12.4045 17.2777 12.1585C17.0181 11.8424 17.0922 11.7018 17.2777 11.4208C17.2777 11.4208 19.4103 8.57543 19.6328 7.60944C19.7441 7.25811 19.6328 7 19.1035 7H17.3531C16.908 7 16.7028 7.22301 16.5915 7.46885C16.5915 7.46885 15.7014 9.52388 14.4404 10.8588C14.0324 11.2452 13.847 11.3681 13.6244 11.3681C13.5132 11.3681 13.3521 11.2452 13.3521 10.8939V7.60944C13.3521 7.18786 13.223 7 12.852 7H10.1014C9.8233 7 9.656 7.19563 9.656 7.38108C9.656 7.78068 10.2865 7.87286 10.3515 8.99696V11.4384C10.3515 11.9737 10.2494 12.0707 10.0269 12.0707C9.4335 12.0707 7.99005 10.0065 7.13395 7.64454C6.9662 7.18545 6.7979 7 6.35055 7Z" fill="white"/>
					</svg>
				</a>
				<div class="dropdown">
					<button class="dropdown__title">
						Каталог, PDF
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M16 10L12 14L8 10" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</button>
					<div class="dropdown__content">
						<a href="#" class="dropdown__content__item" download>
							Скачать
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M12 10V16M9 14L12 16L15 14M3 6V16.8C3 17.9201 3 18.4798 3.21799 18.9076C3.40973 19.2839 3.71547 19.5905 4.0918 19.7822C4.5192 20 5.07899 20 6.19691 20H17.8031C18.921 20 19.48 20 19.9074 19.7822C20.2837 19.5905 20.5905 19.2841 20.7822 18.9078C21.0002 18.48 21.0002 17.9199 21.0002 16.7998L21.0002 9.19978C21.0002 8.07967 21.0002 7.51962 20.7822 7.0918C20.5905 6.71547 20.2839 6.40973 19.9076 6.21799C19.4798 6 18.9201 6 17.8 6H12M3 6H12M3 6C3 4.89543 3.89543 4 5 4H8.67452C9.1637 4 9.40886 4 9.63904 4.05526C9.84311 4.10425 10.0379 4.18526 10.2168 4.29492C10.4186 4.41857 10.5918 4.59182 10.9375 4.9375L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</a>
						<hr class="dropdown__content__hr">
						<a href="#" class="dropdown__content__item">
							Смотреть
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M3.58631 13.7788C5.36575 15.5478 8.46904 17.9999 11.9997 17.9999C15.5303 17.9999 18.633 15.5478 20.4125 13.7788C20.8818 13.3123 21.1172 13.0782 21.2667 12.6201C21.3733 12.2933 21.3733 11.7067 21.2667 11.3799C21.1172 10.9218 20.8818 10.6877 20.4125 10.2211C18.633 8.45208 15.5303 6 11.9997 6C8.46904 6 5.36574 8.45208 3.58631 10.2211C3.11665 10.688 2.8818 10.9216 2.73231 11.3799C2.62569 11.7067 2.62569 12.2933 2.73231 12.6201C2.8818 13.0784 3.11665 13.3119 3.58631 13.7788Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M9.99951 12C9.99951 13.1046 10.8949 14 11.9995 14C13.1041 14 13.9995 13.1046 13.9995 12C13.9995 10.8954 13.1041 10 11.9995 10C10.8949 10 9.99951 10.8954 9.99951 12Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</a>
					</div>
				</div>
				<button class="entrance">
					Вход для дилера
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M12 9L15 12L12 15M15 12H4M9 7.24859V7.2002C9 6.08009 9 5.51962 9.21799 5.0918C9.40973 4.71547 9.71547 4.40973 10.0918 4.21799C10.5196 4 11.0801 4 12.2002 4H16.8002C17.9203 4 18.4796 4 18.9074 4.21799C19.2837 4.40973 19.5905 4.71547 19.7822 5.0918C20 5.5192 20 6.07899 20 7.19691V16.8036C20 17.9215 20 18.4805 19.7822 18.9079C19.5905 19.2842 19.2837 19.5905 18.9074 19.7822C18.48 20 17.921 20 16.8031 20H12.1969C11.079 20 10.5192 20 10.0918 19.7822C9.71547 19.5905 9.40973 19.2839 9.21799 18.9076C9 18.4798 9 17.9201 9 16.8V16.75" stroke="#0B0B0B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</button>
			</div>
		</div>
		<div class="hero__content">
			<div class="hero__content__image">
				<?php foreach ( $hero_slides as $slide ) : ?>
					<img
						src="<?= esc_url( $slide['image'] ); ?>"
						alt="<?= esc_attr( $slide['title'] ); ?>"
						data-title="<?= esc_attr( $slide['title'] ); ?>"
						data-length="<?= esc_attr( $slide['length'] ); ?>"
						data-material="<?= esc_attr( $slide['material'] ); ?>"
						data-label="<?= esc_attr( $slide['label'] ); ?>"
						data-url="<?= esc_url( $slide['url'] ); ?>"
					>
				<?php endforeach; ?>
			</div>
			<div class="hero__content__inner">
				<div class="hero__content__upper">
					<h3 class="p1" data-hero-title><?= esc_html( $hero_first_slide['title'] ); ?></h3>
					<p class="p2">
						<span data-hero-length><?= esc_html( $hero_first_slide['length'] ); ?></span>
						<svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect width="4" height="4" rx="1" fill="#B3B3B3"/>
						</svg>
						<span data-hero-material><?= esc_html( $hero_first_slide['material'] ); ?></span>
					</p>
					<?php if ( $hero_has_labels ) : ?>
						<div class="hero__content__upper__label button-txt" data-hero-label <?= empty( $hero_first_slide['label'] ) ? 'hidden' : ''; ?>>
							<?= esc_html( $hero_first_slide['label'] ); ?>
						</div>
					<?php endif; ?>
				</div>
				<a href="<?= esc_url( $hero_first_slide['url'] ); ?>" class="hero__content__link button-txt" data-hero-link>
					Подробнее
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
			</div>
			<div class="hero__content__navigation">
				<div class="hero__content__navigation__list">
					<button class="gallery-button _prev" type="button">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M14 16L10 12L14 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</button>
					<button class="gallery-button _next" type="button">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</button>
				</div>
				<div class="hero__content__navigation__images">
					<?php foreach ( $hero_slides as $slide ) : ?>
						<button class="hero__content__navigation__images__item" type="button">
							<img src="<?= esc_url( $slide['image'] ); ?>" alt="<?= esc_attr( $slide['title'] ); ?>">
						</button>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
		<div class="hero__inner">
			<h1 class="hero__title h1"><span style="color: #5C7340;">Единая система</span> профилей для натяжных потолков</h1>
			<div class="hero__information">
				<p class="hero__information__description p1">Карнизные, периметральные и световые решения — единая система стыковки.</p>
				<div class="hero__information__inner">
					<a href="#" class="button-l button-txt _green">
						Стать дилером
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</a>
					<a href="#" class="button-l button-txt _black">
						Смотреть продукцию
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</a>
				</div>
			</div>
		</div>
	</div>
	<div class="about container">
		<p class="about__sub-title p2">О системе BORZZ</p>
		<h2 class="about__title h2">Полный ряд 
продуктов для любого 
интерьерного потолочного 
решения                        в рамках  единой системы  стыковки</h2>
		<p class="about__description p1">За счёт продуманной эстетики и комфорта использования. Один бренд закрывает все профильные потребности объекта.</p>
		<div class="about__inner">
			<a href="#" class="button-l button-txt _green">
				Стать дилером
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</a>
			<a href="#" class="button-l button-txt _black">
				Смотреть продукцию
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</a>
		</div>
		<canvas class="about__blur" aria-hidden="true"></canvas>
		<img src="/wp-content/uploads/2026/05/output.webp" alt="" class="about__image">
	</div>
	<div class="catalog container grid-12">
		<h2 class="catalog__title h2">Каталог продукции</h2>
		<div class="catalog__inner">
			<a href="#" class="button-l button-txt _white">
				Вся продукция
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</a>
			<div class="dropdown">
				<button class="dropdown__title">
					Каталог, PDF
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M16 10L12 14L8 10" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</button>
				<div class="dropdown__content">
					<a href="#" class="dropdown__content__item" download>
						Скачать
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M12 10V16M9 14L12 16L15 14M3 6V16.8C3 17.9201 3 18.4798 3.21799 18.9076C3.40973 19.2839 3.71547 19.5905 4.0918 19.7822C4.5192 20 5.07899 20 6.19691 20H17.8031C18.921 20 19.48 20 19.9074 19.7822C20.2837 19.5905 20.5905 19.2841 20.7822 18.9078C21.0002 18.48 21.0002 17.9199 21.0002 16.7998L21.0002 9.19978C21.0002 8.07967 21.0002 7.51962 20.7822 7.0918C20.5905 6.71547 20.2839 6.40973 19.9076 6.21799C19.4798 6 18.9201 6 17.8 6H12M3 6H12M3 6C3 4.89543 3.89543 4 5 4H8.67452C9.1637 4 9.40886 4 9.63904 4.05526C9.84311 4.10425 10.0379 4.18526 10.2168 4.29492C10.4186 4.41857 10.5918 4.59182 10.9375 4.9375L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</a>
					<hr class="dropdown__content__hr">
					<a href="#" class="dropdown__content__item">
						Смотреть
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M3.58631 13.7788C5.36575 15.5478 8.46904 17.9999 11.9997 17.9999C15.5303 17.9999 18.633 15.5478 20.4125 13.7788C20.8818 13.3123 21.1172 13.0782 21.2667 12.6201C21.3733 12.2933 21.3733 11.7067 21.2667 11.3799C21.1172 10.9218 20.8818 10.6877 20.4125 10.2211C18.633 8.45208 15.5303 6 11.9997 6C8.46904 6 5.36574 8.45208 3.58631 10.2211C3.11665 10.688 2.8818 10.9216 2.73231 11.3799C2.62569 11.7067 2.62569 12.2933 2.73231 12.6201C2.8818 13.0784 3.11665 13.3119 3.58631 13.7788Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M9.99951 12C9.99951 13.1046 10.8949 14 11.9995 14C13.1041 14 13.9995 13.1046 13.9995 12C13.9995 10.8954 13.1041 10 11.9995 10C10.8949 10 9.99951 10.8954 9.99951 12Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</a>
				</div>
			</div>
		</div>
		<div class="catalog__list grid-12">
			<div class="product-card">
				<div class="product-card__content">
					<h2 class="product-card__content__title p1">karniz P45</h2>
					<div class="product-card__content__inner">
						<div class="product-card__content__tag button-txt _green">NEW</div>
						<div class="product-card__content__tag button-txt _border">Карнизные</div>
					</div>
					<img src="/wp-content/uploads/2026/05/Img.png" alt="" class="product-card__content__image">
				</div>
				<a href="#" class="product-card__link button-txt">
					Подробнее
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
			</div>
		</div>
	</div>
	<div class="system container grid-12">
		<div class="system__inner">
			<h3 class="system__title h2">целостная система решений для всего объекта — Каждое решение в линейке усиливает другое</h3>
			<div class="system__buttons">
				<a href="#" class="button-l button-txt _green">
					Стать дилером
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
				<a href="#" class="button-l button-txt _black">
					Смотреть продукцию
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
			</div>
		</div>
		<div class="system__list">
			<div class="system__item">
				<h4 class="system__item__title p1">Единый узел стыковки</h4>
				<p class="system__item__description p1">В основе всей линейки — единый конструктивный узел. Любой профиль BORZZ точно стыкуется с любым другим.</p>
				<a href="#" class="system__item__link button-txt">
					Смотреть полезные материалы
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
			</div>
			<div class="system__item">
				<h4 class="system__item__title p1">Единый узел стыковки</h4>
				<p class="system__item__description p1">В основе всей линейки — единый конструктивный узел. Любой профиль BORZZ точно стыкуется с любым другим.</p>
				<a href="#" class="system__item__link button-txt">
					Смотреть полезные материалы
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
			</div>
			<div class="system__item">
				<h4 class="system__item__title p1">Единый узел стыковки</h4>
				<p class="system__item__description p1">В основе всей линейки — единый конструктивный узел. Любой профиль BORZZ точно стыкуется с любым другим.</p>
				<a href="#" class="system__item__link button-txt">
					Смотреть полезные материалы
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
			</div>
			<div class="system__item">
				<h4 class="system__item__title p1">Единый узел стыковки</h4>
				<p class="system__item__description p1">В основе всей линейки — единый конструктивный узел. Любой профиль BORZZ точно стыкуется с любым другим.</p>
				<a href="#" class="system__item__link button-txt">
					Смотреть полезные материалы
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
			</div>
			<div class="system__item">
				<h4 class="system__item__title p1">Единый узел стыковки</h4>
				<p class="system__item__description p1">В основе всей линейки — единый конструктивный узел. Любой профиль BORZZ точно стыкуется с любым другим.</p>
				<a href="#" class="system__item__link button-txt">
					Смотреть полезные материалы
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
			</div>
			<div class="system__item">
				<h4 class="system__item__title p1">Единый узел стыковки</h4>
				<p class="system__item__description p1">В основе всей линейки — единый конструктивный узел. Любой профиль BORZZ точно стыкуется с любым другим.</p>
				<a href="#" class="system__item__link button-txt">
					Смотреть полезные материалы
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
			</div>
		</div>
		<img src="/wp-content/uploads/2026/05/output12.webp" alt="" class="system__image">
	</div>
	<div class="documentation container grid-12">
		<h2 class="documentation__title h2">Для монтажников, дилеров и специалистов потолочного рынка</h2>
		<div class="documentation__list">
			<div class="documentation__item">
				<img src="" alt="" class="documentation__item__image">
				<div class="documentation__item__content">
					<div class="documentation__item__content__inner">
						<h3 class="documentation__item__content__title h3">Монтажникам</h3>
						<p class="documentation__item__content__description p1">Всё что нужно для работы с BORZZ — в разделе для мастеров. Скачивай документацию, смотри видео, приходи на мастер-класс.</p>
						<div class="documentation__item__content__buttons">
							<a href="#" class="button-l button-txt _green">
								Обучение
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</a>
							<a href="#" class="button-l button-txt _black">
								Полезные материалы
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</a>
						</div>
					</div>
					<div class="documentation__item__content__list">
						<div class="documentation__item__content__item">
							<h5 class="documentation__item__content__item__title p2">Технологические карты</h5>
							<div class="documentation__item__content__item__tag button-txt">PDF</div>
							<div class="documentation__item__content__item__description p2">Стабильный доступ к продукции и понятные условия для регулярной работы.</div>
						</div>
						<div class="documentation__item__content__item">
							<h5 class="documentation__item__content__item__title p2">Технологические карты</h5>
							<div class="documentation__item__content__item__tag button-txt">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M9.79561 6.23885L10.8952 5.11942C11.5 4.50376 12.021 4 12.0531 4C12.0852 4 13.0172 4.91969 14.1244 6.04381L16.1374 8.08762L15.0887 9.14672C14.5119 9.72926 14.04 10.2447 14.04 10.292C14.04 10.3394 15.0194 10.3782 16.2164 10.3782H18.3928L19.1964 11.1877L20 11.9973L16.0558 15.9987L12.1117 20L10.9791 18.8553L9.84659 17.7106L11.8594 15.6669L13.8723 13.6232H8.93615H4V12.0007V10.3782H8.69243C12.8866 10.3782 13.3921 10.3592 13.4525 10.1997C13.5006 10.0726 12.983 9.4757 11.6579 8.12991L9.79561 6.23885Z" fill="white"/>
								</svg>
							</div>
							<a href="#" class="documentation__item__content__item__link button-txt">
								полезные материалы
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</a>
						</div>
					</div>
				</div>
			</div>
			<div class="documentation__item">
				<img src="" alt="" class="documentation__item__image">
				<div class="documentation__item__content">
					<div class="documentation__item__content__inner">
						<h3 class="documentation__item__content__title h3">Монтажникам</h3>
						<p class="documentation__item__content__description p1">Всё что нужно для работы с BORZZ — в разделе для мастеров. Скачивай документацию, смотри видео, приходи на мастер-класс.</p>
						<div class="documentation__item__content__buttons">
							<a href="#" class="button-l button-txt _green">
								Обучение
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</a>
							<a href="#" class="button-l button-txt _black">
								Полезные материалы
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</a>
						</div>
					</div>
					<div class="documentation__item__content__list">
						<div class="documentation__item__content__item">
							<h5 class="documentation__item__content__item__title p2">Технологические карты</h5>
							<div class="documentation__item__content__item__tag button-txt">PDF</div>
							<div class="documentation__item__content__item__description p2">Стабильный доступ к продукции и понятные условия для регулярной работы.</div>
						</div>
						<div class="documentation__item__content__item">
							<h5 class="documentation__item__content__item__title p2">Технологические карты</h5>
							<div class="documentation__item__content__item__tag button-txt">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M9.79561 6.23885L10.8952 5.11942C11.5 4.50376 12.021 4 12.0531 4C12.0852 4 13.0172 4.91969 14.1244 6.04381L16.1374 8.08762L15.0887 9.14672C14.5119 9.72926 14.04 10.2447 14.04 10.292C14.04 10.3394 15.0194 10.3782 16.2164 10.3782H18.3928L19.1964 11.1877L20 11.9973L16.0558 15.9987L12.1117 20L10.9791 18.8553L9.84659 17.7106L11.8594 15.6669L13.8723 13.6232H8.93615H4V12.0007V10.3782H8.69243C12.8866 10.3782 13.3921 10.3592 13.4525 10.1997C13.5006 10.0726 12.983 9.4757 11.6579 8.12991L9.79561 6.23885Z" fill="white"/>
								</svg>
							</div>
							<a href="#" class="documentation__item__content__item__link button-txt">
								полезные материалы
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="news container grid-12">
		<h3 class="news__title h2">Актуальные новости, новые решения  и ключевые события компании</h3>
		<div class="news__list grid-12">
			<div class="news-item">
				<img src="" alt="" class="news-item__image">
				<h4 class="news-item__title p1">Система единых линий в интерьере</h4>
				<p class="news-item__description p2">30 апреля 2026</p>
				<a href="#" class="news-item__link button-txt">
					Читать
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
			</div>
			<div class="news-item">
				<img src="" alt="" class="news-item__image">
				<h4 class="news-item__title p1">Система единых линий в интерьере</h4>
				<p class="news-item__description p2">30 апреля 2026</p>
				<a href="#" class="news-item__link button-txt">
					Читать
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
			</div>
			<div class="news-item">
				<img src="" alt="" class="news-item__image">
				<h4 class="news-item__title p1">Система единых линий в интерьере</h4>
				<p class="news-item__description p2">30 апреля 2026</p>
				<a href="#" class="news-item__link button-txt">
					Читать
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
			</div>
		</div>
		<div class="news__line">
			<div class="news__line__item grid-12">
				<h4 class="news__line__item__title p1">Компания представила обновленную линейку систем</h4>
				<p class="news__line__item__description p2">Февраль, 2026</p>
				<a href="#" class="news__line__item__link button-txt">
					Читать
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
			</div>
			<div class="news__line__item grid-12">
				<h4 class="news__line__item__title p1">Компания представила обновленную линейку систем</h4>
				<p class="news__line__item__description p2">Февраль, 2026</p>
				<a href="#" class="news__line__item__link button-txt">
					Читать
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
			</div>
		</div>
		<a href="" class="news-more button-txt">
			Смотреть все
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</a>
	</div>
	<div class="community">
		<canvas class="community__blur" aria-hidden="true" width="3017" height="2615"></canvas>
		<div class="community__marquee">
			<div class="community__marquee__inner">
				<svg class="community__marquee__item" width="4024" height="349" viewBox="0 0 4024 349" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M511.629 349V0H882.532C900.713 0 917.304 3.23148 932.304 9.69444C947.758 16.1574 960.03 24.8824 969.121 35.8694C978.666 46.5333 983.439 58.4898 983.439 71.7389V137.176C983.439 141.377 982.984 145.417 982.075 149.294C981.621 152.849 980.485 156.242 978.666 159.474C985.484 165.613 991.166 172.723 995.712 180.801C1000.26 188.88 1002.53 196.959 1002.53 205.037V277.261C1002.53 290.187 997.757 302.143 988.212 313.131C979.121 324.118 966.848 332.843 951.394 339.306C936.394 345.768 919.577 349 900.94 349H511.629ZM617.309 273.383H895.486V209.4H617.309V273.383ZM617.309 133.783H876.395V75.6167H617.309V133.783Z" fill="#212121"/>
					<path d="M1121.87 349C1103.69 349 1086.87 345.768 1071.41 339.306C1055.96 332.843 1043.69 324.118 1034.6 313.131C1025.51 302.143 1020.96 290.187 1020.96 277.261V71.7389C1020.96 58.4898 1025.51 46.5333 1034.6 35.8694C1043.69 24.8824 1055.96 16.1574 1071.41 9.69444C1086.87 3.23148 1103.69 0 1121.87 0H1410.95C1429.13 0 1445.73 3.23148 1460.73 9.69444C1476.18 16.1574 1488.45 24.8824 1497.54 35.8694C1507.09 46.5333 1511.86 58.4898 1511.86 71.7389V277.261C1511.86 290.187 1507.09 302.143 1497.54 313.131C1488.45 324.118 1476.18 332.843 1460.73 339.306C1445.73 345.768 1429.13 349 1410.95 349H1121.87ZM1126.64 273.383H1404.82V75.6167H1126.64V273.383Z" fill="#212121"/>
					<path d="M1913.53 349L1771.03 228.304H1909.44L2022.62 323.31V349H1913.53ZM1532.4 349V0H1921.71C1940.35 0 1957.17 3.7162 1972.17 10.1792C1987.62 16.6421 1999.89 25.3671 2008.98 36.3542C2018.53 47.3412 2023.3 59.2977 2023.3 72.2236V162.382C2023.3 175.308 2018.53 187.264 2008.98 198.251C1999.89 209.238 1987.62 217.963 1972.17 224.426C1957.17 230.889 1940.35 234.121 1921.71 234.121L1638.08 234.606V349H1532.4ZM1638.08 158.504H1916.26V75.6167H1638.08V158.504Z" fill="#212121"/>
					<path d="M2042.86 81.3731V0H2524.07V81.3731L2429.88 175.404H2296.77L2390.96 81.3731H2042.86Z" fill="#212121"/>
					<path d="M2524.07 267.627V349H2042.86V267.627L2140.6 173.596H2273.71L2179.52 267.627H2524.07Z" fill="#212121"/>
					<path d="M2543.98 81.3731V0H3025.2V81.3731L2931 175.404H2797.9L2892.09 81.3731H2543.98Z" fill="#212121"/>
					<path d="M3025.2 267.627V349H2543.98V267.627L2641.73 173.596H2774.84L2680.64 267.627H3025.2Z" fill="#212121"/>
					<path d="M100.907 349C82.7259 349 65.908 345.768 50.4537 339.306C34.9995 332.843 22.7269 324.118 13.6362 313.131C4.54539 302.143 0 290.187 0 277.261V71.7389C0 58.4898 4.54539 46.5333 13.6362 35.8694C22.7269 24.8824 34.9995 16.1574 50.4537 9.69444C65.908 3.23148 82.7259 0 100.907 0H389.994C408.175 0 424.766 3.23148 439.766 9.69444C455.22 16.1574 467.492 24.8824 476.583 35.8694C486.128 46.5333 490.901 58.4898 490.901 71.7389V277.261C490.901 290.187 486.128 302.143 476.583 313.131C467.492 324.118 455.22 332.843 439.766 339.306C424.766 345.768 408.175 349 389.994 349H100.907ZM105.68 273.383H383.857V75.6167H105.68V273.383Z" fill="#212121"/>
					<path d="M3045.41 348.168V0H3524.55V75.4364H3158.53V136.366H3453.22V211.802H3158.53V272.732H3524.55V348.168H3045.41Z" fill="#212121"/>
					<path d="M3544.86 348.168V0H3648V272.836H4024V348.168H3544.86Z" fill="#212121"/>
				</svg>
				<svg class="community__marquee__item" width="4024" height="349" viewBox="0 0 4024 349" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M511.629 349V0H882.532C900.713 0 917.304 3.23148 932.304 9.69444C947.758 16.1574 960.03 24.8824 969.121 35.8694C978.666 46.5333 983.439 58.4898 983.439 71.7389V137.176C983.439 141.377 982.984 145.417 982.075 149.294C981.621 152.849 980.485 156.242 978.666 159.474C985.484 165.613 991.166 172.723 995.712 180.801C1000.26 188.88 1002.53 196.959 1002.53 205.037V277.261C1002.53 290.187 997.757 302.143 988.212 313.131C979.121 324.118 966.848 332.843 951.394 339.306C936.394 345.768 919.577 349 900.94 349H511.629ZM617.309 273.383H895.486V209.4H617.309V273.383ZM617.309 133.783H876.395V75.6167H617.309V133.783Z" fill="#212121"/>
					<path d="M1121.87 349C1103.69 349 1086.87 345.768 1071.41 339.306C1055.96 332.843 1043.69 324.118 1034.6 313.131C1025.51 302.143 1020.96 290.187 1020.96 277.261V71.7389C1020.96 58.4898 1025.51 46.5333 1034.6 35.8694C1043.69 24.8824 1055.96 16.1574 1071.41 9.69444C1086.87 3.23148 1103.69 0 1121.87 0H1410.95C1429.13 0 1445.73 3.23148 1460.73 9.69444C1476.18 16.1574 1488.45 24.8824 1497.54 35.8694C1507.09 46.5333 1511.86 58.4898 1511.86 71.7389V277.261C1511.86 290.187 1507.09 302.143 1497.54 313.131C1488.45 324.118 1476.18 332.843 1460.73 339.306C1445.73 345.768 1429.13 349 1410.95 349H1121.87ZM1126.64 273.383H1404.82V75.6167H1126.64V273.383Z" fill="#212121"/>
					<path d="M1913.53 349L1771.03 228.304H1909.44L2022.62 323.31V349H1913.53ZM1532.4 349V0H1921.71C1940.35 0 1957.17 3.7162 1972.17 10.1792C1987.62 16.6421 1999.89 25.3671 2008.98 36.3542C2018.53 47.3412 2023.3 59.2977 2023.3 72.2236V162.382C2023.3 175.308 2018.53 187.264 2008.98 198.251C1999.89 209.238 1987.62 217.963 1972.17 224.426C1957.17 230.889 1940.35 234.121 1921.71 234.121L1638.08 234.606V349H1532.4ZM1638.08 158.504H1916.26V75.6167H1638.08V158.504Z" fill="#212121"/>
					<path d="M2042.86 81.3731V0H2524.07V81.3731L2429.88 175.404H2296.77L2390.96 81.3731H2042.86Z" fill="#212121"/>
					<path d="M2524.07 267.627V349H2042.86V267.627L2140.6 173.596H2273.71L2179.52 267.627H2524.07Z" fill="#212121"/>
					<path d="M2543.98 81.3731V0H3025.2V81.3731L2931 175.404H2797.9L2892.09 81.3731H2543.98Z" fill="#212121"/>
					<path d="M3025.2 267.627V349H2543.98V267.627L2641.73 173.596H2774.84L2680.64 267.627H3025.2Z" fill="#212121"/>
					<path d="M100.907 349C82.7259 349 65.908 345.768 50.4537 339.306C34.9995 332.843 22.7269 324.118 13.6362 313.131C4.54539 302.143 0 290.187 0 277.261V71.7389C0 58.4898 4.54539 46.5333 13.6362 35.8694C22.7269 24.8824 34.9995 16.1574 50.4537 9.69444C65.908 3.23148 82.7259 0 100.907 0H389.994C408.175 0 424.766 3.23148 439.766 9.69444C455.22 16.1574 467.492 24.8824 476.583 35.8694C486.128 46.5333 490.901 58.4898 490.901 71.7389V277.261C490.901 290.187 486.128 302.143 476.583 313.131C467.492 324.118 455.22 332.843 439.766 339.306C424.766 345.768 408.175 349 389.994 349H100.907ZM105.68 273.383H383.857V75.6167H105.68V273.383Z" fill="#212121"/>
					<path d="M3045.41 348.168V0H3524.55V75.4364H3158.53V136.366H3453.22V211.802H3158.53V272.732H3524.55V348.168H3045.41Z" fill="#212121"/>
					<path d="M3544.86 348.168V0H3648V272.836H4024V348.168H3544.86Z" fill="#212121"/>
				</svg>
			</div>
		</div>
		<div class="community__content">
			<h3 class="community__content__title h2">Сообщество тех, кто борзеет на профильных системах BORZZ</h3>
			<p class="community__content__description p1">Мастера которые выбирают BORZZ, лучшие условия и живую профессиональную среду.</p>
			<a href="#" class="button-l button-txt _white" target="_blank">
				Вступить в сообщество
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path fill-rule="evenodd" clip-rule="evenodd" d="M5.89368 11.7354C9.38334 10.1831 11.7103 9.15967 12.8746 8.66521C16.199 7.25343 16.8897 7.00818 17.34 7.00009C17.439 6.99831 17.6604 7.02336 17.8038 7.14219C17.9249 7.24252 17.9583 7.37805 17.9742 7.47318C17.9901 7.56831 18.01 7.785 17.9942 7.95433C17.8141 9.88695 17.0346 14.5769 16.638 16.7415C16.4702 17.6574 16.1398 17.9645 15.8199 17.9945C15.1248 18.0599 14.5969 17.5255 13.9236 17.0749C12.8701 16.3697 12.2749 15.9308 11.2522 15.2427C10.0703 14.4475 10.8365 14.0104 11.51 13.2961C11.6863 13.1092 14.7492 10.2647 14.8084 10.0067C14.8159 9.9744 14.8227 9.85411 14.7527 9.79059C14.6828 9.72707 14.5794 9.74879 14.5049 9.76606C14.3992 9.79055 12.7162 10.9264 9.45566 13.1736C8.97792 13.5085 8.54521 13.6717 8.1575 13.6632C7.73009 13.6538 6.90793 13.4164 6.29673 13.2136C5.54708 12.9648 4.95127 12.8332 5.00315 12.4107C5.03017 12.1906 5.32702 11.9655 5.89368 11.7354Z" fill="#0B0B0B"/>
				</svg>
			</a>
		</div>
	</div>
	<div class="merch container grid-12">
		<p class="merch__sub-title p2">Наш мерч</p>
		<div class="merch__content">
			<h3 class="merch__content__title h2">BORZZ WEAR  — для тех, кто оборзел</h3>
			<p class="merch__content__description p2">Одежда и аксессуары BORZZ для работы и команды. Фирменный стиль бренда — в повседневном использовании.</p>
			<a href="#" class="button-l button-txt _white">
				Перейти в каталог
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
				</svg>
			</a>
		</div>
		<canvas class="merch__blur" aria-hidden="true" width="3017" height="2615"></canvas>
		<div class="merch-list grid-12">
			<div class="merch__item">
				<img src="" alt="" class="merch__item__image">
				<div class="merch__item__content">
					<h4 class="merch__item__content__title p1">Футболка</h4>
					<p class="merch__item__content__description p2">
						100% хлопок 
						<svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect width="4" height="4" rx="1" fill="#B3B3B3"/>
						</svg>
						2000 рублей
					</p>
					<a href="" class="merch__item__content__link button-txt">
						Написать в телеграм
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</a>
				</div>
			</div>
			<div class="merch__item">
				<img src="" alt="" class="merch__item__image">
				<div class="merch__item__content">
					<h4 class="merch__item__content__title p1">Футболка</h4>
					<p class="merch__item__content__description p2">
						100% хлопок 
						<svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect width="4" height="4" rx="1" fill="#B3B3B3"/>
						</svg>
						2000 рублей
					</p>
					<a href="" class="merch__item__content__link button-txt">
						Написать в телеграм
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</a>
				</div>
			</div>
			<div class="merch__item">
				<img src="" alt="" class="merch__item__image">
				<div class="merch__item__content">
					<h4 class="merch__item__content__title p1">Футболка</h4>
					<p class="merch__item__content__description p2">
						100% хлопок 
						<svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect width="4" height="4" rx="1" fill="#B3B3B3"/>
						</svg>
						2000 рублей
					</p>
					<a href="" class="merch__item__content__link button-txt">
						Написать в телеграм
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</a>
				</div>
			</div>
			<div class="merch__item">
				<img src="" alt="" class="merch__item__image">
				<div class="merch__item__content">
					<h4 class="merch__item__content__title p1">Футболка</h4>
					<p class="merch__item__content__description p2">
						100% хлопок 
						<svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect width="4" height="4" rx="1" fill="#B3B3B3"/>
						</svg>
						2000 рублей
					</p>
					<a href="" class="merch__item__content__link button-txt">
						Написать в телеграм
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</a>
				</div>
			</div>
			<div class="merch__item">
				<img src="" alt="" class="merch__item__image">
				<div class="merch__item__content">
					<h4 class="merch__item__content__title p1">Футболка</h4>
					<p class="merch__item__content__description p2">
						100% хлопок 
						<svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect width="4" height="4" rx="1" fill="#B3B3B3"/>
						</svg>
						2000 рублей
					</p>
					<a href="" class="merch__item__content__link button-txt">
						Написать в телеграм
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</a>
				</div>
			</div>
			<div class="merch__item">
				<img src="" alt="" class="merch__item__image">
				<div class="merch__item__content">
					<h4 class="merch__item__content__title p1">Футболка</h4>
					<p class="merch__item__content__description p2">
						100% хлопок 
						<svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect width="4" height="4" rx="1" fill="#B3B3B3"/>
						</svg>
						2000 рублей
					</p>
					<a href="" class="merch__item__content__link button-txt">
						Написать в телеграм
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</a>
				</div>
			</div>
			<div class="merch__item">
				<img src="" alt="" class="merch__item__image">
				<div class="merch__item__content">
					<h4 class="merch__item__content__title p1">Футболка</h4>
					<p class="merch__item__content__description p2">
						100% хлопок 
						<svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect width="4" height="4" rx="1" fill="#B3B3B3"/>
						</svg>
						2000 рублей
					</p>
					<a href="" class="merch__item__content__link button-txt">
						Написать в телеграм
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10 8L14 12L10 16" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</a>
				</div>
			</div>
		</div>
	</div>
</main>
<?php
get_footer();
