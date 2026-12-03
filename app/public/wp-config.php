<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'zFVpfLoU>&mT.b-_C#pPlO/6nIhST=~A}en]eO4Po&ynA}kF9q$v~vIcLfRWL_!}' );
define( 'SECURE_AUTH_KEY',   'Fi~Ys|b/3jQ:$y@}JK}`5{G(8s3[!1T;>CsW5S?[hi=W9LEy+]7s3=c|L0Pq[L+Z' );
define( 'LOGGED_IN_KEY',     'JwubJ5Jm2QI#(TW6rSX9eSyB_G8i57k4xslR3CrKcs9<oLb;~2V$x5$FW_fEQ#j?' );
define( 'NONCE_KEY',         'v*bbHjrZL#uhmk~9YyZO*QFvNbw1<oBGG6x4u{e00bsPsxH?5*AXFG,IjL,iS;R}' );
define( 'AUTH_SALT',         'bxE5EFwLm!~v@JJP$sbDe6kWLnXMVO*Zy@Nusv_GB1)rEdq}A4#>^xe+.M>`!&qN' );
define( 'SECURE_AUTH_SALT',  'xt*d7?l[G#:{JjS<v&ds.nACF*p||`s4yQbo%Gt*U0;e!yU`O#.2/W$&t*&C6t6}' );
define( 'LOGGED_IN_SALT',    'E{vkZZ(@~ SO?8N86|qub]XXX >oyV!OoK%Hk)w7(J.o0R.a0u573.0hH[G}oEG}' );
define( 'NONCE_SALT',        'qbIs3.wv_nN%04N)_` #h(0V^p]GTA(-vpoHmN:@5C#w  _VJUW>H`AbtM.jet9K' );
define( 'WP_CACHE_KEY_SALT', '`[k[dpZ]Z$#Ay?y>S^V?*_GHbNHtf|FKXi>{:R6EFglup4Q<0~,k?OFL/DTJB$DV' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
