<?php

namespace WPStarter\ACF;

abstract class FieldGroup
{
    public static $title;

    public static $style = 'normal';

    public static $hide_on_screen = [];

    public static $key;

    public static $position = 'normal';

    public static $show_in_rest = false;

    public function __construct()
    {
        add_action('acf/init', [$this, 'register']);
    }

    public function register()
    {
        register_extended_field_group($this->settings());
    }

    public function settings()
    {
        return [
            'title' => $this->title(),
            'fields' => $this->fields(),
            'location' => $this->location(),
            'hide_on_screen' => static::$hide_on_screen,
            'style' => static::$style,
            // The untranslated title, so the group's and its fields' keys don't change with the admin language.
            'key' => static::$key ?? static::$title,
            'position' => static::$position,
            'show_in_rest' => static::$show_in_rest,
        ];
    }

    // Override to translate the title: a static property can't call `__()`.
    public function title(): string
    {
        return static::$title;
    }

    abstract public function fields();

    abstract public function location();
}
