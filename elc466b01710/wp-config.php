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
define( 'DB_NAME', 'elc466_db' );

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
define( 'AUTH_KEY',         ')oW}gs.U>Gd){#DXfp,Vg.HU-6oA5)NfiM>)Kf7!/X(4C.RE[e_:ioN^9ea:m_QA' );
define( 'SECURE_AUTH_KEY',  ']:(FlaJoEOlF#A3.(pv0hc,y-*?E-dS<KX/}%$7Xk2pz;^[`6$EG9)31)9FsyO$i' );
define( 'LOGGED_IN_KEY',    '=&sF%^${A>0vU.2Dr%T3F.1#H]>]_uK<a/s1v7B9[/1Z3nnraXOV9dB8pM[}$V^D' );
define( 'NONCE_KEY',        '!_Hwcug*b<sD#f{:M>1eB]F8JS(6v|0o`R%yEzKvv1C*zv.QmO[NZ@1^c{=@ay;0' );
define( 'AUTH_SALT',        '.fSm?`s%We9H<)?H.tQH,dV<tB.i}Z<^:A k*n>>+7~5THrYGr,Y3jfM!+T$!cR:' );
define( 'SECURE_AUTH_SALT', 'u#}<`Zi !j&/dExczd&J0Nt}/wtu-]S5f=IA^,=>d#oNs.HN5$cB%zM gRsJ#bLl' );
define( 'LOGGED_IN_SALT',   '*d 4-O|fgG|R{!:ef$YJr%QG%LH1@xT](7Q}~:;(O[WPYgruyudeP&Cg]I ob=Fy' );
define( 'NONCE_SALT',       '%lQBL/i5b3Q5KM@*nM6W`>LBYFkpQ/xK+ehg6&GfMSRDnI/O6%^)I1NP_)H6#gG1' );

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
$table_prefix = 'elc466_';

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
