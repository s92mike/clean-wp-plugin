<?php
/**
 * Plugin Name:       Clean Plugin Template
 * Description:       Add the description of the plugin here.
 * Plugin URI:        https://github.com/s92mike
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.3
 * Author:            DREAM Team
 * Author URI:        https://github.com/s92mike
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       bl-author-authority-section
 * Domain Path:       /languages
 *
 * @package FMCleanPlugin
 */

namespace DREAM\FMCleanPlugin;

// Support for site-level autoloading.
if (file_exists(__DIR__ . '/lib/autoload.php') ) {
    include_once __DIR__ . '/lib/autoload.php';
}

define('FM_CLEAN_PLUGIN_VERSION', '1.0.0');
define('FM_CLEAN_PLUGIN_FILE', __FILE__);

/**
 * Class FMCleanPlugin.
 */
class FMCleanPlugin
{

    /**
     * Holds the class instance.
     *
     * @var FMCleanPlugin $instance
     */
    private static $instance = null;

    /**
     * Return an instance of the class
     *
     * Return an instance of the FMWWWNav Class.
     *
     * @since 1.0.0
     *
     * @return FMCleanPlugin class instance.
     */
    public static function get_instance()
    {
        if (null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Loads when all the plugins have finished loading in. Useful for init.
     */
    public function plugins_loaded()
    {
        // Set Up Demo.
        $demo = new Demo();
        $demo->run();
    }
}

add_action(
    'plugins_loaded',
    function () {
        $fm_block_assist = FMCleanPlugin::get_instance();
        $fm_block_assist->plugins_loaded();
    }
);
