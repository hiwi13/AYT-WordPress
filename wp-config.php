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
define( 'AUTH_KEY',         '>FBb^K7ar/)^ogN%GX.1#%C9 vm?|KNe}kIC_F3]k*yiWaJLT9J?^DtRq;aI{og4' );
define( 'SECURE_AUTH_KEY',  '9BRB-Tu{omCw?|k$<L(AkD]K?s:.$LY*I]Krd?{n26c#Bp,Mdh[2^>F1;-0c|^{x' );
define( 'LOGGED_IN_KEY',    '?L(&N497+1Q:H.4EH(PV0prs&1;,&(]?]qL9[ExBU]D-*q96{^QFv,9>QU/lx_$)' );
define( 'NONCE_KEY',        '?*DMTHbo)$HOJySL$QKe0uLl+ TJH#,/PQz/d6:kxl{E&)s,ObVfP$Q+~:a@C F%' );
define( 'AUTH_SALT',        '%e)jRDfOesZ-<}_pZk58LS!:-E`/b1o!-P0DAM}J*@jFu]-!Vm{m:;oD`%z;i!jH' );
define( 'SECURE_AUTH_SALT', '(BXfhh^{Js{rd~lgtgoMzX4e7V2)!cN}O+o}=9[dS*i1@WaqvB+7iwH2#G]S(o+>' );
define( 'LOGGED_IN_SALT',   '&n0 Fr9}3lTOhRX4YihdRMu2~HUy3CQ=:T#j]hG B, ?utI-;x<STMU>a5)bdLjx' );
define( 'NONCE_SALT',       '#(_sMbo(MFP^HR6:&5prMJOO`&W=J@Qc7dM6p4G];C r99$C>r @__b4ONqP-cS3' );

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
