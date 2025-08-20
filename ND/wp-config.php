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
define( 'DB_NAME', 'nh_db' );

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
define( 'AUTH_KEY',         'wW>?TfVc/q=>@O~-]K OE~!FF2Y9oL]g3~qezQ]mmmT8LL_,isFhP^M5n.s6*T?Q' );
define( 'SECURE_AUTH_KEY',  'Sa>FP%STG}[.0YQ^G!>ZZf^:6W]x@@T zUy7)0b{K)eW)u6WlNoA*ksLO~vnT<{F' );
define( 'LOGGED_IN_KEY',    '8`9K-8_gyiv;=BC>!7)kyXOax|c;cMSR)2u1T-2g{kSvtP[[7Fs4U@G}Ix0K?VRd' );
define( 'NONCE_KEY',        'T/DGY /[rf0pBSk)ncH3, fr:NbavY#4K7SV3:545_+hlQ+e:M<ckpXz!?@:*@_o' );
define( 'AUTH_SALT',        'u|fu_iv,-pQHq/N@=qiQ/T!l+IYxy/2PSO(Psk9v|_XPo;P4YpIat]!_`/a}2nL{' );
define( 'SECURE_AUTH_SALT', '>T(o*Q%Pa(/M*4#`sO|Z &R60>,u)>3F6+ovGo BK#.|7-m;A:sE%h!N9ZH7txJ@' );
define( 'LOGGED_IN_SALT',   ' +3W?cg&u=euJ2L0~B|[h%,^EMlZkk>?6,.Qs!^=#gU2-j{kiQZ];wh/,~*pTE0D' );
define( 'NONCE_SALT',       'm`B/yJ%E`QZ?[ @.hpdq=9N(0X.xh%Tf#i`=+r3}T.cDIqq7h&.Xy$4mmekZ1>)1' );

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

/**
 * Increase PHP Memory Limit to 256MB
 */
define( 'WP_MEMORY_LIMIT', '256M' );

/**
 * Set maximum input variables to 2000
 */
define( 'MAX_INPUT_VARS', 2000 );

/**
 * Set PHP execution time limit to 300 seconds
 */
define( 'MAX_EXECUTION_TIME', 300 );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
