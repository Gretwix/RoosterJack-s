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
define( 'DB_NAME', 'lab' );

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
define( 'AUTH_KEY',         'cYXh)i2s%V+`mgSO $pytVcVW2$uD8t-$(V}bx1_2jXgytU74l$=V*+}ziz:^cth' );
define( 'SECURE_AUTH_KEY',  '~Eh;4u).fUEKw-8I>!sl9Q%^=OEf66$Wn$4}*$WCf%eCD-+hMg@.OkRR~zy(EOdo' );
define( 'LOGGED_IN_KEY',    '_bs~>Ny=<11+s>5Bz&T2D+6w)<}&l|8hVQ6tB-/[y%Jv}8Z~%I`w`:41YIHU6.s?' );
define( 'NONCE_KEY',        'y[T~WuVcqjxaSa3pEjOf==2~>u}]uR+M,pif@NJ*b,7^ugGuX 8Qo4QNN9NtG`$w' );
define( 'AUTH_SALT',        '_M6@g9sP9W drKqMgBWoA:hhJv7S*r/+@;g1ya57WHjAqZ#RUUD5M@z`2|UF19oS' );
define( 'SECURE_AUTH_SALT', 'd[(*PDv~JKp~l!LBQ!s >t9>Ut@;vSpbv>j?<lh.}eKPHK>~V0`Z1F<%+8i#JzDd' );
define( 'LOGGED_IN_SALT',   'p<Du)x0WcXJS%_C(QEp@EvKIM(FQL2]w%PEtz[j_1fW>?;]fga$RV;&m_=GFVUQF' );
define( 'NONCE_SALT',       ']7jLUlRYe,rXcCsqoAM(Kx#*[g03+5GZeabaOTLWBX<+3Ov}<k3WB@&vim J%%r}' );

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
