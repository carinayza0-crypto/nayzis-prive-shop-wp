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
define( 'DB_NAME', 'wordpress_db' );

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
define( 'AUTH_KEY',         'MU,1Ka4XUmQ,icIy>DCAbM5O]j{fqp#ttIdo@!W/D7zzmV}I|e!7bx</79M.3SV4' );
define( 'SECURE_AUTH_KEY',  'pEPkl?}1ZpYaLuQXj!z4UTbDCSL?zHA2T:I#|<#:IaaYqSX{%Zj$x1+4|?MjE3aB' );
define( 'LOGGED_IN_KEY',    'A>t@ep{mbW%?Q`0cihX~hW_Z,uGj@v<NY;XFKrKFV/`o5[-HWA!gI{O2laP=XqL[' );
define( 'NONCE_KEY',        'cJUXTB[dXe2@_G6UfnqJk(okG#yLY/[er8gQp}DBfm>{lzJdM7clbW/5-*Wx)i_[' );
define( 'AUTH_SALT',        '9,#$+*zleAld.fb{]oBm-ZcC5>Pw*ksp9Bjm7f=6j|`no&%,:feGN-]Q;p0K0=A@' );
define( 'SECURE_AUTH_SALT', 'OuN-e8/Bb=|w1q]|!VJ)fv{[a]]zhGFvP>W>U{vvN$nhWGLG[`X tjX3Hshu~S:k' );
define( 'LOGGED_IN_SALT',   '6*)[Bz)U2))WGSYAH2o`0pkngpGiv@%BJ!lg..Fg)ShSQj2Ps`]WeBn*;BD~nZF(' );
define( 'NONCE_SALT',       'D=X}<-6.Ja(|- l?2xxMDga!pIhVL0pqm=j#^<b6tU% G7x6/RMJ(]Z]&pX_J%*2' );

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
