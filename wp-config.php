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
define( 'DB_NAME', 'newtheme' );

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
define( 'AUTH_KEY',         'tk8cDq4RVY>!A{LZP9s[tiL3 kz.2&;~*wIZ2-+7(2[afCJ0-<-#Y46jPm$;dWDw' );
define( 'SECURE_AUTH_KEY',  'g5$)Pai6[?+V{vXTfn :#K^9~UiS^>QA/L_w5(go1tGoHQv!2VZpa[_LkO:TqZ6Y' );
define( 'LOGGED_IN_KEY',    '`{+Pb tpCX=87%?yIjjs$;&v,wTLt5uqr!9]}%kd8HE.;Q Z;.:7FQV:su{d=b<C' );
define( 'NONCE_KEY',        ':9U gx;5<Bf|<)#[HsS1[eR)Iu8kIpBnM!_S6OZjl{YGS$4.<}uFe&-zi>@kKbL ' );
define( 'AUTH_SALT',        ';XUj`Ug@]lWr-XN6aR#UD65 @<HzzwLaNUc1mE=%r0K-UM>eKcFg</yZY[)V2-cw' );
define( 'SECURE_AUTH_SALT', 'a.jm()v5/Cfp-KZW9J+xzP0i}iL}T%j5A<Nra$63Nv.?S;$zwB.@g4-tbbM4rY :' );
define( 'LOGGED_IN_SALT',   'kgyn zxFO{E-P6Y`}.N_xf;do:W KV_$Obd>rw-t)sO+Cw1iUg$PNz*HM^E2?}*!' );
define( 'NONCE_SALT',       'Iz!`?:Bj!Kx.1cZ ~Ak3}KDC.!~][4g/2Ozt6fsVlrF^_$C[|&1x-5 !-PNbDG3E' );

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
$table_prefix = 'rj_';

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
