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
define( 'DB_NAME', 'wp1' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         'E`0Aj|eqdO^[2K-)euL}Yi)xm|8%GIq]~@1KN7+ba*:q0rFhV$[,V2g<KS5HnrNz' );
define( 'SECURE_AUTH_KEY',  'KB{Vy=I=y` B0X5We6!Wh&1M61yP$w_g#a3g;evaL,EC|6WL?h=F/7N7|sbo0bqE' );
define( 'LOGGED_IN_KEY',    '~Zk}Ol?A2`h$-A8:~R&,7Fl:|e#1+?O44@SZ(ek3C2,FA?s7@}QnkD {`wRIrSfM' );
define( 'NONCE_KEY',        '%%G3yVG&w)-DKyOeU2LbRjd),hC/batd*tAu3Ai`Ax_{=+GDH/HI>&%3%U$7zQ.~' );
define( 'AUTH_SALT',        'Z4;B9pJG@fEKU~gUF#p< ;~6SO9sJka_/lLr_L C(2s{K;L.Dc 2Ves)#8(7Ji1*' );
define( 'SECURE_AUTH_SALT', '9XK9<uM^kQ<|xtrKcFBk9)&e[h-)9w-MV94Lej(NfMQ?5(VW~-PAE4>Iy/yhH5|s' );
define( 'LOGGED_IN_SALT',   'cqc8052O)yV.{d!as+v(yz@d3%K4OF^H7]c1&df| /^4*mC~d,VqX)=#@4m>ZNhJ' );
define( 'NONCE_SALT',       '^y&P]b8p)F<+@FogY&p0K%M0emf)/O,G~B#z#1$XUU*xYK-}$1:^T}T5p(g4_Bo|' );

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
