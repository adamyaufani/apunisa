<?php
/**
 * Running text event. Isinya event yang belum lewat; bila tidak ada, barisnya tidak tampil.
 */
defined( 'ABSPATH' ) || exit;
$where = apu( 'ticker_tampil' );
if ( 'tidak' === $where || ( 'beranda' === $where && ! is_front_page() ) ) {
	return;
}
$events = array_map( function ( $p ) {
	return array( 'title' => get_the_title( $p ), 'url' => get_permalink( $p ), 'iso' => apu_meta( 'acara', $p->ID ), 'date' => apu_event_date( $p->ID ) );
}, apu_event_query( 'datang', 8 )->posts );
if ( ! $events ) {
	return;
}
// Satu putaran harus lebih lebar dari layar, jadi daftar pendek diulang. Salinannya disembunyikan dari pembaca layar.
$n    = count( $events );
$half = $n * (int) ceil( 8 / $n );
$len  = 0;
foreach ( $events as $e ) {
	$len += mb_strlen( $e['title'] . $e['date'] ) + 8;
}
?>
<section class="ticker" aria-label="Event">
  <div class="ticker-view">
    <ul style="--dur:<?php echo (int) max( 30, $len * $half / $n / 7 ); ?>s">
      <?php for ( $i = 0; $i < $half * 2; $i++ ) : $e = $events[ $i % $n ]; ?>
      <li<?php echo $i >= $n ? ' aria-hidden="true"' : ''; ?>><a href="<?php echo esc_url( $e['url'] ); ?>"<?php echo $i >= $n ? ' tabindex="-1"' : ''; ?>><time datetime="<?php echo esc_attr( $e['iso'] ); ?>"><?php echo esc_html( $e['date'] ); ?></time><?php echo esc_html( $e['title'] ); ?></a></li>
      <?php endfor; ?>
    </ul>
  </div>
  <button type="button" class="ticker-pause" aria-pressed="false" aria-label="Hentikan teks berjalan" hidden><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path class="p1" d="M7 5h3.500v14H7zM13.500 5H17v14h-3.500z"/><path class="p2" d="M8 5l11 7-11 7z"/></svg></button>
</section>
