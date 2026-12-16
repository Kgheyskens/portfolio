<?php
/**
 * Creations (things I make outside the "big" projects), with a category for the filter on /creations.
 *   cat    'food' | 'art' | 'print' | 'tech'
 *   name   translation key or plain text
 *   image  path from the root (a missing image shows a "photo coming soon" card)
 *   note   optional handwritten note under the photo (translation key or plain text)
 *   link   optional link (e.g. to the real error page)
 *
 * Add your own: ['cat' => 'food', 'name' => 'Paella', 'image' => '/images/food/paella.jpg'],
 */
return [
    // 3D print
    ['cat' => 'print', 'name' => 'Porsche 911 at 1:20', 'image' => '/images/story/car-cutout.webp', 'note' => 'c_note_porsche', 'link' => '/'],
    ['cat' => 'print', 'name' => 'VW cup & phone holder', 'image' => '/images/prints/vw-g.webp', 'note' => 'c_note_vw'],
    ['cat' => 'print', 'name' => 'VW cup & phone holder', 'image' => '/images/prints/vw-f.webp', 'note' => 'c_note_vw2'],
    ['cat' => 'print', 'name' => 'Toothless wobble head', 'image' => '/images/prints/toothless.webp', 'note' => 'c_note_toothless'],

    // art
    ['cat' => 'art', 'name' => 'Monster Book', 'image' => '/images/monsterbook/3.jpg', 'note' => 'c_note_monsterbook'],
    ['cat' => 'art', 'name' => 'Monster Book', 'image' => '/images/monsterbook/4.jpg'],
    ['cat' => 'art', 'name' => 'Monster Book cover', 'image' => '/images/monsterbook/2.jpg'],
    ['cat' => 'art', 'name' => 'Angel/Devil Mural', 'image' => '/images/mural/1.jpg', 'note' => 'c_note_mural'],
    ['cat' => 'art', 'name' => 'Mural sketch', 'image' => '/images/mural/2.jpg'],
    ['cat' => 'art', 'name' => 'Painted Warhammer miniatures', 'image' => '/images/hobbies/placeholder-8.jpg'],
    ['cat' => 'art', 'name' => 'Page of monster sketches', 'image' => '/images/hobbies/placeholder-9.jpg'],

    // tech
    ['cat' => 'tech', 'name' => 'Error page 725 "It works on my machine"', 'image' => '/images/eastereggs/4.jpg', 'note' => 'c_note_errors', 'link' => '/error.php?code=725'],
    ['cat' => 'tech', 'name' => 'Error page 218 "This is fine" with flames on the numbers', 'image' => '/images/eastereggs/5.jpg', 'link' => '/error.php?code=218'],
    ['cat' => 'tech', 'name' => 'Error page 777 "Jackpot" with a slot machine', 'image' => '/images/eastereggs/6.jpg', 'link' => '/error.php?code=777'],
    ['cat' => 'tech', 'name' => 'Gameroom in blue LED light', 'image' => '/images/gameroom/4.jpg', 'note' => 'c_note_gameroom'],
    ['cat' => 'tech', 'name' => 'Gameroom shelves with consoles around the TV', 'image' => '/images/gameroom/3.jpg'],
    ['cat' => 'tech', 'name' => 'Racing seat in front of the controller mural', 'image' => '/images/gameroom/5.jpg'],

    // food
    ['cat' => 'food', 'name' => 'Moelleux', 'image' => '/images/food/moelleux.jpeg', 'note' => 'c_note_moelleux'],
    ['cat' => 'food', 'name' => 'Nutella brownies', 'image' => '/images/food/nutella_brownies.jpeg'],
    ['cat' => 'food', 'name' => 'Caprese salad', 'image' => '/images/food/caprese.jpeg'],
    ['cat' => 'food', 'name' => 'Homemade brownies', 'image' => '/images/hobbies/placeholder-1.jpg'],
    ['cat' => 'food', 'name' => 'Homemade speculoos', 'image' => '/images/hobbies/placeholder-2.jpg'],
    ['cat' => 'food', 'name' => 'Chocolate berry cake', 'image' => '/images/food/taart.jpeg'],
    ['cat' => 'food', 'name' => 'Mango cheesecake', 'image' => '/images/food/mango_cheesecake.jpeg'],
    ['cat' => 'food', 'name' => 'Tiramisu', 'image' => '/images/food/tiramisu.jpeg'],
    ['cat' => 'food', 'name' => 'Tiramisu speculoos', 'image' => '/images/food/tiramisu_speculoos.jpeg'],
    ['cat' => 'food', 'name' => 'Panna cotta', 'image' => '/images/food/panna_cotta.jpeg'],
    ['cat' => 'food', 'name' => 'Oreo fudge', 'image' => '/images/food/oreo_fudge.jpeg'],
    ['cat' => 'food', 'name' => 'Sushi', 'image' => '/images/food/sushi.jpeg'],
    ['cat' => 'food', 'name' => 'Pasta arrabiata', 'image' => '/images/food/pasta_arrabiata.jpeg'],
    ['cat' => 'food', 'name' => 'Crispy potato balls', 'image' => '/images/food/crispy_potato_balls.jpeg'],
    ['cat' => 'food', 'name' => 'Sex on the beach', 'image' => '/images/food/sex_on_the_beach.jpeg'],
];
