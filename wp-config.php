<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wp_ab_test' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '#52i_{]1RX;!K9Jk~5%}R-YG+3/WKa^fG~*H~cIw&{dCz)FSkqb9bxz:kd(ixApI' );
define( 'SECURE_AUTH_KEY',  'LcCzV3DQh7s=4SLiv|T?>BK@Hs`NdFko&[**tRo{:GzMyJ]?TJjOkWOCK*2p!}0~' );
define( 'LOGGED_IN_KEY',    '?^F+A7q5rvq9&]WeTJlpXtxOdgR08vLPF*hIgp$V}`b25m^<^+$@h@]jVGRf0;m]' );
define( 'NONCE_KEY',        ',)&x@Z (Miq(u5!DQP}$._ M_!DX8.;dFn9g8*kojW*#_Pbu7j5z+Y#S<fS.}A0f' );
define( 'AUTH_SALT',        '3Td^{YH~ISH~K=60Lw q2yzz/0WC,{s&%:Hg$6.}Jf.+fkASRz#D%a6=kt0IeQFV' );
define( 'SECURE_AUTH_SALT', 'EAaz(EBmm6(tp}4U%afGXnvMt.lL>x8_0]#WlIL&gFeRG9~~{.gn-[>oTPFKMk<+' );
define( 'LOGGED_IN_SALT',   '.y:pXhnJHE%fN=rh1-XWtxl^yACpK)#:tg;e[ 9)~;q-6zoKu}%_171?7*O-@oJp' );
define( 'NONCE_SALT',       'aU3I[|Gk-3A`M,*&fdz>w1!V]5V$I_savzT)GRt(OUQb.*9.:KgTld}hd0r[KCny' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
