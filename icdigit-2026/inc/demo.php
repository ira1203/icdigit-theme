<?php
/**
 * [icd_site_demo]: visitors pick a field, colour and style and see a sample site change live.
 */
defined( 'ABSPATH' ) || exit;

/** Colour palettes: name, main, text on main, light background, dark, second gradient colour, light gradient colour. */
function icd_demo_palettes() {
	return array(
		'mandarin' => array( 'מנדרינה', '#ff7a3d', '#3a1405', '#fff3ea', '#3a1405', '#ffb92e', '#ff5a4e' ),
		'aqua'     => array( 'אקווה', '#2cc5cf', '#06323a', '#e6f9f8', '#07333d', '#7be8b0', '#18a0e0' ),
		'blue'     => array( 'כחול זוהר', '#3b4ef0', '#ffffff', '#eef0ff', '#131a4d', '#8a3ffc', '#38b6ff' ),
		'berry'    => array( 'פטל', '#cf1f5f', '#ffffff', '#fdf0f4', '#3f0a22', '#8a1a6b', '#ff6a8f' ),
		'emerald'  => array( 'אמרלד', '#0b7d5c', '#ffffff', '#e9f7f1', '#07332c', '#0a5663', '#3fdc9c' ),
		'violet'   => array( 'סגול עמוק', '#6a28d0', '#ffffff', '#f4effe', '#210a4a', '#37128a', '#c07bff' ),
	);
}

/** Sample sites. Card: name, line, price or action. "color" is the palette that opens with the field. */
function icd_demo_sites() {
	return array(
		'shop'    => array(
			'label' => 'חנות',
			'color' => 'mandarin',
			'note'  => 'משלוח והרכבה חינם עד הבית',
			'nav'   => array( 'אופניים', 'אביזרים', 'ביגוד', 'סדנה' ),
			'act'   => 'cart',
			'title' => 'אופניים שכיף לצאת איתם לעיר',
			'text'  => 'דגמים קלים לנסיעה יומיומית, עם שירות מלא בסדנה.',
			'cta'   => 'לכל האופניים',
			'head'  => 'אביזרים לרכיבה',
			'more'  => 'לכל המוצרים',
			'cards' => array( array( 'תיק גב לרוכבים', 'עמיד במים', '289 ₪' ), array( 'כובע צמר', 'סריגה עבה', '79 ₪' ), array( 'כובע מצחייה', '4 צבעים', '89 ₪' ), array( 'גרביים חמים', 'כותנה וצמר', '49 ₪' ) ),
			'facts' => array( 'משלוח עד 3 ימי עסקים', 'החלפה תוך 14 יום', 'תשלום מאובטח' ),
		),
		'food'    => array(
			'label' => 'מסעדה',
			'color' => 'emerald',
			'wide'  => true,
			'nav'   => array( 'תפריט', 'אירועים', 'משלוחים', 'איך מגיעים' ),
			'act'   => 'הזמנת שולחן',
			'title' => 'ארוחת ערב שמתחילה בשוק',
			'text'  => 'תפריט עונתי, מטבח פתוח ויין מיקבים קטנים.',
			'cta'   => 'הזמנת שולחן',
			'head'  => 'מהתפריט',
			'more'  => 'לתפריט המלא',
			'cards' => array( array( 'פלטת ירקות וגבינות', 'לשניים', '78 ₪' ), array( 'סלמון ותרד במחבת', 'עם רוטב שמנת', '112 ₪' ), array( 'ארטיק שוקולד ואגוזים', 'קינוח הבית', '38 ₪' ), array( 'תבשיל חומוס ואורז', 'טבעוני', '64 ₪' ) ),
			'facts' => array( 'פתוח כל יום 12:00–23:00', 'חניה ליד המסעדה', 'אירועים עד 60 איש' ),
		),
		'consult' => array(
			'label' => 'ייעוץ',
			'color' => 'blue',
			'nav'   => array( 'שירותים', 'אודות', 'מאמרים', 'צור קשר' ),
			'act'   => 'תיאום שיחה',
			'title' => 'להחליט נכון, עם מישהי שמכירה את המספרים',
			'text'  => 'ייעוץ עסקי ופיננסי לעסקים קטנים ולעצמאים.',
			'cta'   => 'לשיחת היכרות',
			'head'  => 'במה אפשר לעזור',
			'more'  => 'לכל השירותים',
			'cards' => array( array( 'תוכנית עסקית', 'יעדים, תקציב ולוח זמנים', 'לפרטים' ), array( 'ייעוץ פיננסי', 'תזרים, תמחור ורווחיות', 'לפרטים' ), array( 'ליווי חודשי', 'פגישה קבועה ומשימות', 'לפרטים' ), array( 'פיתוח מנהלים', 'אימון אישי למנהלים', 'לפרטים' ) ),
			'facts' => array( 'שיחה ראשונה ללא עלות', 'פגישות בזום או במשרד', 'תשובה תוך יום עסקים' ),
		),
		'travel'  => array(
			'label' => 'טיולים',
			'color' => 'aqua',
			'wide'  => true,
			'nav'   => array( 'יעדים', 'טיולים מאורגנים', 'משפחות', 'מגזין' ),
			'act'   => 'האזור האישי',
			'title' => 'הטיול הבא מתחיל כאן',
			'text'  => 'קבוצות קטנות, מדריכים מקומיים ומסלולים שלא מוצאים לבד.',
			'cta'   => 'חיפוש טיול',
			'find'  => array( array( 'יעד', 'צפון איטליה' ), array( 'מתי', 'אפריל' ), array( 'כמה', '2 מטיילים' ) ),
			'head'  => 'יוצאים בקרוב',
			'more'  => 'לכל הטיולים',
			'cards' => array( array( 'כבישי חוף וצוקים', '8 ימים', 'מ־1,490 €' ), array( 'איים ומים טורקיז', '10 ימים', 'מ־1,850 €' ), array( 'הרים ואגמים', '7 ימים', 'מ־1,290 €' ), array( 'כפרים על המים', '12 ימים', 'מ־2,100 €' ) ),
			'facts' => array( 'ביטול חינם עד 30 יום', 'מדריך דובר עברית', 'ליווי 24/7 בטיול' ),
		),
		'clinic'  => array(
			'label' => 'קליניקה',
			'color' => 'berry',
			'nav'   => array( 'טיפולים', 'מוצרים', 'הצוות', 'שאלות' ),
			'act'   => 'קביעת תור',
			'title' => 'העור שלך, בידיים טובות',
			'text'  => 'טיפולי פנים מותאמים אישית, אחרי אבחון מלא.',
			'cta'   => 'קביעת תור אונליין',
			'head'  => 'הטיפולים שלנו',
			'more'  => 'לכל הטיפולים',
			'cards' => array( array( 'טיפול פנים קלאסי', '60 דקות', '320 ₪' ), array( 'ניקוי עמוק', '45 דקות', '260 ₪' ), array( 'סרום ויטמינים', '30 דקות', '190 ₪' ), array( 'ערכה לבית', 'קרם וניקוי', '240 ₪' ) ),
			'facts' => array( 'אבחון ראשון ללא עלות', 'פתוח גם בערב', 'תזכורת לתור בוואטסאפ' ),
		),
		'hotel'   => array(
			'label' => 'מלון בוטיק',
			'color' => 'violet',
			'wide'  => true,
			'nav'   => array( 'חדרים', 'ספא', 'מסעדה', 'גלריה' ),
			'act'   => 'הזמנת חדר',
			'title' => 'להתעורר מול הים',
			'text'  => 'מלון בוטיק עם בריכה פרטית, ספא וארוחת בוקר עד הצהריים.',
			'cta'   => 'בדיקת זמינות',
			'find'  => array( array( 'כניסה', '14 במאי' ), array( 'יציאה', '17 במאי' ), array( 'אורחים', 'זוג' ) ),
			'head'  => 'חדרים וחוויות',
			'more'  => 'לכל החדרים',
			'cards' => array( array( 'סוויטה מול הים', 'מיטה זוגית ומרפסת', '1,450 ₪ ללילה' ), array( 'עיסוי זוגי', '60 דקות', '690 ₪' ), array( 'חדר ליד הבריכה', 'יציאה ישירה למים', '1,180 ₪ ללילה' ), array( 'ערב יין', 'כל יום חמישי', '160 ₪' ) ),
			'facts' => array( 'ביטול חינם עד 7 ימים', 'ארוחת בוקר כלולה', 'מבוגרים בלבד' ),
		),
	);
}

function icd_demo_radio( $name, $options, $class = '' ) {
	$out   = '<div class="opts ' . $class . '">';
	$first = true;
	foreach ( $options as $value => $o ) {
		$swatch = 'swatch' === $class;
		$out   .= sprintf(
			'<label%s><input type="radio" name="icd-%s" value="%s"%s%s><span>%s</span></label>',
			$swatch ? sprintf( ' style="--s:%s;--s2:%s;--s3:%s" title="%s"', esc_attr( $o[1] ), esc_attr( $o[5] ), esc_attr( $o[6] ), esc_attr( $o[0] ) ) : '',
			esc_attr( $name ),
			esc_attr( $value ),
			$first ? ' checked' : '',
			$swatch ? ' aria-label="' . esc_attr( $o[0] ) . '"' : '',
			$swatch ? '' : esc_html( $o )
		);
		$first  = false;
	}
	return $out . '</div>';
}

function icd_demo_site( $key, $s, $hidden ) {
	$img  = function ( $file, $w, $h, $small, $sizes ) {
		return sprintf( '<img src="%s" srcset="%s" sizes="%s" alt="" width="%d" height="%d" loading="lazy" decoding="async">', esc_url( get_theme_file_uri( "assets/demo/$file.webp" ) ), esc_attr( icd_srcset( "assets/demo/$file", $w, array( $small ) ) ), esc_attr( $sizes ), $w, $h );
	};
	$name = '<span data-k="name">העסק שלך</span>';
	$list = function ( $items, $tag ) {
		return "<$tag>" . implode( "</$tag><$tag>", array_map( 'esc_html', $items ) ) . "</$tag>";
	};
	ob_start();
	?>
<div class="mk<?php echo empty( $s['wide'] ) ? '' : ' is-wide'; ?>" data-site="<?php echo esc_attr( $key ); ?>" data-color="<?php echo esc_attr( $s['color'] ); ?>"<?php echo $hidden ? ' hidden' : ''; ?>>
	<?php if ( ! empty( $s['note'] ) ) : ?><div class="mk-note"><?php echo esc_html( $s['note'] ); ?></div><?php endif; ?>
	<div class="mk-top"><b><i class="mk-logo">לוגו</i><?php echo $name; // phpcs:ignore ?></b><span class="mk-nav"><?php echo $list( $s['nav'], 'span' ); // phpcs:ignore ?></span>
		<?php if ( 'cart' === $s['act'] ) : ?><span class="mk-icons"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.500"/><path d="m16 16 4.500 4.500"/></svg><span class="mk-cart"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 8h14l1 13H4zM8.500 8V6.500a3.500 3.500 0 0 1 7 0V8"/></svg><em>2</em></span></span>
		<?php else : ?><span class="mk-act"><?php echo esc_html( $s['act'] ); ?></span><?php endif; ?><i class="mk-burger"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg></i></div>
	<div class="mk-hero"><?php echo $img( $key, 1100, 825, 640, '(max-width: 899px) 92vw, ' . ( empty( $s['wide'] ) ? '450px' : '900px' ) ); // phpcs:ignore ?><div class="mk-copy"><strong><?php echo esc_html( $s['title'] ); ?></strong><p><?php echo esc_html( $s['text'] ); ?></p>
		<?php if ( empty( $s['find'] ) ) : ?><span class="mk-btn"><?php echo esc_html( $s['cta'] ); ?></span>
		<?php else : ?><div class="mk-find"><?php foreach ( $s['find'] as $f ) { printf( '<span><small>%s</small>%s</span>', esc_html( $f[0] ), esc_html( $f[1] ) ); } ?><span class="mk-btn"><?php echo esc_html( $s['cta'] ); ?></span></div><?php endif; ?></div></div>
	<div class="mk-sec"><div class="mk-head"><b><?php echo esc_html( $s['head'] ); ?></b><u><?php echo esc_html( $s['more'] ); ?></u></div><div class="mk-cards">
		<?php foreach ( $s['cards'] as $i => $c ) { echo '<div>' . $img( $key . '-' . ( $i + 1 ), 420, 480, 280, '190px' ) . sprintf( '<b>%s</b><span>%s</span><em>%s</em></div>', esc_html( $c[0] ), esc_html( $c[1] ), esc_html( $c[2] ) ); } // phpcs:ignore ?>
	</div></div>
	<div class="mk-facts"><?php echo $list( $s['facts'], 'span' ); // phpcs:ignore ?></div>
	<div class="mk-foot"><b><?php echo $name; // phpcs:ignore ?></b><span>03-5550123</span><span>© כל הזכויות שמורות</span></div>
</div>
	<?php
	return ob_get_clean();
}

add_shortcode( 'icd_site_demo', function () {
	$sites    = icd_demo_sites();
	$palettes = icd_demo_palettes();
	$css      = '';
	foreach ( $palettes as $k => $p ) {
		$css .= sprintf( '.demo[data-color=%s]{--c:%s;--on:%s;--tint:%s;--deep:%s;--c2:%s}', $k, $p[1], $p[2], $p[3], $p[4], $p[5] );
	}
	ob_start();
	?>
<div class="demo" data-device="desktop" data-look="clean" data-color="mandarin">
	<style><?php echo $css; // phpcs:ignore ?></style>
	<div class="demo-form">
		<fieldset><label class="lbl" for="icd-name">שם העסק</label><input type="text" id="icd-name" maxlength="28" placeholder="העסק שלך" autocomplete="organization"></fieldset>
		<fieldset><legend>תחום</legend><?php echo icd_demo_radio( 'type', wp_list_pluck( $sites, 'label' ), 'three' ); // phpcs:ignore ?></fieldset>
		<fieldset><legend>צבע</legend><?php echo icd_demo_radio( 'color', $palettes, 'swatch' ); // phpcs:ignore ?></fieldset>
		<fieldset><legend>סגנון</legend><?php echo icd_demo_radio( 'look', array( 'clean' => 'נקי', 'bold' => 'נועז', 'soft' => 'רך' ) ); // phpcs:ignore ?></fieldset>
		<div class="wp-block-button go"><a class="wp-block-button__link wp-element-button" href="/contact/" data-demo-go>קבלת הצעת מחיר</a></div>
		<p class="note">הבחירות שלך יופיעו בטופס יצירת הקשר, ואחזור אליך עם הצעה.</p>
	</div>
	<div class="demo-stage">
		<div class="demo-room">
			<div class="screen">
				<div class="mk-bar" aria-hidden="true"><i></i><i></i><i></i><span dir="ltr">www.your-business.co.il</span></div>
				<div class="mk-view" role="region" aria-label="אתר לדוגמה, אפשר לגלול בתוכו" tabindex="0"><?php
				$first = true;
				foreach ( $sites as $key => $s ) {
					echo icd_demo_site( $key, $s, ! $first ); // phpcs:ignore
					$first = false;
				}
				?></div>
			</div>
		</div>
		<?php echo icd_demo_radio( 'device', array( 'desktop' => 'מחשב', 'tablet' => 'טאבלט', 'phone' => 'נייד' ) ); // phpcs:ignore ?>
	</div>
</div>
	<?php
	return preg_replace( '/>\s+</', '><', trim( ob_get_clean() ) );
} );
