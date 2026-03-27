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
define( 'AUTH_KEY',         'fGa9N&>{YW3~$KOJxB%kvlU3H+CqKt8>-.Eu]wPN)T85il<2aRFPp7&3AEc50mJw' );
define( 'SECURE_AUTH_KEY',  ' n%b2aNs%wXWVcVPKt~#tVQ?-]qO%89gR4BXF`KgjRCghL1YvO80~ 8->xGSnBsd' );
define( 'LOGGED_IN_KEY',    '!$MZPh&j;[%JJ-#7D$4{8^/uvjM9sUT,*;wV0>/0Pr9 fB-2MZ9C88Q;l(Nx~8zu' );
define( 'NONCE_KEY',        'ZfBG]L(MCC+rERJ>G#C-qe_{]KZJ$@Qe(w]!NG5> &c#:JhrF9T:)|D~)rW?c%Zk' );
define( 'AUTH_SALT',        '](|!ikZRNvE/zUY F0.z5|*}E#9O;R6[y),.J>9CQ.N-nG9V&dM]?xPzBNnOlN`T' );
define( 'SECURE_AUTH_SALT', 'P)/@<Njv$K 7QmQV^gWcUF6^`f51_xIs#$T@-[e=?(M~cK0B9+!`Ty#eqk)G(<nc' );
define( 'LOGGED_IN_SALT',   'DB^By%mz0XDYF>wq+s4V702!+F,,KKQB=!+8oak3 jWx7UD+y Z ^4;`hKa-u}y)' );
define( 'NONCE_SALT',       '^6WZB?L`v5_nLV|9=HxM9{8[[l;J+fj0#hG`x:{yt7{50&y{ZR|jJN%3F|Rg(VnY' );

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
