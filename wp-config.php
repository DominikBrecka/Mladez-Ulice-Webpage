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
define( 'AUTH_KEY',          '(jW85P`<;HdY@Dq:1#J90(2G5ZU~{T1y>Er,m^0Oq08)$p%7nej!rJUx#NQ+yrvh' );
define( 'SECURE_AUTH_KEY',   'WYmAzLc=S23A`dI./:g{D< a@P1IOGE-k<{N0I~hLL]3x[xyzV/d|2zQa-n%T+IP' );
define( 'LOGGED_IN_KEY',     'y)mvLTB]`P3E+*NO3 dK>08k#+Byt~g%lA9}L1Z.3l2)ug]4lxrc3g4DRi?qWcYO' );
define( 'NONCE_KEY',         'Mp!RZ4-aNr<NDe/7ie^1VvD<Bb:x=$[-iU1+<_24%aS}rF:!K,2_BB4Z0q0}F+tP' );
define( 'AUTH_SALT',         'QRNVx>^&9e(Qk3FM<AVA&^8:8_S7P>0wKz:#?_v#SW5+AUY%tg.^joFK,^Dp8&3/' );
define( 'SECURE_AUTH_SALT',  'z>H[HT ~&-.MnzC=cea^~U{p6@^7&v+En(+@bGq5GIg39Qah`Q&7Y|Gy3ihetoIB' );
define( 'LOGGED_IN_SALT',    'ZD!~PdV_qm2lnmjz;)o6I!A$%6;Mvw)T8PnIbZVBULkhDrekL~&$En-0u-!a7M9^' );
define( 'NONCE_SALT',        'CBV*?BfN0~JJks<8o4a6AY$2;{#p1i_^o!snu4nPdC|-$!mZ[XkkyL$u(0+,Nps%' );
define( 'WP_CACHE_KEY_SALT', ',3|Ts75~Y!/OL4S&a|8.6QC^4}8:>jBt.e#t<{JrgukJ(nAx g{fiPmBUcifC%, ' );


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
