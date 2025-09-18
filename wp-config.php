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
define( 'DB_NAME', 'wp_wpall' );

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
define( 'AUTH_KEY',          'p#&F!ZS2Xy-X;3#EAHJpyKAPjF+gaKc}[H8TKMVmgI?Sx+*lTra!Ix#Hod?N$!|{' );
define( 'SECURE_AUTH_KEY',   'EN>-&^X0s,NU.#f`$r[T`j~0d6 (HrF~<;E5oaXty!1UP1w3z4IU4>W.R#:L{Z 8' );
define( 'LOGGED_IN_KEY',     'Hb(&J[~Vx.rQNqA0;fZ-9t#**j4oPpkgr<lUECxV@(2a#u;6Kx/Q8[fD_!M6:we8' );
define( 'NONCE_KEY',         'iPU-` @Nn &su4dQ+FDs;o1zmh#|tJ_R}@IFi|D+yPE{Co2PYbIi;KDix]t>;]!C' );
define( 'AUTH_SALT',         '{<p2lCI`gNxki#D{6D=YP05~bY38B,#hf#f?Ee3U&aGg^BXJ&-1:M#UL7#okf;];' );
define( 'SECURE_AUTH_SALT',  'jJ+muc+c?9i6Y*)?4hc&$H@/V6P p2g.iGaLwjfe[)_N?g/F`#@WQzuOF4$^*TLH' );
define( 'LOGGED_IN_SALT',    'E@wHkME4,sCfO|kEjGe/Nk?%r;/FH/;:KlA?#x|w;M?(2<{&Cu0:;*O`:[IpMn2t' );
define( 'NONCE_SALT',        'EF9<{oCFdQ`#qKr;EDi*RWx:G+Vw<AO7q%)vNY4{)w_^YNGHJg|n[h5|C0#jyP=y' );
define( 'WP_CACHE_KEY_SALT', 'IMyGE9MCm`a68!HWN0e%&zbnRO!(61!bK22/#W}(Pfk2,<nhjNs6`XXoOh3*|nhE' );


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
