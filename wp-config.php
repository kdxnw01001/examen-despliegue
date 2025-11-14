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
define( 'DB_NAME', 'wordpress_db' );

/** Database username */
define( 'DB_USER', 'wordpress_user@localhost' );

/** Database password */
define( 'DB_PASSWORD', 'wordpress_password' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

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
define( 'AUTH_KEY',          '@[(I}B_D-pmtz|87P~9oW& }A.tw$UgZnliVEycl[C6w{R:`/6%S;SKPJAi>~?,5' );
define( 'SECURE_AUTH_KEY',   '!&E8_3[v|lHuZY~+DVGnj 4AdegHY{Y8@7A<4URBuu=>*gMvD(o lCwiW5HgTS/8' );
define( 'LOGGED_IN_KEY',     ',[WG{LY!|sCGh*>yTOq0)hr~El(6$ci<=/^E<k_Y46>N60e&km;]{Ww2ai;9+0zA' );
define( 'NONCE_KEY',         '$Z]NecS1 [e938*JyNo:,O#NZyc(.eR*F!>k^6EWN1(}[-_+3Z:LK$!}<`/J: 3q' );
define( 'AUTH_SALT',         '4uvP73P|YUp)|gk<Q$PXm7Qi2<]]~Opofz7iTL]dJ~8P.!}n7F]*kg_m!q$3r&Ye' );
define( 'SECURE_AUTH_SALT',  'Byq-V0nl67UIj]OnF}q?C&sS~0T7#K>S;H>s3A^#nu!o1:9{}d3!&K8|qN`r9(Wm' );
define( 'LOGGED_IN_SALT',    'ETvgVJ o/e<#m4,}c&Ch(qNR1PZ|{gSz[e*ki~Xm{kjrLr~/9t2umY|;d.~7V_`F' );
define( 'NONCE_SALT',        'iz0WW1yudK0!Zpc|T?}FIJ~*}z`q9J6{x[J1>h5w<{Y#E`~+;^]mi|,dDNo{_&<0' );
define( 'WP_CACHE_KEY_SALT', '<[ `Tb5[,*`nqV]ACpm68`]%}^lJT57tzlGa^4/sg!CR_ (_<[F$#+,[?HpxqBO:' );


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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
