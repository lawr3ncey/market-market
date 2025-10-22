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
define( 'AUTH_KEY',          'tAV!irQ)HuW2 60TPE|`<<B<F/.11HJvA,!;ZjWQIEa0*zo5s<7,BP(MaX:ZXtd7' );
define( 'SECURE_AUTH_KEY',   'asS>,AP`)8;]&~]I-@fn>|_&w+fZ?~DF}x@xXZ2~*[5gW0{O:%p>-Hi%3W PpZ7?' );
define( 'LOGGED_IN_KEY',     'US$[V _a?B7lh3/;heGNnYMjoE^et}j mprx|CmR9hj)%mMisuH1ruRqN&0(T559' );
define( 'NONCE_KEY',         'c3Jl8[ycfl:FfBjY/JbUq[cl;|R@+k`83;zB7E[V1F10HRZFEr5kHh VN%m ygJ;' );
define( 'AUTH_SALT',         ']TPn*H|Sa1Ut<-p!$LyG&6]6%Sy+eKO;f7n#(/} 1^7DK#sKCr?6v#kyY^OO>$O{' );
define( 'SECURE_AUTH_SALT',  'RwX] X[|41=f_3s4zSSQG$EO0iW)E )44i5Txo`EfT j|r&*wiM}<4lgze a*#?b' );
define( 'LOGGED_IN_SALT',    '}FDp8oc5@##q6Q{-~VWCT&qfuGoC8X<}.axPP%aOOcT.m1#hUHj7R#V4_~$DP}Mb' );
define( 'NONCE_SALT',        'ZhY~%S9gM>?ZRQ0apGB7@|v0hvWAxci@SW~#_T7sKwa7KTlwc#SSE0n10%t0Y*AW' );
define( 'WP_CACHE_KEY_SALT', 'Zw%f:O!}q2f[7@|C(c`AVcmmL#)xsF,==DJ+VP3+_D:Y0K5dG6A$#CVcJRUg)NuM' );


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
