<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="sr-only" for="s-<?php echo esc_attr( wp_rand( 100, 999 ) ); ?>">Meklēt</label>
	<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Meklēt rakstos…">
	<button class="btn btn-line" type="submit">Meklēt</button>
</form>
