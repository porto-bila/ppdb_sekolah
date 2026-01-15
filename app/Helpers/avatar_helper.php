<?php

use App\Helpers\AvatarHelper;

if (!function_exists('avatar')) {
    /**
     * avatar URL
     * 
     * @param string $name User's name
     * @param string $style Avatar style (initials, cartoon, robot, pattern, person)
     * @return string Avatar URL
     */
    function avatar($name, $style = 'initials')
    {
        $styles = [
            'initials' => AvatarHelper::initials($name),
            'cartoon' => AvatarHelper::cartoon($name),
            'robot' => AvatarHelper::robot($name),
            'pattern' => AvatarHelper::pattern($name),
            'person' => AvatarHelper::person($name),
        ];
        
        // Add cache buster to force browser reload
        $url = $styles[$style] ?? AvatarHelper::initials($name);
        return $url . '&v=' . time();
    }
}
