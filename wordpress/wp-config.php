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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         'eR^5eX,6Jt+e3ZC}qN[`fe|2@df1:RK^  !vJ`!Xei|3_mA,n})Q,lj(yhEqy!:g' );
define( 'SECURE_AUTH_KEY',  'gP@}To`tK=F/()+(C`V!l26)F2LAh$d#ags{<BBU8}@JnUcEg?$GTlZrcnTWnaO%' );
define( 'LOGGED_IN_KEY',    'Ezg46[:.Y*C*Ee<Z4t:)>Aerc`r)M^9UUO0FqMz?Xe] ?%eDi8~ a]INfplPHWo_' );
define( 'NONCE_KEY',        'pn7h_B9BC6Fl*dTF8$)})_4X]iJ46:*w^-=27xU0EV?q6Hvc&ygs>UlC}Fy]Yp]c' );
define( 'AUTH_SALT',        'y E!<?(UDHx.(0f#_h`V6!RXz]Jae,rwhCxuKTRL^M144?blIR0m[ee2$>^oVG{_' );
define( 'SECURE_AUTH_SALT', '5Bh.XrHfzrlSG8W89kc=o&!og6uUQgo@ktl[bW9*[yRPWp10swFS{C(2#p=ZQAbO' );
define( 'LOGGED_IN_SALT',   '1h|LTNKtU<pqro;&y!AbJ#2v}bLQ`{X4[eF0@x[|6%T9y[@[jA@@n1>,c=kSo1-m' );
define( 'NONCE_SALT',       'k.Bg,coX>)04f86.PaU{)srox,w*}0PAE=J7$ye,X$jbRmKoD2+y+U~!U/-|`7hn' );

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
