<?php

namespace App\Helpers;

class AvatarHelper
{
    public static function generate($name, $style = 'initials', $size = 128)
    {
        // Handle empty or null name
        if (empty($name)) {
            $name = 'User';
        }
        
        $seed = urlencode($name);
        
        $styles = [
            'initials' => "https://ui-avatars.com/api/?name={$seed}&background=435ebe&color=fff&size={$size}&bold=true&font-size=0.4",
            'avataaars' => "https://api.dicebear.com/7.x/avataaars/svg?seed={$seed}&backgroundColor=435ebe,c0aede,d1d4f9",
            'bottts' => "https://api.dicebear.com/7.x/bottts/svg?seed={$seed}&backgroundColor=435ebe,c0aede,d1d4f9",
            'identicon' => "https://api.dicebear.com/7.x/identicon/svg?seed={$seed}&backgroundColor=435ebe",
            'personas' => "https://api.dicebear.com/7.x/personas/svg?seed={$seed}&backgroundColor=435ebe,c0aede,d1d4f9",
            'thumbs' => "https://api.dicebear.com/7.x/thumbs/svg?seed={$seed}&backgroundColor=435ebe,c0aede,d1d4f9",
        ];
        
        return $styles[$style] ?? $styles['initials'];
    }
    
    
    public static function initials($name)
    {
        return self::generate($name, 'initials');
    }
    
    
    public static function cartoon($name)
    {
        return self::generate($name, 'avataaars');
    }
    
    
    public static function robot($name)
    {
        return self::generate($name, 'bottts');
    }
    
   
    public static function pattern($name)
    {
        return self::generate($name, 'identicon');
    }
    
   
    public static function person($name)
    {
        return self::generate($name, 'personas');
    }
}
