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
define( 'DB_NAME', 'wp-kizuna.jp' );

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

define('WP_MEMORY_LIMIT', '256M');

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
define( 'AUTH_KEY',         'K,(mbs~AYyw<H>D|yuoNzuVMe4yyv/cCW7 J!97ba^YKH!/:X;&<3&*2/4B~]l7p' );
define( 'SECURE_AUTH_KEY',  '6BW#A~>8uLS`~2,J#1VRB:)l+b9 TcluSvUR7w:!Os+&QxkAv@M9`z{H+-!a<F-0' );
define( 'LOGGED_IN_KEY',    'gMn`+hKzd<*M|/i ,W!]a;)SB<{U~%Q*t,7/T74@.^]9iY+<cQOkblq,h{SjaPEx' );
define( 'NONCE_KEY',        'k0a?` /e7}c4P|d4~,+K6gk,,U7mhWEW2s)U`-D4VcA<(|XKsc 7zRbFt`i!w{Gg' );
define( 'AUTH_SALT',        'xQA~eDUJDusJvm=/yspna&));E}#N|DPeN^dOYL$I]hk{S5f%GwZQO#`cS3m:sa8' );
define( 'SECURE_AUTH_SALT', 'r1]c@dFctlu~0fA_}E&*RZj0Q2[EXP+Um=Q:,,w|./}HDv.)SYio`@aU?%4CFtO#' );
define( 'LOGGED_IN_SALT',   '4GX0q^9dJG-Rr;6Q%uYg_iZ#N`{j!hEy,k}J5vjesf/|ji]7!M!yIL.?haD&=<70' );
define( 'NONCE_SALT',       'BrJI^H4~UN*4nFs&m&^yy_@dwrOvUq{.cQi&X6G~B|2Ok}~wP`l,7_{C0:?%;=yk' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
define('WP_DEBUG', true);
  define('WP_DEBUG_LOG', true);
  define('WP_DEBUG_DISPLAY', false);
  @ini_set('display_errors', 0);

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
