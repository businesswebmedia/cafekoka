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
define( 'DB_NAME', 'topshelfbrisbane' );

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
define( 'AUTH_KEY',         'Lb9H;C~@4`6O2lUyq?PE Fb*K$DTCUOjGAAAk%KRAfamEg+}9AP(CNpoQUJrL:O.' );
define( 'SECURE_AUTH_KEY',  '%~{>h+L#ZVHrUmR3sQ{tMO8f4h:)_=Vmbu@oR1Pms,*=3PBQ8]V4RNvqAB C Y{8' );
define( 'LOGGED_IN_KEY',    'cu?o}6 8 `{*IQTs~]t@}]F{yFwZ32 Ev<;H,F4WDXHy:pmTONlD(xTl;vyUuC(|' );
define( 'NONCE_KEY',        '<S&b5}pN70^6!5-+~XD;3dWSi%uJ`z :]&fG.y2,vKO^~aZz4^,hu<X qwL|wl(:' );
define( 'AUTH_SALT',        '+%Vi}$:mCbKAVRrt3ZDr-v{3bi.Fg~Bs<T(a;<dRZyMMBvD`[0<QJa/^f{,wK^WR' );
define( 'SECURE_AUTH_SALT', ',,qe:cm6ieXD%nrW0r5[CM{hK#vdFmssviU.a9k-eHK{.R*]=vt]ik j7jh&ZY]5' );
define( 'LOGGED_IN_SALT',   '&^/[mx9>dCR;}.vR~U-V(m_hNIw_]6M$xY!YEO&LaO7s-Cxc_y}v|B^=ozvMC>L3' );
define( 'NONCE_SALT',       '{uneb?{8PX[n{QOAgid]vGJ@&|O4&c/P%)%aQQD>E2K#[PI`uE]E=~XB3$b~6{Hb' );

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
