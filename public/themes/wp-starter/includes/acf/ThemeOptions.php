<?php

namespace WPStarter\ACF;

use Extended\ACF\Location;

class ThemeOptions extends FieldGroup
{
    public static $title = 'Theme Options';

    public static $style = 'seamless';

    public function title(): string
    {
        return __('Theme Options', 'package_slug');
    }

    public function __construct()
    {
        parent::__construct();

        // On acf/init, so the title is translated after the text domain loads.
        add_action('acf/init', fn () => acf_add_options_page([
            'icon_url' => svg_to_base64('adjustments-vertical'),
            'menu_slug' => 'theme_options',
            'page_title' => $this->title(),
            'redirect' => false,
        ]));
    }

    public function fields()
    {
        return [
            //
        ];
    }

    public function location()
    {
        return [
            Location::where('options_page', 'theme_options'),
        ];
    }
}

new ThemeOptions;
