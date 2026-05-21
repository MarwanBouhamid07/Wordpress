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
define( 'DB_NAME', 'mywordpress' );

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
define( 'AUTH_KEY',         'B@&bMK$HR*uZ!wpY;?5l:Y6ZIEKoU{NM&fwRsCE)$00v:[})``zFLmE=dgy@Lm)B' );
define( 'SECURE_AUTH_KEY',  'RYwTDH}9Xs!M`9`FcY.$aj[Yoj_,3->t${|1`nX/<B$;iBxtK}<74%9D)K/3ST56' );
define( 'LOGGED_IN_KEY',    'r``3Lucw(yF!ndSZc&he??)k%h]S(wo7x/UI3F&3:Wu.*:$JY{jx.S7m@e ?BfE]' );
define( 'NONCE_KEY',        'j@PK$q7uh(42vRY/l2ckH_m@?E$WocvH4Wj{Rp*eog/nK?W-?/o/=sM5?h?43Vb6' );
define( 'AUTH_SALT',        'mr43c<BfrP^Pe8mUEg~v,ig]_y*,.NgcU+_O]$|E<CHW@h!^;l[YZYSHP%cF+J4j' );
define( 'SECURE_AUTH_SALT', '#0#!+KG+xaQ3oV7D2Wr@e@R?poP!>Yn /wVohiX..e~=M)3l&xkb^t*A{v~R)rv}' );
define( 'LOGGED_IN_SALT',   'i=[/^qJKV{`X~+(rNJrXO{ayvZwz:jv9QWjL#vym=4}7m%~/z|[IO<]!n|Nr@5)+' );
define( 'NONCE_SALT',       ' i@;5-ty#Bl8X/r6z#agdm~:&73[ij({u10MMYh)(q!3Nyn[Y7i0EsbfC4x<P&i:' );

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
