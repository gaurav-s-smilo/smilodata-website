<?php

function nav_active($pg,$id){
    if ($pg == $id) {
        return 'active';
    } else {
        return '';
    }
};


function country_code(){
    $countryCodes = [
        ['name' => 'India', 'code' => '+91'],
        ['name' => 'United States', 'code' => '+1'],
        ['name' => 'United Kingdom', 'code' => '+44'],
        ['name' => 'Australia', 'code' => '+61'],
        ['name' => 'United Arab Emirates', 'code' => '+971'],
        ['name' => 'Canada', 'code' => '+1'],
        ['name' => 'Germany', 'code' => '+49'],
        ['name' => 'France', 'code' => '+33'],
        ['name' => 'Brazil', 'code' => '+55'],
        ['name' => 'South Africa', 'code' => '+27'],
        ['name' => 'Singapore', 'code' => '+65'],
        ['name' => 'New Zealand', 'code' => '+64'],
        ['name' => 'Pakistan', 'code' => '+92'],
        ['name' => 'Bangladesh', 'code' => '+880'],
        ['name' => 'Nepal', 'code' => '+977'],
        ['name' => 'Sri Lanka', 'code' => '+94'],
        ['name' => 'Indonesia', 'code' => '+62'],
        ['name' => 'Malaysia', 'code' => '+60'],
        ['name' => 'Saudi Arabia', 'code' => '+966'],
        ['name' => 'Russia', 'code' => '+7'],
        ['name' => 'China', 'code' => '+86'],
        ['name' => 'Japan', 'code' => '+81'],
        ['name' => 'South Korea', 'code' => '+82'],
        ['name' => 'Mexico', 'code' => '+52'],
        ['name' => 'Philippines', 'code' => '+63'],
        ['name' => 'Vietnam', 'code' => '+84'],
        ['name' => 'Thailand', 'code' => '+66'],
        ['name' => 'Nigeria', 'code' => '+234'],
        ['name' => 'Kenya', 'code' => '+254']
    ];
    return $countryCodes;    
}

?>