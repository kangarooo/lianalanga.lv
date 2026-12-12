<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="sr-only" for="s-<?php echo esc_attr( wp_rand( 100, 999 ) ); ?>"><?php echo esc_html( ll_t( 'Meklēt' ) ); ?></label>
	<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( ll_t( 'Meklēt rakstos…' ) ); ?>"><?php if ( ll_is_en() && ! ll_polylang() ) : ?><input type="hidden" name="lang" value="en"><?php endif; ?>
	<button class="btn btn-line" type="submit"><?php echo esc_html( ll_t( 'Meklēt' ) ); ?></button>
</form>
