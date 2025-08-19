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
define( 'DB_NAME', 'number1-db' );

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
define( 'AUTH_KEY',         ' h)Ly-td7eOj!q`Q<wx1vreSA_6b1?^-z/7i+AAN+`js]kG(y4hteRXK-e0+7A*p' );
define( 'SECURE_AUTH_KEY',  'YbNk3;)<tb2Z{j6UC:8jjgux(h8S3vDlQY)IDZ1iR?z!6}NL#+#oawau7]3RV(B4' );
define( 'LOGGED_IN_KEY',    'VL)5do?L9Lknf],P[9Vd6>^$|dm<#&:DVns?_sq +SuB8/L9HfG:[wkDAKa%]hcE' );
define( 'NONCE_KEY',        '<<uN-mvc1r}4 } !+!=YK/S^E%($EnEO{YFLN)$M@5!yWlkoWVs1c]e_{^(Q!S)C' );
define( 'AUTH_SALT',        'IdS:yR%NmC4Y-<x4KP2jNw~3^(aqt_Zj&(?~]r_jh?D3gG!0[Tj$MB:>%A0v:)c&' );
define( 'SECURE_AUTH_SALT', '&2`]NQ:ZOqaMbM<]OSol#!cI~X<7iAX@%3 IzC8+>Wj>;Gl.lv+$]7O5mO!FIx0C' );
define( 'LOGGED_IN_SALT',   '4d:&U0v`R7!4[T<D.;}K pFo[:T|{5VS&D&ATMhgiJmo;A&2O~DWnq7^#vt%.<@z' );
define( 'NONCE_SALT',       '+>napcdlRSQqnki4LX20ArD5lpav=]IO.#CvM{*O#2K%f_Qu:1bZ42bW=hS{Uu/^' );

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
