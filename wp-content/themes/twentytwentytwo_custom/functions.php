<?php
/**
 * Twenty Twenty-Two functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_Two
 * @since Twenty Twenty-Two 1.0
 */

if ( ! function_exists( 'twentytwentytwo_support' ) ) :

	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * @since Twenty Twenty-Two 1.0
	 *
	 * @return void
	 */
	function twentytwentytwo_support() {

		// Add support for block styles.
		add_theme_support( 'wp-block-styles' );

		// Enqueue editor styles.
		add_editor_style( 'style.css' );
	}

endif;

add_action( 'after_setup_theme', 'twentytwentytwo_support' );

if ( ! function_exists( 'twentytwentytwo_styles' ) ) :

	/**
	 * Enqueue styles.
	 *
	 * @since Twenty Twenty-Two 1.0
	 *
	 * @return void
	 */
	function twentytwentytwo_styles() {
		// Register theme stylesheet.
		$theme_version = wp_get_theme()->get( 'Version' );

		$version_string = is_string( $theme_version ) ? $theme_version : false;
		wp_register_style(
			'twentytwentytwo-style',
			get_template_directory_uri() . '/style.css',
			array(),
			$version_string
		);

		// Enqueue theme stylesheet.
		wp_enqueue_style( 'twentytwentytwo-style' );
	}

endif;

add_action( 'wp_enqueue_scripts', 'twentytwentytwo_styles' );

// Add block patterns.
require get_template_directory() . '/inc/block-patterns.php';

// -----------------------------
// Создание таблицы для статистики
// -----------------------------
function ab_test_create_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'ab_test_stats';
    $charset_collate = $wpdb->get_charset_collate();

    if($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            variant varchar(1) NOT NULL,
            event_type varchar(10) NOT NULL,
            user_hash varchar(32) NOT NULL,
            timestamp datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id),
            KEY variant_event (variant, event_type),
            KEY user_hash (user_hash)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
}

add_action('after_switch_theme', 'ab_test_create_table');

// -----------------------------
// Определение варианта A/B для пользователя из куки или рандомно
// -----------------------------
function ab_test_get_user_variant() {
    if (isset($_COOKIE['ab_test_variant'])) {
        $variant = sanitize_text_field($_COOKIE['ab_test_variant']);
        if ($variant === 'A' || $variant === 'B') {
            return $variant;
        }
    }

    $variant = (rand(0, 1) === 0) ? 'A' : 'B';
    setcookie('ab_test_variant', $variant, time() + (30 * 24 * 60 * 60), '/');  // на 30 дней

    return $variant;
}

// -----------------------------
// Вывод тестируемого блока
// -----------------------------
function ab_test_display_block() {
    $variant = ab_test_get_user_variant();
    $nonce = wp_create_nonce('ab_test_click_nonce');

    $variant_attr = esc_attr($variant);
    $nonce_value = esc_attr($nonce);

    echo "<div class='ab-test-block' data-variant='{$variant_attr}'>";
    if ($variant === 'A') {
        echo "<h3>Variant A</h3>";
        echo "<p>Текст-рыба
С другой стороны новая модель организационной деятельности влечет за собой процесс внедрения и модернизации существенных финансовых и административных условий. Значимость этих проблем настолько очевидна, что начало повседневной работы по формированию позиции позволяет оценить значение направлений прогрессивного развития. Повседневная практика показывает, что укрепление и развитие структуры способствует подготовки и реализации форм развития.</p>";
        echo "<button class='ab-test-button' data-nonce='{$nonce_value}'>Learn More</button>";
    } else { // Variant B
        echo "<h3>Variant B</h3>";
        echo "<p>Текст-рыба
Не следует, однако забывать, что постоянное информационно-пропагандистское обеспечение нашей деятельности обеспечивает широкому кругу (специалистов) участие в формировании модели развития. Таким образом рамки и место обучения кадров влечет за собой процесс внедрения и модернизации позиций, занимаемых участниками в отношении поставленных задач.</p>";
        echo "<button class='ab-test-button' data-nonce='{$nonce_value}'>Learn More</button>";
    }
    echo "</div>";
}

// -----------------------------
// Шорткод для вставки блока
// -----------------------------
function ab_test_shortcode() {
    ob_start();
    ab_test_display_block();
    return ob_get_clean();
}
add_shortcode('ab_test_block', 'ab_test_shortcode');

// -----------------------------
// AJAX обработчик
// -----------------------------
add_action('wp_ajax_ab_test_log_event', 'ab_test_log_event');
add_action('wp_ajax_nopriv_ab_test_log_event', 'ab_test_log_event');

function ab_test_log_event() {
    if (!wp_verify_nonce($_POST['nonce'], 'ab_test_click_nonce')) {
        wp_die('Security check failed');
    }

    $event_type = sanitize_text_field($_POST['event_type']);
    $variant = sanitize_text_field($_POST['variant']);

    if (!in_array($event_type, ['view', 'click']) || !in_array($variant, ['A', 'B'])) {
        wp_die('Invalid data');
    }

    // Идентификатор пользователя (можно улучшить)
    $user_identifier = isset($_COOKIE['ab_test_variant']) ? $_COOKIE['ab_test_variant'] : '';
    if (empty($user_identifier)) {
        $user_identifier = $_SERVER['REMOTE_ADDR'] . $_SERVER['HTTP_USER_AGENT'];
    }
    $user_hash = md5($user_identifier);

    global $wpdb;
    $table_name = $wpdb->prefix . 'ab_test_stats';

    $wpdb->insert(
        $table_name,
        array(
            'variant' => $variant,
            'event_type' => $event_type,
            'user_hash' => $user_hash,
            'timestamp' => current_time('mysql')
        ),
        array('%s', '%s', '%s', '%s')
    );

    wp_die();
}

// -----------------------------
// Добавление JS для отслеживания показов и кликов
// -----------------------------
function ab_test_enqueue_scripts() {
    wp_enqueue_script('jquery');

    wp_enqueue_script(
        'ab-test-js',
        get_stylesheet_directory_uri() . '/ab-test.js',
        array('jquery'),
        '1.0.0',
        true 
    );

    wp_localize_script('ab-test-js', 'ab_test_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('ab_test_click_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'ab_test_enqueue_scripts');

// -----------------------------
// Добавление пункта меню в админку для отчета
// -----------------------------
function ab_test_add_admin_menu() {
    add_menu_page(
        'A/B Test Report',
        'A/B Test Report',
        'manage_options',
        'ab-test-report',
        'ab_test_report_page'
    );
}
add_action('admin_menu', 'ab_test_add_admin_menu');

// -----------------------------
// Страница отчета
// -----------------------------
function ab_test_report_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'ab_test_stats';

    $sql = $wpdb->prepare("
        SELECT 
            variant,
            SUM(CASE WHEN event_type = %s THEN 1 ELSE 0 END) as views,
            SUM(CASE WHEN event_type = %s THEN 1 ELSE 0 END) as clicks
        FROM {$table_name}
        GROUP BY variant
        ORDER BY variant
    ", 'view', 'click');

    $results = $wpdb->get_results($sql);

    $report_data = array();
    foreach ($results as $row) {
        $conversion_rate = ($row->views > 0) ? ($row->clicks / $row->views) * 100 : 0;
        $report_data[] = array(
            'variant' => $row->variant,
            'views' => $row->views,
            'clicks' => $row->clicks,
            'conversion_rate' => round($conversion_rate, 2)
        );
    }

    // --- Определение победителя ---
    $winner = '';
    if (count($report_data) == 2) {
        if ($report_data[0]['conversion_rate'] > $report_data[1]['conversion_rate']) {
            $winner = "Variant A ({$report_data[0]['conversion_rate']}%) wins over Variant B ({$report_data[1]['conversion_rate']}%)";
        } elseif ($report_data[0]['conversion_rate'] < $report_data[1]['conversion_rate']) {
            $winner = "Variant B ({$report_data[1]['conversion_rate']}%) wins over Variant A ({$report_data[0]['conversion_rate']}%)";
        } else {
            $winner = "It's a tie! Both variants have {$report_data[0]['conversion_rate']}% conversion rate.";
        }
    } else if (count($report_data) == 1) {
         $winner = "Only data for Variant {$report_data[0]['variant']} is available.";
    } else {
        $winner = "No data collected yet.";
    }
    // -------------------------------

    ?>
    <div class="wrap">
        <h1>A/B Test Report</h1>
        <?php if (!empty($report_data)) : ?>
            <table class="widefat striped">
                <thead>
                    <tr>
                        <th>Variant</th>
                        <th>Views</th>
                        <th>Clicks</th>
                        <th>Conversion Rate (%)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($report_data as $data) : ?>
                        <tr>
                            <td><?php echo esc_html($data['variant']); ?></td>
                            <td><?php echo esc_html($data['views']); ?></td>
                            <td><?php echo esc_html($data['clicks']); ?></td>
                            <td><?php echo esc_html($data['conversion_rate']); ?>%</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <h3>Conclusion:</h3>
            <p><strong><?php echo esc_html($winner); ?></strong></p>
        <?php else : ?>
            <p>No data has been collected for the A/B test yet.</p>
        <?php endif; ?>
    </div>
    <?php
}

?>