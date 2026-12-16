<?php
/**
 * Hobbies on /hobbies. Each hobby shows every photo in /images/hobbies/{slug}/
 * (1.jpg, 2.jpg ... or .webp), so adding a photo = dropping a file in that folder.
 *   alts:   alt text per photo, in file order (missing ones fall back to the hobby name)
 *   layout: how the hobby is laid out, so the page does not zigzag left/right
 *           wide      = title + text on top, a wide photo strip below
 *           note      = one big photo with the text on a sticky note beside it
 *           grid      = text on top, every photo as a small framed print in a grid
 *           side      = text left, photo strip right
 *           trio      = small cards, three in a row (consecutive "trio" items)
 *   clip:   optional short muted video loop (trio cards), plays only while in view
 *           polaroids = text with a pile of polaroids (3 in view; with more, a button
 *                       shuffles the next one to the front)
 */
return [
    ['slug' => 'drawing', 'title' => 'Drawing & painting', 'text' => 'h_drawing_text', 'layout' => 'wide',
     'alts' => ['Pencil drawing of an armoured beast on aged paper', 'Pencil drawing of a winged creature on aged paper', 'Finished mural: a white angel wing and a red devil wing', 'Pencil sketch for the mural', 'Page of monster sketches',
        'Pencil drawing of a chimera: a lion with a goat head and a snake for a tail',
        'Ink drawing of a dragon on grid paper',
        'Drawing of a giant octopus pulling a ship under',
        'Drawing of a bloody Pac-Man between the words "Game" and "Over"',
        'Drawing of a creepy crewmate in a top hat with the words "You\'re next"']],
    ['slug' => 'miniatures', 'title' => 'Painting miniatures', 'text' => 'h_miniatures_text', 'layout' => 'note',
     'alts' => ['Painted miniatures from Warhammer and Lords of Hellas']],
    ['slug' => 'printing', 'title' => '3D printing', 'text' => 'h_printing_text', 'layout' => 'grid',
     'alts' => ['Render of my 3D-printed Porsche 911', 'Render of the VW cup and phone holder for the Beetle', 'Render of the VW cup and phone holder for the T2', 'Render of the Toothless wobble head']],
    ['slug' => 'arcade', 'title' => 'Gameroom & arcade cabinet', 'text' => 'h_arcade_text', 'layout' => 'side',
     'alts' => ['Gameroom with white sofas, a TV and a controller mural', 'Gameroom sofas under LED strips and posters', 'Gameroom shelves with consoles around the TV', 'Gameroom in blue LED light', 'Racing seat in front of the controller mural', 'Gameroom in purple UV light',
        'My Mortal Kombat II arcade cabinet',
        'The wiring behind the arcade controls',
        'Display cabinet full of model cars next to the arcade cabinet']],
    ['slug' => 'snowboarding', 'title' => 'Snowboarding', 'text' => 'h_snowboarding_text', 'layout' => 'trio',
     'alts' => ['Snowboarding in my shark suit', 'Snowy mountains on a snowboard trip',
        'Selfie on the slopes in my shark suit',
        'In my shark suit in the snow with friends',
        'Shark suit on and snowboard strapped on, ready to go']],
    ['slug' => 'karting', 'title' => 'Karting', 'text' => 'h_karting_text', 'layout' => 'trio',
     'alts' => ['Driving a kart on an outdoor track',
        'Thumbs up in a kart before an indoor race',
        'Driving kart number 1 as a kid',
        'Karting scoreboard with me in first place',
        'Behind the wheel of a racing simulator as a kid']],
    ['slug' => 'wakeboarding', 'title' => 'Wakeboarding', 'text' => 'h_wakeboarding_text', 'layout' => 'trio',
     'alts' => ['Friends on the boat on a turquoise lake, getting ready to wakeboard'],
     // a short muted loop under the photo (cut from a phone video with ffmpeg)
     'clip' => ['src' => '/images/hobbies/wakeboarding/ride.mp4', 'poster' => '/images/hobbies/wakeboarding/ride-poster.jpg', 'label' => 'wb_clip_label', 'note' => 'wb_clip_note']],
    ['slug' => 'wolf', 'title' => 'Wolf', 'text' => 'about_wolf_text', 'layout' => 'polaroids',
     'alts' => ['Wolf, my Siberian husky, lying in the grass', 'Wolf lying in the snow', 'Wolf sitting on a lead',
        'Wolf lying on a garden chair',
        'Wolf in front of an old tree stump',
        'Wolf at night in the snow with a glowing collar',
        'Wolf next to a reindeer statue in the hall']],
];
