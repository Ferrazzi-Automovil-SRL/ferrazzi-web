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
define( 'DB_NAME', 'ferrazzi_mex' );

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
define( 'AUTH_KEY',         '~:K9F_]CU-xyNvNJ NE=gl%ZFRx=}9zk{;-|kV#Y;ZLQe}8o`UcZyz,d=m,pO= |' );
define( 'SECURE_AUTH_KEY',  '?N_w|zntnecX&KHa,_4s{9.^v#mkAb-T.%y4Nhc=udvOvX}!B^pPi*w 66m~E6y/' );
define( 'LOGGED_IN_KEY',    '*3q[]xCl>L*OfxVe+&}rB|3nC@~v8fH^?QJI!&r7HAoz[JB}[v$yrWTf_ySRm7%g' );
define( 'NONCE_KEY',        '=S2n2mIB:qiv? f;0N>V3qi^@SfV^,OA+:UwAaX$]EWc}r?[#7^sUUH@,;}l@u}_' );
define( 'AUTH_SALT',        '*U#5=kyN^C%$,f|xD|,LAv?C7.xejEM(Zi]g?U{S,DcL*g%ZE?3M+urS)0{b>&P-' );
define( 'SECURE_AUTH_SALT', 'F2e,_O%7RMm,v;XV01QlS=<GPA8{+Mz:X,W.Jph_eb~|NU~BvK5OWy168ulyOfwv' );
define( 'LOGGED_IN_SALT',   'YXD_,S2XHHZorn?rDiM_4-NI1;Z:V8Ay>-$*=h]FSeK%1&O+vfB#&kN`~aBA-C+:' );
define( 'NONCE_SALT',       '!!p2<;r-dKy*-ZwoJOy)Xf/464jyB/?8MpxPx8/SM_:oS-X/lCa5w]R#Vm+Wtd3O' );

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
